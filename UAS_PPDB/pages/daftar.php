<?php
include "../config/database.php";
include "../includes/header.php";

/* ambil data jurusan */
$jurusan_q = mysqli_query($conn, "SELECT id,nama,tingkat FROM jurusan ORDER BY tingkat, nama");

/* ambil pesan error dari redirect (jika ada) */
$error_msg = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>

<div class="card">
  <h2 style="margin-bottom:10px">
    <i class="fa-solid fa-pen-to-square"></i> Form Pendaftaran Peserta Didik Baru
  </h2>

  <p style="color:#6b7280;font-size:14px;margin-bottom:16px">
    Silakan lengkapi data diri dengan benar dan unggah dokumen yang dibutuhkan untuk proses seleksi.
  </p>

  <?php if($error_msg): ?>
    <div style="margin-bottom:14px;padding:12px;background:#fff1f2;border:1px solid #fecaca;color:#991b1b;border-radius:8px">
      <?= $error_msg ?>
    </div>
  <?php endif; ?>

  <form action="../process/simpan_pendaftaran.php"
        method="POST"
        enctype="multipart/form-data"
        style="margin-top:12px">

    <div class="form-row">
      <label><i class="fa-solid fa-user"></i> Nama Lengkap</label>
      <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
    </div>

    <div class="form-row">
      <label><i class="fa-solid fa-envelope"></i> Email</label>
      <input type="email" name="email" placeholder="contoh@email.com" required>
    </div>

    <div class="form-row">
      <label><i class="fa-solid fa-phone"></i> No. HP / WhatsApp</label>
      <input type="text" name="phone" placeholder="08xxxxxxxxxx">
    </div>

    <div class="form-row">
      <label><i class="fa-solid fa-school"></i> Asal Sekolah</label>
      <input type="text" name="asal_sekolah" placeholder="SMP / MTs asal">
    </div>

    <div class="form-row">
      <label><i class="fa-solid fa-layer-group"></i> Pilih Jurusan</label>
      <select name="jurusan_id" required>
        <option value="">-- Pilih Jurusan --</option>
        <?php while($j = mysqli_fetch_assoc($jurusan_q)){ ?>
          <option value="<?= $j['id'] ?>">
            <?= htmlspecialchars($j['nama']) ?> (<?= $j['tingkat'] ?>)
          </option>
        <?php } ?>
      </select>
    </div>

    <div class="form-row">
      <label>
        <i class="fa-solid fa-file-pdf"></i>
        Upload Transkrip / Rekap Nilai (PDF)
      </label>
      <input type="file"
             name="transkrip"
             accept="application/pdf"
             required>
      <small style="color:#6b7280;display:block;margin-top:6px">
        Format PDF, ukuran maksimal 5MB. Digunakan sebagai bahan verifikasi akademik.
      </small>
    </div>

    <div style="margin-top:18px;display:flex;gap:10px;flex-wrap:wrap">
      <button class="btn" type="submit">
        <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran
      </button>

      <a href="beranda.php"
         class="btn btn-light"
         style="color:#6d28d9;text-decoration:none">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
      </a>
    </div>

  </form>
</div>

<?php include "../includes/footer.php"; ?>
