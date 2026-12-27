<?php
session_start();
require_once '../koneksi.php';
if (($_SESSION['level'] ?? '') !== 'Admin' || $_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
  header('Location:login.php?pesan=daftar');
  exit;
}
$id = (int)($_POST['id'] ?? 0);
if ($id < 1) {
  header('Location:daftar-petugas.php?pesan=gagal');
  exit;
}
if ($id === (int)($_SESSION['idp'] ?? 0)) {
  header('Location:daftar-petugas.php?pesan=gagal');
  exit;
}
$stmt = mysqli_prepare($koneksi, 'DELETE FROM tbl_petugas WHERE id_petugas = ? AND level = \'Petugas\'');
mysqli_stmt_bind_param($stmt, 'i', $id);
$ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
mysqli_stmt_close($stmt);
header('Location:daftar-petugas.php?pesan=' . ($ok ? 'hapus' : 'gagal'));
exit;
