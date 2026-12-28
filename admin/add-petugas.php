<?php
session_start();
require_once '../koneksi.php';
if (($_SESSION['level'] ?? '') !== 'Admin' || $_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
  header('Location:login.php?pesan=daftar');
  exit;
}
$nama = trim($_POST['nama'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$telepon = trim($_POST['telepon'] ?? '');
$password = $_POST['password'] ?? '';
if ($nama === '' || $telepon === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6 || $password !== ($_POST['password2'] ?? '')) {
  header('Location:tambah-petugas.php?err=lengkapi');
  exit;
}
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_petugas (nama, email, telepon, password, level) VALUES (?, ?, ?, ?, 'Petugas')");
mysqli_stmt_bind_param($stmt, 'ssss', $nama, $email, $telepon, $hash);
$ok = mysqli_stmt_execute($stmt);
$duplikat = mysqli_stmt_errno($stmt) === 1062;
mysqli_stmt_close($stmt);
header('Location:' . ($ok ? 'daftar-petugas.php?pesan=sukses' : 'tambah-petugas.php?err=' . ($duplikat ? 'email' : 'gagal')));
exit;
