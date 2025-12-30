<?php
session_start();
include "../config/database.php";
$msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $u = mysqli_real_escape_string($conn, $_POST['username']);
  $p = md5($_POST['password']); // demo only
  $res = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u' AND password='$p' LIMIT 1");
  if (mysqli_num_rows($res) == 1) {
    $_SESSION['admin'] = $u;
    header("Location: dashboard.php");
    exit;
  } else {
    $msg = "Login gagal, cek username atau password";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login Admin | PPDB Sekolah</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div style="max-width:520px;margin:60px auto">
  <div class="card">

    <h3><i class="fa-solid fa-user-lock"></i> Login Admin</h3>

    <?php if($msg){ ?>
      <div style="color:#ef4444;margin:10px 0;font-size:14px">
        <i class="fa-solid fa-triangle-exclamation"></i> <?= $msg ?>
      </div>
    <?php } ?>

    <form method="POST">

      <div class="form-row">
        <label>Username</label>
        <input name="username" required>
      </div>

      <div class="form-row">
        <label>Password</label>
        <input type="password" name="password" required>
      </div>

      <!-- BUTTON AREA -->
      <div style="display:flex;gap:12px;justify-content:space-between;margin-top:18px">

        <button class="btn" type="submit">
          <i class="fa-solid fa-right-to-bracket"></i> Login
        </button>

        <a href="../pages/beranda.php" class="btn" style="text-decoration:none">
          <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>

      </div>

    </form>

  </div>
</div>

</body>
</html>
