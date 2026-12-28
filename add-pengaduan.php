<?php
session_start();
require_once 'koneksi.php';

$subjek = trim($_POST['subjek'] ?? '');
$isi = trim($_POST['isi'] ?? '');
$IdMasyarakat = (int)($_SESSION['id_masyarakat'] ?? 0);
$balasan = "Belum";


if(isset($_POST['send']) && $IdMasyarakat > 0 && csrf_valid($_POST['csrf_token'] ?? null)) {
 
  // cek ekstensi yang dibolehkan
  if ($subjek === '' || $isi === '') {
      header('Location:create-pengaduan.php?pesan=lengkapi');
      exit;
  }
  $bukti = upload_bukti($_FILES['gambar'] ?? null, __DIR__ . DIRECTORY_SEPARATOR . 'buktifoto');
  if ($bukti === false) {
      header('Location:create-pengaduan.php?pesan=ekstensi');
      exit;
  }
  $kategori = id_kategori(trim($_POST['kategori'] ?? ''));
  $poli = trim($_POST['poli_unit'] ?? '');
  $tanggalKejadian = $_POST['tanggal_kejadian'] ?? null;
  $tanggalKejadian = preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalKejadian ?? '') ? $tanggalKejadian : null;
  $anonim = !empty($_POST['anonim']) ? 1 : 0;
  $prioritas = $_POST['prioritas'] ?? 'Sedang';
  if (!in_array($prioritas, ['Rendah', 'Sedang', 'Tinggi'], true)) {
      $prioritas = 'Sedang';
  }
  $nomorTiket = buat_nomor_tiket();
  if ($bukti === null){
        // jalankan query insert
      $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_pengaduan (subjek_pengaduan,id_kategori,poli_unit,isi_pengaduan,tgl_pengaduan,tanggal_kejadian,bukti_pengaduan,anonim,nomor_tiket,prioritas,balasan_pengaduan,id_masyarakat) VALUES (?, ?, ?, ?, CURDATE(), ?, NULL, ?, ?, ?, ?, ?)");
      mysqli_stmt_bind_param($stmt, 'sisssisssi', $subjek, $kategori, $poli, $isi, $tanggalKejadian, $anonim, $nomorTiket, $prioritas, $balasan, $IdMasyarakat);
      $hasil = mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);
      if($hasil) {
      $_SESSION['last_pengaduan_id'] = mysqli_insert_id($koneksi);
      header('Location:confirm-pengaduan.php?msg=berhasil');
      exit;
      } 
      else {
      header('Location:create-pengaduan.php?pesan=gagal');
      exit;
      } 
  }
  else{
      $naam = $bukti;
      // jalankan query insert
      $stmt = mysqli_prepare($koneksi, "INSERT INTO tbl_pengaduan (subjek_pengaduan,id_kategori,poli_unit,isi_pengaduan,tgl_pengaduan,tanggal_kejadian,bukti_pengaduan,anonim,nomor_tiket,prioritas,balasan_pengaduan,id_masyarakat) VALUES (?, ?, ?, ?, CURDATE(), ?, ?, ?, ?, ?, ?, ?)");
      mysqli_stmt_bind_param($stmt, 'sissssisssi', $subjek, $kategori, $poli, $isi, $tanggalKejadian, $naam, $anonim, $nomorTiket, $prioritas, $balasan, $IdMasyarakat);
      $hasil = mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);

      if($hasil) {
         $_SESSION['last_pengaduan_id'] = mysqli_insert_id($koneksi);
         header('Location:confirm-pengaduan.php?msg=berhasil');
         exit;
      } 
      else {
         hapus_bukti($bukti);
         header('Location:create-pengaduan.php?pesan=gagal');
         exit;
      }
   }
} 
else {
   header('Location:create-pengaduan.php?pesan=lengkapi');
   exit;
}