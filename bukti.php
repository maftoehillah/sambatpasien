<?php
// Foto bukti hanya untuk pemilik laporan, petugas, dan admin
session_start();
require_once 'koneksi.php';
$nama = basename((string)($_GET['f'] ?? ''));
$staf = in_array($_SESSION['level'] ?? '', ['Admin', 'Petugas'], true);
$id = (int)($_SESSION['id_masyarakat'] ?? 0);
$boleh = false;
if ($nama !== '' && ($staf || $id > 0)) {
  $stmt = mysqli_prepare($koneksi, 'SELECT 1 FROM tbl_pengaduan WHERE bukti_pengaduan = ? AND (? = 1 OR id_masyarakat = ?) LIMIT 1');
  $semua = $staf ? 1 : 0;
  mysqli_stmt_bind_param($stmt, 'sii', $nama, $semua, $id);
  mysqli_stmt_execute($stmt);
  $boleh = mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
  mysqli_stmt_close($stmt);
}
$file = __DIR__ . '/buktifoto/' . $nama;
$jenis = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'bmp' => 'image/bmp'][strtolower(pathinfo($nama, PATHINFO_EXTENSION))] ?? null;
if (!$boleh || !$jenis || !is_file($file)) {
  http_response_code(404);
  exit;
}
header('Content-Type: ' . $jenis);
header('Content-Length: ' . filesize($file));
header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, no-store');
readfile($file);
