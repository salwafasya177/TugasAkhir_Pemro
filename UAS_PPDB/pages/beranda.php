<?php
include "../config/database.php";
include "../includes/header.php";

/* ----- statistik dinamis ----- */
$tot_pendaftar_q = mysqli_query($conn, "SELECT COUNT(*) as cnt FROM pendaftar");
$tot_pendaftar = mysqli_fetch_assoc($tot_pendaftar_q)['cnt'] ?? 0;

$tot_jurusan_q = mysqli_query($conn, "SELECT tingkat, COUNT(*) as cnt FROM jurusan GROUP BY tingkat");
$tot_sma = 0; $tot_smk = 0;
while($r = mysqli_fetch_assoc($tot_jurusan_q)){
    if($r['tingkat'] === 'SMA') $tot_sma = $r['cnt'];
    if($r['tingkat'] === 'SMK') $tot_smk = $r['cnt'];
}

/* pendaftar terbaru (scroll area)*/
$recent_q = mysqli_query($conn, "SELECT p.no_reg,p.nama,j.nama as jurusan_name,p.tanggal_daftar
  FROM pendaftar p JOIN jurusan j ON p.jurusan_id=j.id
  ORDER BY p.tanggal_daftar DESC LIMIT 50");

/* ambil pengumuman dari DB; fallback jika kosong  */
$ann_list = [];
$pengumuman_q = @mysqli_query($conn, "SELECT id, judul, isi, created_at FROM pengumuman ORDER BY created_at DESC LIMIT 10");
if ($pengumuman_q) {
    while ($row = mysqli_fetch_assoc($pengumuman_q)) {
        $ann_list[] = $row;
    }
}
if (count($ann_list) === 0) {
    $ann_list = [
        ["judul"=>"Pendaftaran Jalur Prestasi Dibuka","isi"=>"Pelamar jalur prestasi wajib melampirkan sertifikat/piagam sesuai ketentuan.","created_at"=>date('Y-m-d H:i:s')],
        ["judul"=>"Workshop Persiapan Tes Masuk","isi"=>"Workshop online diadakan setiap Sabtu. Cek jadwal di halaman Informasi.","created_at"=>date('Y-m-d H:i:s')],
        ["judul"=>"Pengumuman Hasil Tahap 1","isi"=>"Hasil seleksi tahap 1 akan diumumkan pada tanggal 5 Juli.","created_at"=>date('Y-m-d H:i:s')]
    ];
}

/* ----- jadwal*/
$jadwal = [
  ["label"=>"Pendaftaran","value"=>"1 Juni – 30 Juni"],
  ["label"=>"Seleksi","value"=>"1 Juli – 5 Juli"],
  ["label"=>"Pengumuman","value"=>"6 Juli"],
  ["label"=>"Daftar Ulang","value"=>"7 Juli – 10 Juli"]
];
?>

<!-- HERO UTAMA -->
<div class="card hero" style="align-items:flex-start; gap:28px;">

  <!-- KIRI: headline  -->
  <div style="min-width:0">
    <h1 style="margin-bottom:6px;"><i class="fa-solid fa-graduation-cap" style="color:#553CFA;margin-right:10px"></i> Penerimaan Peserta Didik Baru</h1>
    <p class="lead">Pendaftaran online resmi untuk SMA &amp; SMK. Pilih jurusan sesuai minat, daftar cepat, dan pantau status pendaftaran secara real-time.</p>

    <div style="margin-top:18px;display:flex;gap:12px;flex-wrap:wrap">
      <a href="daftar.php" class="btn"><i class="fa-solid fa-paper-plane"></i> Daftar Sekarang</a>
      <a href="../admin/login.php" class="btn btn-secondary"><i class="fa-solid fa-user-shield"></i> Panel Admin</a>
      <a href="jurusan.php" class="btn" style="background:linear-gradient(90deg,#a78bfa,#c4b5fd)"><i class="fa-solid fa-magnifying-glass"></i> Lihat Semua Jurusan</a>
    </div>

    <!-- fitur grid: tiap card ada icon kiri atas --> 
    <div style="margin-top:26px;display:grid;grid-template-columns:repeat(2,1fr);gap:14px">
      <div class="jurusan-card" style="position:relative;overflow:visible">
        <div style="display:flex;align-items:flex-start;gap:12px">
          <div style="width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center">
            <i class="fa-solid fa-circle-check" style="color:#7c3aed;font-size:18px"></i>
          </div>
          <div>
            <strong>Proses Online</strong>
            <div style="font-size:13px;color:#6b7280;margin-top:6px">Daftar, upload berkas, dan cek status secara online — cepat & transparan.</div>
          </div>
        </div>
      </div>

      <div class="jurusan-card" style="position:relative;overflow:visible">
        <div style="display:flex;align-items:flex-start;gap:12px">
          <div style="width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center">
            <i class="fa-solid fa-chalkboard-user" style="color:#7c3aed;font-size:18px"></i>
          </div>
          <div>
            <strong>Program Kompetitif</strong>
            <div style="font-size:13px;color:#6b7280;margin-top:6px">Jurusan SMA &amp; SMK terstandar, kurikulum relevan industri.</div>
          </div>
        </div>
      </div>

      <div class="jurusan-card" style="position:relative;overflow:visible">
        <div style="display:flex;align-items:flex-start;gap:12px">
          <div style="width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center">
            <i class="fa-solid fa-shield-halved" style="color:#7c3aed;font-size:18px"></i>
          </div>
          <div>
            <strong>Keamanan Data</strong>
            <div style="font-size:13px;color:#6b7280;margin-top:6px">Data peserta tersimpan aman, hanya admin berwenang mengubah.</div>
          </div>
        </div>
      </div>

      <div class="jurusan-card" style="position:relative;overflow:visible">
        <div style="display:flex;align-items:flex-start;gap:12px">
          <div style="width:44px;height:44px;border-radius:10px;display:flex;align-items:center;justify-content:center">
            <i class="fa-solid fa-eye" style="color:#7c3aed;font-size:18px"></i>
          </div>
          <div>
            <strong>Transparansi</strong>
            <div style="font-size:13px;color:#6b7280;margin-top:6px">Informasi hasil dan pengumuman dipublikasikan resmi & dapat diakses publik.</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ALUR PENDAFTARAN -->
<div style="margin-top:24px">
  <h3 style="margin-bottom:12px">
    <i class="fa-solid fa-route" style="color:#7c3aed;margin-right:8px"></i>
    Alur Pendaftaran PPDB
  </h3>

  <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:14px">
    <div class="jurusan-card">
      <div style="display:flex;gap:12px">
        <i class="fa-solid fa-user-plus" style="color:#7c3aed;font-size:20px"></i>
        <div>
          <strong>1. Registrasi Akun</strong>
          <div style="font-size:13px;color:#6b7280;margin-top:4px">
            Calon peserta mengisi formulir pendaftaran secara online.
          </div>
        </div>
      </div>
    </div>

    <div class="jurusan-card">
      <div style="display:flex;gap:12px">
        <i class="fa-solid fa-file-arrow-up" style="color:#7c3aed;font-size:20px"></i>
        <div>
          <strong>2. Upload Berkas</strong>
          <div style="font-size:13px;color:#6b7280;margin-top:4px">
            Upload dokumen persyaratan.
          </div>
        </div>
      </div>
    </div>

    <div class="jurusan-card">
      <div style="display:flex;gap:12px">
        <i class="fa-solid fa-clipboard-check" style="color:#7c3aed;font-size:20px"></i>
        <div>
          <strong>3. Verifikasi</strong>
          <div style="font-size:13px;color:#6b7280;margin-top:4px">
            Admin memverifikasi data dan kelengkapan berkas.
          </div>
        </div>
      </div>
    </div>

    <div class="jurusan-card">
      <div style="display:flex;gap:12px">
        <i class="fa-solid fa-bullhorn" style="color:#7c3aed;font-size:20px"></i>
        <div>
          <strong>4. Pengumuman</strong>
          <div style="font-size:13px;color:#6b7280;margin-top:4px">
            Hasil seleksi diumumkan secara resmi di website.
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- KEUNGGULAN SEKOLAH -->
<div style="margin-top:26px">
  <h3 style="margin-bottom:12px">
    <i class="fa-solid fa-star" style="color:#7c3aed;margin-right:8px"></i>
    Kenapa Memilih Sistem Kami?
  </h3>

  <div style="display:flex;flex-direction:column;gap:10px">
    <div class="jurusan-card">
      <i class="fa-solid fa-award" style="color:#7c3aed;margin-right:8px"></i>
      Sekolah terakreditasi dengan standar pendidikan nasional.
    </div>

    <div class="jurusan-card">
      <i class="fa-solid fa-user-graduate" style="color:#7c3aed;margin-right:8px"></i>
      Lulusan memiliki daya saing tinggi dan siap ke jenjang berikutnya.
    </div>

    <div class="jurusan-card">
      <i class="fa-solid fa-people-group" style="color:#7c3aed;margin-right:8px"></i>
      Didukung tenaga pendidik profesional dan berpengalaman.
    </div>

    <div class="jurusan-card">
      <i class="fa-solid fa-laptop-code" style="color:#7c3aed;margin-right:8px"></i>
      Fasilitas pembelajaran modern dan berbasis teknologi.
    </div>
  </div>
</div>

  </div>

  <!-- KANAN: panel jadwal + pengumuman + form -->
  <div style="display:flex;flex-direction:column;gap:14px;width:100%;max-width:420px">

    <!-- ringkasan pendaftar -->
    <div class="card" style="padding:18px">
      <div style="display:flex;justify-content:space-between;align-items:center">
        <div>
          <div style="font-size:13px;color:#6b7280">Total Pendaftar</div>
          <div style="font-size:28px;font-weight:700"><?= intval($tot_pendaftar) ?></div>
        </div>
        <div style="width:56px;height:56px;border-radius:12px;background:linear-gradient(90deg,#f3e8ff,#efe8ff);display:flex;align-items:center;justify-content:center">
          <i class="fa-solid fa-users" style="font-size:26px;color:#6d28d9"></i>
        </div>
      </div>

      <div style="margin-top:12px;display:flex;gap:10px">
        <div style="flex:1;text-align:center">
          <div style="font-weight:700;font-size:18px"><?= intval($tot_sma) ?></div>
          <div style="font-size:12px;color:#6b7280">Jurusan SMA</div>
        </div>
        <div style="flex:1;text-align:center">
          <div style="font-weight:700;font-size:18px"><?= intval($tot_smk) ?></div>
          <div style="font-size:12px;color:#6b7280">Jurusan SMK</div>
        </div>
      </div>
    </div>

    <!-- jadwal -->
    <div class="card" style="padding:16px">
      <div style="display:flex;align-items:center;gap:10px">
        <div style="width:40px;height:40px;border-radius:10px;background:#f7f2ff;display:flex;align-items:center;justify-content:center"><i class="fa-solid fa-calendar-days" style="color:#7c3aed"></i></div>
        <strong>Jadwal PPDB</strong>
      </div>
      <table class="table" style="margin-top:10px;font-size:14px">
        <?php foreach($jadwal as $j): ?>
          <tr><td style="width:60%"><?=htmlspecialchars($j['label'])?></td><td style="color:#374151"><?=htmlspecialchars($j['value'])?></td></tr>
        <?php endforeach; ?>
      </table>
    </div>

    <!-- pengumuman singkat -->
    <div class="card" style="padding:14px">
      <div style="display:flex;align-items:center;gap:10px">
        <div style="width:40px;height:40px;border-radius:10px;background:#fff0f6;display:flex;align-items:center;justify-content:center"><i class="fa-solid fa-bullhorn" style="color:#d946ef"></i></div>
        <strong>Pengumuman Singkat</strong>
      </div>

      <div style="margin-top:12px;display:flex;flex-direction:column;gap:10px">
        <?php $count=0; foreach($ann_list as $ann): if ($count++ >= 4) break; ?>
          <div style="padding:10px;border-radius:8px;background:#fff;border:1px solid #f3f0ff;display:flex;gap:12px;align-items:flex-start">
            <div style="width:44px;height:44px;border-radius:8px;background:linear-gradient(180deg,#fff,#fbf8ff);display:flex;align-items:center;justify-content:center">
              <i class="fa-solid fa-file-alt" style="color:#7c3aed"></i>
            </div>
            <div style="flex:1">
              <div style="font-weight:700;font-size:14px"><?=htmlspecialchars($ann['judul'])?></div>
              <div style="font-size:13px;color:#6b7280;margin-top:6px"><?=nl2br(htmlspecialchars(substr($ann['isi'],0,140)))?><?=strlen($ann['isi'])>140?'...':''?></div>
              <div style="font-size:11px;color:#9ca3af;margin-top:6px"><?=date('d M Y', strtotime($ann['created_at']))?></div>
            </div>
          </div>
        <?php endforeach; ?>

        <div style="text-align:center">
          <a href="informasi.php" class="btn btn-light" style="color:#6d28d9;text-decoration:none">Lihat Semua Pengumuman</a>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- STATISTIK SINGKAT -->
<section style="margin-top:22px">
  <div class="card">
    <h3><i class="fa-solid fa-chart-simple"></i> Statistik Singkat</h3>
    <div style="display:flex;gap:18px;margin-top:12px;flex-wrap:wrap">
      <div class="jurusan-card" style="text-align:center;min-width:180px">
        <div style="font-size:28px;font-weight:700"><?= intval($tot_pendaftar) ?></div>
        <div style="color:#6b7280">Total Pendaftar</div>
      </div>
      <div class="jurusan-card" style="text-align:center;min-width:180px">
        <div style="font-size:28px;font-weight:700"><?= intval($tot_sma) ?></div>
        <div style="color:#6b7280">Jurusan SMA</div>
      </div>
      <div class="jurusan-card" style="text-align:center;min-width:180px">
        <div style="font-size:28px;font-weight:700"><?= intval($tot_smk) ?></div>
        <div style="color:#6b7280">Jurusan SMK</div>
      </div>
    </div>
  </div>
</section>

<!-- PENDAFTAR TERBARU (dengan scrollbar agar area tidak memanjang) -->
<section style="margin-top:18px">
  <div class="card">
    <h3><i class="fa-solid fa-clock-rotate-left"></i> Pendaftar Terbaru</h3>

    <div class="recent-scroll" style="margin-top:12px">
      <table class="table" style="min-width:100%">
        <thead>
          <tr><th>No.Reg</th><th>Nama</th><th>Jurusan</th><th>Tanggal</th></tr>
        </thead>
        <tbody>
          <?php if(mysqli_num_rows($recent_q) == 0){ ?>
            <tr><td colspan="4">Belum ada pendaftar</td></tr>
          <?php } else {
            while($p = mysqli_fetch_assoc($recent_q)){ ?>
              <tr>
                <td><?=htmlspecialchars($p['no_reg'])?></td>
                <td><?=htmlspecialchars($p['nama'])?></td>
                <td><?=htmlspecialchars($p['jurusan_name'])?></td>
                <td><?=htmlspecialchars($p['tanggal_daftar'])?></td>
              </tr>
          <?php } } ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- BERITA & INFO + TOOLS -->
<section style="margin-top:18px;display:grid;grid-template-columns:1fr 360px;gap:18px">
  <div class="card">
    <h3><i class="fa-solid fa-newspaper"></i> Berita & Info</h3>

    <hr style="margin:16px 0;border:none;border-top:1px solid #f3f4f6">

    <article>
      <h4>Workshop & Tryout Gratis</h4>
      <p style="color:#6b7280;font-size:14px">Sekolah mengadakan workshop persiapan ujian masuk dan tryout online. Cek bagian pengumuman secara berkala.</p>
    </article>

    <hr style="margin:16px 0;border:none;border-top:1px solid #f3f4f6">

    <article>
      <h3>FAQ Cepat</h3>
      <br>
      <div>
        <strong>Apa syarat pendaftaran?</strong>
        <p style="color:#6b7280;font-size:13px">Data diri dan transkrip nilai lengkap.</p>

        <strong>Bagaimana proses verifikasi?</strong>
        <p style="color:#6b7280;font-size:13px">Admin akan verifikasi berkas. Hasil dapat dicek di halaman cek status.</p>
      </div>
    </article>
  </div>

  <div class="card">
    <h3><i class="fa-solid fa-info-circle"></i> Informasi</h3>

    <div style="margin-top:12px">
      <strong>Kontak Cepat</strong>
      <div style="color:#6b7280;font-size:13px;margin-top:6px">
        Email: <a href="mailto:ppdb@sekolah.ac.id">ppdb@sekolah.ac.id</a><br>
        Telp: (021) 1234-5678
      </div>
    </div>

    <hr style="margin:12px 0;border:none;border-top:1px solid #f3f4f6">

    <div style="display:flex;flex-direction:column;gap:8px;margin-top:8px">
      <a href="daftar.php" class="btn" style="text-align:center"><i class="fa-solid fa-pen-to-square"></i> Daftar Sekarang</a>
      <a href="jurusan.php" class="btn btn-light" style="text-align:center;color:#6d28d9"><i class="fa-solid fa-layer-group"></i> Pilih Jurusan</a>
      <a href="informasi.php" class="btn btn-light" style="text-align:center;color:#6d28d9"><i class="fa-solid fa-circle-info"></i> Info & Jadwal</a>
    </div>
  </div>
</section>

<?php include "../includes/footer.php"; ?>
