<?php
session_start();
require_once '../koneksi.php';
if (($_SESSION['level'] ?? '') !== 'Admin' || $_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['ubah']) || !csrf_valid($_POST['csrf_token'] ?? null)) {
  header('Location:login.php?pesan=daftar');
  exit;
}
$nama = trim($_POST['nama'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');
$email = trim($_POST['email'] ?? '');
$id = (int)($_POST['IdPetugas'] ?? 0);
if ($nama === '' || $telepon === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  header('Location:ubah-petugas.php?id=' . $id . '&pesan=lengkapi');
  exit;
}
$stmt = mysqli_prepare($koneksi, 'UPDATE tbl_petugas SET nama = ?, email = ?, telepon = ? WHERE id_petugas = ?');
mysqli_stmt_bind_param($stmt, 'sssi', $nama, $email, $telepon, $id);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
header('Location:daftar-petugas.php?pesan=' . ($ok ? 'sukses' : 'gagal'));
exit;
