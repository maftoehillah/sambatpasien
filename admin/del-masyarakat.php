<?php
session_start();
require_once '../koneksi.php';
if (($_SESSION['level'] ?? '') !== 'Admin' || $_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
  header('Location:login.php?pesan=daftar');
  exit;
}
$id = (int)($_POST['id'] ?? 0);
if ($id < 1) {
  header('Location:daftar-masyarakat.php?pesan=gagal');
  exit;
}
$bukti = daftar_bukti('id_masyarakat', $id);
$stmt = mysqli_prepare($koneksi, 'DELETE FROM tbl_masyarakat WHERE id_masyarakat = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
$ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
mysqli_stmt_close($stmt);
if ($ok) { array_map('hapus_bukti', $bukti); }
header('Location:daftar-masyarakat.php?pesan=' . ($ok ? 'hapus' : 'gagal'));
exit;
