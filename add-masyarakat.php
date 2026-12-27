<?php
session_start();
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['daftar']) || !csrf_valid($_POST['csrf_token'] ?? null)) {
  header('Location:register.php?pesan=lengkapi');
  exit;
}

$nik = trim($_POST['nik'] ?? '');
$nama = trim($_POST['nama'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';

if ($nik === '' || $nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6 || $password !== $password2) {
  header('Location:register.php?pesan=lengkapi');
  exit;
}

$check = mysqli_prepare($koneksi, 'SELECT id_masyarakat FROM tbl_masyarakat WHERE email = ? LIMIT 1');
mysqli_stmt_bind_param($check, 's', $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);
if (mysqli_stmt_num_rows($check) > 0) {
  mysqli_stmt_close($check);
  header('Location:register.php?pesan=email');
  exit;
}
mysqli_stmt_close($check);

$check = mysqli_prepare($koneksi, 'SELECT id_masyarakat FROM tbl_masyarakat WHERE nik = ? LIMIT 1');
mysqli_stmt_bind_param($check, 's', $nik);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);
$nikDipakai = mysqli_stmt_num_rows($check) > 0;
mysqli_stmt_close($check);
if ($nikDipakai) {
  header('Location:register.php?pesan=nik');
  exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($koneksi, 'INSERT INTO tbl_masyarakat (nik, nama, email, password) VALUES (?, ?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'ssss', $nik, $nama, $email, $hash);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

header('Location:' . ($ok ? 'login.php?pesan=terdaftar' : 'register.php?pesan=gagal'));
exit;
