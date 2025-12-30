<?php
// process/simpan_pendaftaran.php
// Pastikan include koneksi DB
include "../config/database.php";

/* --- Hanya terima POST --- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../pages/daftar.php");
    exit;
}

/* --- Ambil & sanitasi input --- */
$nama   = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$email  = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone  = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$alamat = isset($_POST['asal_sekolah']) ? trim($_POST['asal_sekolah']) : '';
$jurusan_id = isset($_POST['jurusan_id']) ? (int) $_POST['jurusan_id'] : 0;

if ($nama === '' || $email === '' || $jurusan_id === 0) {
    $err = urlencode("Data wajib belum lengkap");
    header("Location: ../pages/daftar.php?error={$err}");
    exit;
}

/* --- generate nomor registrasi --- */
$no_reg = 'REG'.date('Y').strtoupper(substr(md5(uniqid('', true)),0,6));

/* --- siapkan upload dir --- */
$uploadDirRel = "../uploads/transkrip/"; // relative ke file ini
$uploadDirAbs = __DIR__ . "/../uploads/transkrip/"; // absolute path
if (!is_dir($uploadDirAbs)) {
    @mkdir($uploadDirAbs, 0755, true);
}

/* --- proses file (opsional) --- */
$transkrip_name = null;
$transkrip_mime = null;
$transkrip_size = null;

if (isset($_FILES['transkrip']) && $_FILES['transkrip']['error'] !== UPLOAD_ERR_NO_FILE) {
    $f = $_FILES['transkrip'];

    if ($f['error'] !== UPLOAD_ERR_OK) {
        $err = urlencode("Gagal upload file (kode: {$f['error']})");
        header("Location: ../pages/daftar.php?error={$err}");
        exit;
    }

    // cek ukuran (5 MB)
    if ($f['size'] > 5 * 1024 * 1024) {
        $err = urlencode("Ukuran PDF maksimal 5MB");
        header("Location: ../pages/daftar.php?error={$err}");
        exit;
    }

    // cek mime (reliable-ish)
    $fileTmp = $f['tmp_name'];
    $mime = mime_content_type($fileTmp);
    if ($mime !== 'application/pdf' && $mime !== 'application/x-pdf') {
        $err = urlencode("File harus berformat PDF");
        header("Location: ../pages/daftar.php?error={$err}");
        exit;
    }

    // buat nama file aman
    $newName = $no_reg . "_" . time() . ".pdf";
    $dst = $uploadDirAbs . $newName;
    if (!move_uploaded_file($fileTmp, $dst)) {
        $err = urlencode("Gagal memindahkan file ke folder upload");
        header("Location: ../pages/daftar.php?error={$err}");
        exit;
    }

    // berhasil
    $transkrip_name = $newName;
    $transkrip_mime = $mime;
    $transkrip_size = (int)$f['size'];

    // opsional: set permission file
    @chmod($dst, 0644);
}

/* --- escape untuk query --- */
$no_reg_e  = mysqli_real_escape_string($conn, $no_reg);
$nama_e    = mysqli_real_escape_string($conn, $nama);
$email_e   = mysqli_real_escape_string($conn, $email);
$phone_e   = mysqli_real_escape_string($conn, $phone);
$alamat_e  = mysqli_real_escape_string($conn, $alamat);
$jurusan_i = (int)$jurusan_id;

if ($transkrip_name !== null) {
    $t_name_e = "'" . mysqli_real_escape_string($conn, $transkrip_name) . "'";
    $t_mime_e = "'" . mysqli_real_escape_string($conn, $transkrip_mime) . "'";
    $t_size_e = (int)$transkrip_size;
    $t_time_e = "NOW()";
} else {
    // simpan NULL di DB jika tidak ada file
    $t_name_e = "NULL";
    $t_mime_e = "NULL";
    $t_size_e = "NULL";
    $t_time_e = "NULL";
}

/* --- query INSERT --- */
$sql = "
INSERT INTO pendaftar
(no_reg, nama, email, phone, alamat, jurusan_id,
 transkrip_filename, transkrip_mime, transkrip_size, transkrip_uploaded_at)
VALUES
('$no_reg_e','$nama_e','$email_e','$phone_e','$alamat_e',$jurusan_i,
 $t_name_e, $t_mime_e, $t_size_e, $t_time_e)
";

$res = mysqli_query($conn, $sql);
if ($res) {
    // sukses -> redirect ke halaman beranda atau status
    header("Location: ../pages/beranda.php?msg=" . urlencode("Pendaftaran berhasil"));
    exit;
} else {
    // kalau gagal, hapus file yang sudah diupload agar rapi
    if ($transkrip_name !== null) {
        $filePath = $uploadDirAbs . $transkrip_name;
        if (is_file($filePath)) @unlink($filePath);
    }

    // beri tahu error dari MySQL (berguna debugging)
    $err = urlencode("Gagal menyimpan data: " . mysqli_error($conn));
    header("Location: ../pages/daftar.php?error={$err}");
    exit;
}
