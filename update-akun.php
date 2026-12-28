<?php
session_start();
require_once 'koneksi.php';
if (empty($_SESSION['id_masyarakat']) || $_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['send']) || !csrf_valid($_POST['csrf_token'] ?? null)) {
  header('Location:login.php?pesan=no');
  exit;
}
$nama = trim($_POST['nama'] ?? '');
$id = (int)$_SESSION['id_masyarakat'];
$pass1 = $_POST['password1'] ?? '';
$pass2 = $_POST['password2'] ?? '';
if ($nama === '' || ($pass1 !== '' && ($pass1 !== $pass2 || strlen($pass1) < 6))) {
  header('Location:ubah-akun.php?pesan=sama');
  exit;
}
if ($pass1 === '') {
  $stmt = mysqli_prepare($koneksi, 'UPDATE tbl_masyarakat SET nama = ? WHERE id_masyarakat = ?');
  mysqli_stmt_bind_param($stmt, 'si', $nama, $id);
} else {
  $hash = password_hash($pass1, PASSWORD_DEFAULT);
  $stmt = mysqli_prepare($koneksi, 'UPDATE tbl_masyarakat SET nama = ?, password = ? WHERE id_masyarakat = ?');
  mysqli_stmt_bind_param($stmt, 'ssi', $nama, $hash, $id);
}
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
if ($ok) { $_SESSION['nama'] = $nama; }
header('Location:ubah-akun.php?pesan=' . ($ok ? 'sukses' : 'gagal'));
exit;
