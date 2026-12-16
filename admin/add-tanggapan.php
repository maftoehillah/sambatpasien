<?php
session_start();
require_once '../koneksi.php';

$isitanggapan = trim($_POST['isitanggapan'] ?? '');
$IdPetugas    = (int)($_SESSION['idp'] ?? 0);
$IdPengaduan  = (int)($_POST['IdPengaduan'] ?? 0);
$status       = $_POST['status'] ?? '';

if(in_array($_SESSION['level'] ?? '', ['Admin', 'Petugas'], true) && isset($_POST['balas']) && $IdPetugas > 0 && in_array($status, ['Proses', 'Selesai'], true) && csrf_valid($_POST['csrf_token'] ?? null)) {

  if (!empty($isitanggapan) && !empty($IdPetugas) && !empty($IdPengaduan) && !empty($status))
  {
      $exists = mysqli_prepare($koneksi, "SELECT id_pengaduan FROM tbl_pengaduan WHERE id_pengaduan = ? LIMIT 1");
      mysqli_stmt_bind_param($exists, 'i', $IdPengaduan);
      mysqli_stmt_execute($exists);
      mysqli_stmt_store_result($exists);
      $hasComplaint = mysqli_stmt_num_rows($exists) > 0;
      mysqli_stmt_close($exists);
      if (!$hasComplaint) {
        header('Location:pesan-pengaduan.php?pesan=gagal');
        exit;
      }
      $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_tanggapan (tgl_balas_tanggapan,status_tanggapan,isi_tanggapan,id_petugas,id_pengaduan) VALUES (CURDATE(), ?, ?, ?, ?)");
      mysqli_stmt_bind_param($stmt, 'ssii', $status, $isitanggapan, $IdPetugas, $IdPengaduan);
      $hasil = mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);
      if ($hasil) {
        $update = mysqli_prepare($koneksi, "UPDATE tbl_pengaduan SET balasan_pengaduan = ? WHERE id_pengaduan = ?");
        mysqli_stmt_bind_param($update, 'si', $status, $IdPengaduan);
        mysqli_stmt_execute($update);
        mysqli_stmt_close($update);
        $notify = tabel_tersedia('tbl_notifikasi') ? mysqli_prepare($koneksi, "INSERT INTO tbl_notifikasi (id_masyarakat, id_pengaduan, judul, pesan) SELECT id_masyarakat, id_pengaduan, ?, ? FROM tbl_pengaduan WHERE id_pengaduan = ?") : false;
        if ($notify) {
          $judulNotifikasi = 'Pengaduan mendapat tanggapan';
          $pesanNotifikasi = 'Status laporan Anda diperbarui menjadi ' . ($status === 'Selesai' ? 'selesai' : 'sedang ditangani') . '. Buka detail untuk membaca tanggapan petugas.';
          mysqli_stmt_bind_param($notify, 'ssi', $judulNotifikasi, $pesanNotifikasi, $IdPengaduan);
          mysqli_stmt_execute($notify);
          mysqli_stmt_close($notify);
        }
      }
      if($hasil) {
         header('Location:pesan-pengaduan.php?pesan=sukses');
         exit;
      } 
      else {
         header('Location:pesan-pengaduan.php?pesan=gagal');
         exit;
      } 
  }
  else {
   header('Location:pesan-pengaduan.php?pesan=sama');
   exit;
  }
} 
else {
   header('Location:pesan-pengaduan.php?pesan=lengkapi');
   exit;
}