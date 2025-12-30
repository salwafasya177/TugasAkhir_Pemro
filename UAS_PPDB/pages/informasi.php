<?php
include "../config/database.php";
include "../includes/header.php";
?>

<div class="card">

  <!-- HERO INFORMASI -->
  <div style="
    display:grid;
    grid-template-columns:1.2fr 0.8fr;
    gap:24px;
    align-items:center;
    margin-bottom:28px;
  ">
    <div>
      <h2><i class="fa-solid fa-circle-info"></i> Informasi PPDB</h2>
      <p style="color:#6b7280;margin-top:10px">
        Halaman ini berisi informasi resmi terkait proses Penerimaan Peserta Didik Baru (PPDB).
        Calon peserta didik dan orang tua dapat memahami alur pendaftaran, persyaratan,
        jadwal, serta melakukan interaksi langsung dengan sistem PPDB sekolah.
      </p>
    </div>

    <!-- LOGO / ILUSTRASI -->
    <div style="text-align:center">
      <img 
        src="../assets/img/logo-ppdb2.png"
        alt="PPDB Sekolah"
        style="width:100%;max-width:320px"
      >
    </div>
  </div>

  <hr style="margin:28px 0;border:none;height:1px;background:linear-gradient(90deg,#ede9fe,#c4b5fd,#ede9fe);">

  <!-- INFORMASI UTAMA -->
  <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px">

    <div class="jurusan-card">
      <i class="fa-solid fa-file-lines"></i>
      <strong>Persyaratan Pendaftaran</strong>
      <ul style="font-size:14px;color:#6b7280;margin-top:8px;margin-left:16px">
        <li>Nama</li>
        <li>Email</li>
        <li>No Telepon yang dapet dihubungi</li>
        <li>Asal Sekolah</li>
        <li>Transkrip Nilai</li>
      </ul>
    </div>

    <div class="jurusan-card">
      <i class="fa-solid fa-calendar-days"></i>
      <strong>Jadwal PPDB</strong>
      <ul style="font-size:14px;color:#6b7280;margin-top:8px;margin-left:16px">
        <li>Pendaftaran: <b>1 – 30 Juni</b></li>
        <li>Verifikasi: <b>1 – 5 Juli</b></li>
        <li>Pengumuman: <b>7 Juli</b></li>
      </ul>
    </div>

    <div class="jurusan-card">
      <i class="fa-solid fa-diagram-project"></i>
      <strong>Alur Pendaftaran</strong>
      <ol style="font-size:14px;color:#6b7280;margin-top:8px;margin-left:16px">
        <li>Isi formulir pendaftaran online</li>
        <li>Pilih jurusan</li>
        <li>Submit data</li>
        <li>Cek status pendaftaran</li>
      </ol>
    </div>

  </div>

  <hr style="margin:28px 0;border:none;height:1px;background:linear-gradient(90deg,#ede9fe,#c4b5fd,#ede9fe);">

  <!-- INTERAKSI USER BIAR GAK SEPI BENER -->
  <h3><i class="fa-solid fa-users"></i> Layanan Interaktif PPDB</h3>

  <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin-top:12px">

    <div class="jurusan-card">
      <i class="fa-solid fa-user-plus"></i>
      <strong>Pendaftaran Online</strong>
      <p style="font-size:14px;color:#6b7280;margin-top:6px">
        Calon peserta didik dapat melakukan pendaftaran secara mandiri melalui sistem online.
      </p>
      <a href="daftar.php" class="btn" style="margin-top:10px">
        <i class="fa-solid fa-paper-plane"></i> Mulai Daftar
      </a>
    </div>

    <div class="jurusan-card">
      <i class="fa-solid fa-magnifying-glass"></i>
      <strong>Cek Status Pendaftaran</strong>
      <p style="font-size:14px;color:#6b7280;margin-top:6px">
        Pantau status pendaftaran dan hasil seleksi secara real-time menggunakan nomor registrasi.
      </p>
      <a href="status.php" class="btn" style="margin-top:10px;background:linear-gradient(90deg,#06b6d4,#22d3ee)">
        <i class="fa-solid fa-chart-line"></i> Cek Status
      </a>
    </div>

  </div>

  <hr style="margin:28px 0;border:none;height:1px;background:linear-gradient(90deg,#ede9fe,#c4b5fd,#ede9fe);">

  <!-- KONTAK -->
  <h3><i class="fa-solid fa-address-book"></i> Kontak Panitia PPDB</h3>
  <table class="table" style="margin-top:10px">
    <tr>
      <th>Email</th>
      <td>ppdb@sekolah.ac.id</td>
    </tr>
    <tr>
      <th>Telepon</th>
      <td>(021) 555-1234</td>
    </tr>
    <tr>
      <th>Jam Layanan</th>
      <td>Senin – Jumat, 08.00 – 15.00 WIB</td>
    </tr>
  </table>

</div>

<?php include "../includes/footer.php"; ?>
