<?php
include "../config/database.php";
include "../includes/header.php";
?>

<div class="card">
  <h2><i class="fa-solid fa-school"></i> Profil Sekolah</h2>
  <p style="color:#6b7280;margin-top:8px">
    Sekolah kami merupakan lembaga pendidikan formal yang berkomitmen dalam mencetak generasi unggul,
    berkarakter, dan siap menghadapi tantangan global melalui pendidikan yang berkualitas dan berorientasi masa depan.
  </p>

  <!-- Sejarah -->
  <h3 style="margin-top:22px"><i class="fa-solid fa-clock-rotate-left"></i> Sejarah Singkat</h3>
  <p style="margin-top:8px">
    Sekolah ini didirikan sebagai bentuk kepedulian terhadap peningkatan kualitas pendidikan di Indonesia.
    Sejak awal berdiri, sekolah telah mengalami perkembangan signifikan baik dari sisi sarana prasarana,
    kualitas tenaga pendidik, maupun prestasi akademik dan non-akademik peserta didik.
    Hingga saat ini, sekolah terus berinovasi mengikuti perkembangan teknologi dan kebutuhan dunia industri.
  </p>

  <!-- Visi -->
  <h3 style="margin-top:18px"><i class="fa-solid fa-bullseye"></i> Visi</h3>
  <p>
    Menjadi lembaga pendidikan unggulan yang menghasilkan lulusan berprestasi,
    berkarakter kuat, berwawasan teknologi, dan mampu bersaing di tingkat nasional maupun global.
  </p>

  <!-- Misi -->
  <h3 style="margin-top:18px"><i class="fa-solid fa-list-check"></i> Misi</h3>
  <ol style="margin-left:18px;color:#374151;margin-top:8px">
    <li>Menyelenggarakan proses pembelajaran yang aktif, kreatif, dan inovatif.</li>
    <li>Mengembangkan kompetensi akademik dan keterampilan peserta didik sesuai bakat dan minat.</li>
    <li>Membentuk karakter peserta didik yang berakhlak mulia, disiplin, dan bertanggung jawab.</li>
    <li>Mengintegrasikan teknologi informasi dalam kegiatan pembelajaran dan manajemen sekolah.</li>
    <li>Menjalin kerja sama dengan dunia industri, perguruan tinggi, dan masyarakat.</li>
  </ol>

  <!-- Keunggulan -->
  <h3 style="margin-top:18px"><i class="fa-solid fa-star"></i> Keunggulan Sekolah</h3>
  <ul style="margin-left:18px;color:#374151;margin-top:8px">
    <li>Kurikulum yang disesuaikan dengan perkembangan zaman dan kebutuhan industri.</li>
    <li>Tenaga pendidik profesional dan berpengalaman.</li>
    <li>Fasilitas pembelajaran modern dan berbasis teknologi.</li>
    <li>Lingkungan sekolah yang aman, nyaman, dan kondusif.</li>
    <li>Dukungan kegiatan ekstrakurikuler untuk pengembangan minat dan bakat.</li>
  </ul>

  <!-- Fasilitas -->
  <h3 style="margin-top:18px"><i class="fa-solid fa-building"></i> Fasilitas</h3>
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:10px">
    <div class="jurusan-card">
      <i class="fa-solid fa-laptop-code"></i>
      <strong>Laboratorium Komputer</strong>
      <div style="font-size:13px;color:#6b7280">Mendukung pembelajaran berbasis teknologi</div>
    </div>
    <div class="jurusan-card">
      <i class="fa-solid fa-book-open"></i>
      <strong>Perpustakaan</strong>
      <div style="font-size:13px;color:#6b7280">Sumber literasi dan referensi belajar</div>
    </div>
    <div class="jurusan-card">
      <i class="fa-solid fa-wifi"></i>
      <strong>Akses Internet</strong>
      <div style="font-size:13px;color:#6b7280">Mendukung pembelajaran digital</div>
    </div>
  </div>

  <!-- Akreditasi -->
  <h3 style="margin-top:18px"><i class="fa-solid fa-certificate"></i> Akreditasi</h3>
  <p>
    Sekolah telah terakreditasi dengan peringkat <strong>A</strong> oleh Badan Akreditasi Nasional Sekolah/Madrasah (BAN-S/M),
    sebagai bukti komitmen terhadap mutu pendidikan dan pelayanan akademik.
  </p>

  <!-- Kontak -->
  <h3 style="margin-top:18px"><i class="fa-solid fa-address-book"></i> Informasi Kontak</h3>
  <table class="table" style="margin-top:10px">
    <tr>
      <th>Alamat</th>
      <td>Jl. Pendidikan No. 123, Kota Contoh, Indonesia</td>
    </tr>
    <tr>
      <th>Email</th>
      <td>info@sekolah.ac.id</td>
    </tr>
    <tr>
      <th>Telepon</th>
      <td>(021) 1234-5678</td>
    </tr>
  </table>

</div>

<?php include "../includes/footer.php"; ?>
