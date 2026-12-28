<?php
session_start();
require_once 'koneksi.php';

if (empty($_SESSION['email']) || empty($_SESSION['id_masyarakat']) || $_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['send']) || !csrf_valid($_POST['csrf_token'] ?? null)) {
  header('Location:daftar-pengaduan.php?pesan=lengkapi');
  exit;
}

$subjek = trim($_POST['subjek'] ?? '');
$isi = trim($_POST['isi'] ?? '');
$kategori = id_kategori(trim($_POST['kategori'] ?? ''));
$poli = trim($_POST['poli_unit'] ?? '');
$tanggalKejadian = $_POST['tanggal_kejadian'] ?? null;
$tanggalKejadian = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalKejadian ?? '') ? $tanggalKejadian : null;
$id = (int)($_POST['IdPengaduan'] ?? 0);
$idm = (int)$_SESSION['id_masyarakat'];

if ($subjek === '' || $isi === '') {
  header('Location:daftar-pengaduan.php?pesan=lengkapi');
  exit;
}

$check = mysqli_prepare($koneksi, 'SELECT bukti_pengaduan FROM tbl_pengaduan WHERE id_pengaduan = ? AND id_masyarakat = ? AND balasan_pengaduan = "Belum" LIMIT 1');
mysqli_stmt_bind_param($check, 'ii', $id, $idm);
mysqli_stmt_execute($check);
$result = mysqli_stmt_get_result($check);
$existing = mysqli_fetch_assoc($result);
mysqli_stmt_close($check);
if (!$existing) {
  header('Location:daftar-pengaduan.php?pesan=gagal');
  exit;
}

$filename = $existing['bukti_pengaduan'];
$uploaded = upload_bukti($_FILES['gambar'] ?? null, __DIR__ . DIRECTORY_SEPARATOR . 'buktifoto');
if ($uploaded === false) {
    header('Location:daftar-pengaduan.php?pesan=ekstensi');
    exit;
}
if ($uploaded !== null) {
  $filename = $uploaded;
}

$stmt = mysqli_prepare($koneksi, 'UPDATE tbl_pengaduan SET subjek_pengaduan = ?, id_kategori = ?, poli_unit = ?, tanggal_kejadian = ?, isi_pengaduan = ?, bukti_pengaduan = ? WHERE id_pengaduan = ? AND id_masyarakat = ? AND balasan_pengaduan = "Belum"');
mysqli_stmt_bind_param($stmt, 'sissssii', $subjek, $kategori, $poli, $tanggalKejadian, $isi, $filename, $id, $idm);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
if ($uploaded !== null) {
  hapus_bukti($ok ? $existing['bukti_pengaduan'] : $uploaded);
}
header('Location:daftar-pengaduan.php?pesan=' . ($ok ? 'sukses' : 'gagal'));
exit;
