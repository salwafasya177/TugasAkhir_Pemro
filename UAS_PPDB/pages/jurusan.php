<?php
include "../config/database.php";
include "../includes/header.php";

$filter = isset($_GET['tingkat']) ? mysqli_real_escape_string($conn, $_GET['tingkat']) : '';
$qry = "SELECT id,nama,tingkat,kategori FROM jurusan";
if($filter) $qry .= " WHERE tingkat='".mysqli_real_escape_string($conn, $filter)."'";
$qry .= " ORDER BY tingkat, nama";
$jurusan_q = mysqli_query($conn, $qry);
?>
<div class="card">
  <h3><i class="fa-solid fa-layer-group"></i> Daftar Jurusan</h3>

  <div style="margin-top:12px;margin-bottom:12px">
    <a href="jurusan.php" class="btn" style="background:linear-gradient(90deg,#7c3aed,#a78bfa);">Semua</a>
    <a href="jurusan.php?tingkat=SMA" class="btn" style="background:linear-gradient(90deg,#06b6d4,#1fb6d8);margin-left:8px">SMA</a>
    <a href="jurusan.php?tingkat=SMK" class="btn" style="background:linear-gradient(90deg,#f472b6,#fb7185);margin-left:8px">SMK</a>
  </div>

  <div class="grid-jurusan">
    <?php while($j = mysqli_fetch_assoc($jurusan_q)){ ?>
      <div class="jurusan-card">
        <strong><?=htmlspecialchars($j['nama'])?></strong>
        <div style="color:#6b7280;font-size:13px"><?=htmlspecialchars($j['tingkat'])?> • <?=htmlspecialchars($j['kategori'])?></div>
      </div>
    <?php } ?>
  </div>
</div>

<?php include "../includes/footer.php"; ?>
