<?php
session_start();
require_once 'koneksi.php';

if (empty($_SESSION['email']) || empty($_SESSION['id_masyarakat']) || $_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
  header('Location:login.php?pesan=no');
  exit;
}

$id = (int)($_POST['id'] ?? 0);
$idm = (int)$_SESSION['id_masyarakat'];
$bukti = daftar_bukti('id_pengaduan', $id);
$stmt = mysqli_prepare($koneksi, 'DELETE FROM tbl_pengaduan WHERE id_pengaduan = ? AND id_masyarakat = ? AND balasan_pengaduan = "Belum"');
mysqli_stmt_bind_param($stmt, 'ii', $id, $idm);
$ok = mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1;
mysqli_stmt_close($stmt);
if ($ok) { array_map('hapus_bukti', $bukti); }
header('Location:daftar-pengaduan.php?pesan=' . ($ok ? 'hapus' : 'terkunci'));
exit;
