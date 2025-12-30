<?php
// includes/header.php
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PPDB Sekolah</title>

  <!-- FAVICON -->
  <link rel="icon" type="image/x-icon" href="../assets/img/favicon.ico">
  <link rel="shortcut icon" href="../assets/img/favicon.png">

  <!-- GOOGLE FONT -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- FONT AWESOME -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- GLOBAL CSS -->
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header class="navbar">
  <div class="brand">
    <img src="../assets/img/logo.png" alt="Logo Sekolah"
         onerror="this.style.display='none'">
    <div>
      <div class="school-name">PPDB SEKOLAH</div>
      <div class="school-sub">Penerimaan Peserta Didik Baru</div>
    </div>
  </div>

  <ul class="nav-links">
    <li>
      <a href="beranda.php">
        <i class="fa-solid fa-house"></i> Beranda
      </a>
    </li>
    <li>
      <a href="profil.php">
        <i class="fa-solid fa-school"></i> Profil
      </a>
    </li>
    <li>
      <a href="jurusan.php">
        <i class="fa-solid fa-layer-group"></i> Jurusan
      </a>
    </li>
    <li>
      <a href="informasi.php">
        <i class="fa-solid fa-circle-info"></i> Informasi
      </a>
    </li>
    <li>
      <a href="daftar.php" class="nav-btn">
        <i class="fa-solid fa-pen-to-square"></i> Daftar
      </a>
    </li>
  </ul>
</header>

<main class="container">
