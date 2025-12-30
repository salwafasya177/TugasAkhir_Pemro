<?php
include "../config/database.php";
include "../includes/header.php";

$reg = isset($_GET['reg']) ? $_GET['reg'] : null;
$data = null;
if ($reg) {
  $stmt = mysqli_prepare($conn, "SELECT p.*, j.nama as jurusan_name FROM pendaftar p JOIN jurusan j ON p.jurusan_id=j.id WHERE p.no_reg=? LIMIT 1");
  mysqli_stmt_bind_param($stmt, "s", $reg);
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
  $data = mysqli_fetch_assoc($res);
  mysqli_stmt_close($stmt);
}
?>
<div class="card">
  <?php if($data){ ?>
    <h3>Status Pendaftaran (<?=htmlspecialchars($data['no_reg'])?>)</h3>
    <p><b>Nama:</b> <?=htmlspecialchars($data['nama'])?></p>
    <p><b>Jurusan:</b> <?=htmlspecialchars($data['jurusan_name'])?></p>
    <p><b>Status:</b>
      <span class="status-badge <?=($data['status']=='Menunggu'?'wait':($data['status']=='Verifikasi'?'verif':($data['status']=='Lulus'?'lulus':'tolak')) )?>">
        <?=htmlspecialchars($data['status'])?>
      </span>
    </p>
    <br>
   <button class="btn" type="button"
          onclick="window.location.href='beranda.php'">
      <i class="fa-solid fa-arrow-left"></i> Kembali ke beranda
      </button>

  <?php } else { ?>
    <h3>Cek Status</h3>
    <form method="GET" style="margin-top:12px">
      <div class="form-row">
        <label>No. Registrasi</label>
        <input type="text" name="reg" placeholder="Masukkan No. Registrasi">
      </div>
      <button class="btn" type="submit"><i class="fa-solid fa-magnifying-glass"></i> Cek</button>
      <button class="btn" type="button"
          onclick="window.location.href='beranda.php'">
      <i class="fa-solid fa-arrow-left"></i> Kembali ke beranda
      </button>
    </form>
  <?php } ?>
</div>
<?php include "../includes/footer.php"; ?>