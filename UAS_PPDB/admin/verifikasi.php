<?php
session_start();
include "../config/database.php";
if (!isset($_SESSION['admin'])) header("Location: login.php");

if (isset($_GET['id']) && isset($_GET['s'])) {
  $id = (int)$_GET['id'];
  $s = mysqli_real_escape_string($conn, $_GET['s']);
  mysqli_query($conn, "UPDATE pendaftar SET status='$s' WHERE id=$id");
}
header("Location: dashboard.php");
exit;
?>