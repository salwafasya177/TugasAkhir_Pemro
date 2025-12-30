<?php
// admin/dashboard.php - Panel admin: data pendaftar + kelola pengumuman
session_start();
include "../config/database.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// pesan notifikasi singkat
$info_msg = '';

// -----------------------------------------------------------------------------
// Proses tambah pengumuman (form POST)
// -----------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_pengumuman'])) {
    $judul = trim(mysqli_real_escape_string($conn, $_POST['judul'] ?? ''));
    $isi   = trim(mysqli_real_escape_string($conn, $_POST['isi'] ?? ''));

    if ($judul === '' || $isi === '') {
        $info_msg = "Judul dan isi pengumuman wajib diisi.";
    } else {
        $ins = mysqli_query($conn, "INSERT INTO pengumuman (judul, isi, created_at) VALUES ('$judul','$isi', NOW())");
        if ($ins) $info_msg = "Pengumuman berhasil ditambahkan.";
        else $info_msg = "Gagal menyimpan pengumuman: " . mysqli_error($conn);
    }
}

// -----------------------------------------------------------------------------
// Hapus pengumuman (GET)
// -----------------------------------------------------------------------------
if (isset($_GET['hapus_pengumuman'])) {
    $id = (int)$_GET['hapus_pengumuman'];
    mysqli_query($conn, "DELETE FROM pengumuman WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}

// -----------------------------------------------------------------------------
// Hapus pendaftar (GET) - hapus record + file transkrip jika ada
// -----------------------------------------------------------------------------
if (isset($_GET['hapus_pendaftar'])) {
    $id = (int)$_GET['hapus_pendaftar'];

    // ambil info file jika ada
    $res = mysqli_query($conn, "SELECT transkrip_filename FROM pendaftar WHERE id=$id LIMIT 1");
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $fname = $row['transkrip_filename'] ?? null;
        if ($fname) {
            $path = __DIR__ . "/../uploads/transkrip/" . $fname;
            if (is_file($path)) {
                @unlink($path); // hapus file, supress warning jika gagal
            }
        }
    }

    mysqli_query($conn, "DELETE FROM pendaftar WHERE id=$id");
    header("Location: dashboard.php");
    exit;
}

// -----------------------------------------------------------------------------
// Filter jurusan untuk tampilan pendaftar
// -----------------------------------------------------------------------------
$filter = isset($_GET['jurusan']) ? (int)$_GET['jurusan'] : 0;
$where = $filter ? "WHERE p.jurusan_id = $filter" : "";

// Ambil data pendaftar (terbaru dulu)
$data_pendaftar = mysqli_query($conn,
  "SELECT p.*, j.nama as jurusan_name
   FROM pendaftar p
   JOIN jurusan j ON p.jurusan_id = j.id
   $where
   ORDER BY p.tanggal_daftar DESC"
);

// Ambil daftar jurusan untuk filter dropdown (dipakai dua kali -> re-query aman)
$jur_q = mysqli_query($conn, "SELECT id, nama, tingkat FROM jurusan ORDER BY tingkat, nama");

// Ambil pengumuman untuk panel bawah
$ann_q = mysqli_query($conn, "SELECT id, judul, isi, created_at FROM pengumuman ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <style>
    /* kecil & rapi: tombol aksi pada tabel */
    .btn-sm { padding:6px 10px; font-size:13px; border-radius:10px; display:inline-flex; align-items:center; gap:8px; text-decoration:none; }
    .btn-sm .fa { line-height:1; }
    .btn-danger-sm { background:linear-gradient(90deg,#ef4444,#ef6b6b); color:#fff; border:none; }
    .btn-success-sm { background:linear-gradient(90deg,#16a34a,#34c759); color:#fff; border:none; }
    .btn-primary-sm { background:linear-gradient(90deg,#7c3aed,#a78bfa); color:#fff; border:none; }
    .btn-light-sm { background:#fff;border:1px solid #ece7ff;color:#6d28d9;padding:6px 10px;border-radius:10px; }
    .actions-cell { display:flex; gap:8px; flex-wrap:wrap; align-items:center; }

    /* responsive table kecil */
    @media (max-width:880px) {
      .table th, .table td { font-size:13px; }
      .btn-sm { font-size:12px; padding:6px 8px; }
    }

    /* layout minor untuk preview kolom transkrip */
    .file-link { display:inline-flex; align-items:center; gap:8px; padding:6px 8px; border-radius:8px; background:#faf5ff; color:#6d28d9; text-decoration:none; }
    .file-info { color:#6b7280; font-size:13px; }
  </style>
</head>
<body>
<div class="container">

  <!-- header -->
  <div class="card" style="display:flex;justify-content:space-between;align-items:center">
    <div>
      <h3 style="margin:0"><i class="fa-solid fa-gauge-high"></i> Dashboard Admin</h3>
      <div style="color:#6b7280;font-size:13px;margin-top:6px">Kelola pendaftar dan pengumuman PPDB</div>
    </div>

    <div style="display:flex;gap:8px;align-items:center">
      <a href="../pages/beranda.php" class="btn" style="text-decoration:none"><i class="fa-solid fa-arrow-left"></i> Lihat Situs</a>
      <a href="logout.php" class="btn btn-secondary"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
  </div>

  <!-- notifikasi -->
  <?php if($info_msg): ?>
    <div style="margin-top:12px;padding:12px;background:#f8fafc;border:1px solid #e6fffa;color:#065f46;border-radius:8px">
      <?=htmlspecialchars($info_msg)?>
    </div>
  <?php endif; ?>

  <!-- BAGIAN 1: Data Pendaftar -->
  <div class="card" style="margin-top:18px">
    <h3 style="display:flex;align-items:center;gap:8px"><i class="fa-solid fa-users"></i> Data Pendaftar</h3>

    <form method="GET" style="margin:12px 0;display:flex;gap:8px;align-items:center">
      <select name="jurusan">
        <option value="0">-- Semua Jurusan --</option>
        <?php
        // re-query jurusan untuk dropdown
        $jur_q2 = mysqli_query($conn, "SELECT id,nama FROM jurusan ORDER BY tingkat,nama");
        while($jj = mysqli_fetch_assoc($jur_q2)) {
        ?>
          <option value="<?= (int)$jj['id'] ?>" <?=($filter==(int)$jj['id'])?'selected':''?> ><?=htmlspecialchars($jj['nama'])?></option>
        <?php } ?>
      </select>

      <button class="btn" type="submit"><i class="fa-solid fa-filter"></i> Filter</button>
      <a href="dashboard.php" class="btn btn-light" style="margin-left:auto;color:#6d28d9;text-decoration:none"><i class="fa-solid fa-rotate"></i> Reset</a>
    </form>

    <div style="overflow-x:auto">
      <table class="table" style="width:100%;min-width:900px">
        <thead>
          <tr>
            <th>No.Reg</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Transkrip</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($data_pendaftar) == 0): ?>
            <tr><td colspan="7">Belum ada pendaftar</td></tr>
          <?php else: while($r = mysqli_fetch_assoc($data_pendaftar)): ?>
            <tr>
              <td><?=htmlspecialchars($r['no_reg'])?></td>
              <td><?=htmlspecialchars($r['nama'])?></td>
              <td><?=htmlspecialchars($r['jurusan_name'])?></td>
              <td><?=htmlspecialchars($r['tanggal_daftar'])?></td>
              <td>
                <span class="status-badge <?=($r['status']=='Menunggu'?'wait':($r['status']=='Verifikasi'?'verif':($r['status']=='Lulus'?'lulus':'tolak')) )?>">
                  <?=htmlspecialchars($r['status'])?>
                </span>
              </td>

              <!-- kolom transkrip: link preview / keterangan -->
              <td>
                <?php if(!empty($r['transkrip_filename'])): 
                    $safeFile = htmlspecialchars($r['transkrip_filename']);
                    $fileUrl = "../uploads/transkrip/" . $r['transkrip_filename'];
                ?>
                  <a class="file-link" href="<?=htmlspecialchars($fileUrl)?>" target="_blank" title="Buka transkrip">
                    <i class="fa-solid fa-file-pdf"></i> Lihat PDF
                  </a>
                  <div class="file-info"><?=isset($r['transkrip_size'])?round($r['transkrip_size']/1024,1).' KB':''?></div>
                <?php else: ?>
                  <span class="file-info">Tidak ada</span>
                <?php endif; ?>
              </td>

              <td>
                <div class="actions-cell">
                  <!-- Verifikasi -->
                  <a href="verifikasi.php?id=<?=$r['id']?>&s=Verifikasi" class="btn-sm btn-primary-sm" title="Verifikasi">
                    <i class="fa-solid fa-check"></i> Verif
                  </a>

                  <!-- Lulus -->
                  <a href="verifikasi.php?id=<?=$r['id']?>&s=Lulus" class="btn-sm btn-success-sm" title="Tandai Lulus">
                    <i class="fa-solid fa-graduation-cap"></i> Lulus
                  </a>

                  <!-- Tolak -->
                  <a href="verifikasi.php?id=<?=$r['id']?>&s=Tidak Lulus" class="btn-sm btn-danger-sm" title="Tolak pendaftar">
                    <i class="fa-solid fa-xmark"></i> Tolak
                  </a>

                  <!-- Hapus pendaftar -->
                  <a href="dashboard.php?hapus_pendaftar=<?=$r['id']?>"
                     class="btn-sm btn-danger-sm"
                     onclick="return confirm('Hapus data pendaftar <?=htmlspecialchars(addslashes($r['nama']))?> (No.Reg <?=htmlspecialchars($r['no_reg'])?>)?')"
                     title="Hapus pendaftar">
                    <i class="fa-solid fa-trash"></i> Hapus
                  </a>
                </div>
              </td>
            </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- BAGIAN 2: Kelola Pengumuman -->
  <div class="card" style="margin-top:18px">
    <h3 style="display:flex;align-items:center;gap:8px"><i class="fa-solid fa-bullhorn"></i> Kelola Pengumuman</h3>

    <!-- Form tambah pengumuman -->
    <form method="POST" style="margin-top:10px">
      <div class="form-row">
        <label>Judul Pengumuman</label>
        <input type="text" name="judul" required>
      </div>
      <div class="form-row">
        <label>Isi Pengumuman</label>
        <textarea name="isi" rows="4" required></textarea>
      </div>
      <button class="btn" type="submit" name="tambah_pengumuman"><i class="fa-solid fa-paper-plane"></i> Simpan Pengumuman</button>
    </form>

    <!-- List pengumuman -->
    <div style="margin-top:16px;overflow-x:auto">
      <table class="table" style="width:100%">
        <thead>
          <tr><th>Judul</th><th>Isi</th><th>Tanggal</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($ann_q) == 0): ?>
            <tr><td colspan="4">Belum ada pengumuman</td></tr>
          <?php else: while($a = mysqli_fetch_assoc($ann_q)): ?>
            <tr>
              <td><?=htmlspecialchars($a['judul'])?></td>
              <td style="max-width:520px"><?=nl2br(htmlspecialchars(substr($a['isi'],0,220)))?><?=strlen($a['isi'])>220?'...':''?></td>
              <td><?=date('d M Y', strtotime($a['created_at']))?></td>
              <td>
                <a class="btn-sm btn-danger-sm"
                   href="dashboard.php?hapus_pengumuman=<?=$a['id']?>"
                   onclick="return confirm('Hapus pengumuman: <?=htmlspecialchars(addslashes($a['judul']))?> ?')">
                  <i class="fa-solid fa-trash"></i> Hapus
                </a>
              </td>
            </tr>
          <?php endwhile; endif; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
</body>
</html>
