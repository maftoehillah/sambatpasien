<?php 
// mengaktifkan session pada php
session_start();

// menghubungkan php dengan koneksi database
include 'koneksi.php';

// menangkap data yang dikirim dari form
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
 
if (!batas_login($email)) {
  header('location:login.php?pesan=batas');
  exit;
}

// menyeleksi data admin dengan username dan password yang sesuai
$stmt = mysqli_prepare($koneksi, 'SELECT * FROM tbl_masyarakat WHERE email = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);
 
// menghitung jumlah data yang ditemukan
$see = mysqli_fetch_assoc($data);
$valid = $see && (password_verify($password, $see['password']) || hash_equals($see['password'], md5($password)));
if($valid){
  if (hash_equals($see['password'], md5($password))) {
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $upgrade = mysqli_prepare($koneksi, 'UPDATE tbl_masyarakat SET password = ? WHERE id_masyarakat = ?');
    mysqli_stmt_bind_param($upgrade, 'si', $newHash, $see['id_masyarakat']);
    mysqli_stmt_execute($upgrade);
    mysqli_stmt_close($upgrade);
  }
  batas_login($email, true);
  session_regenerate_id(true);
	$_SESSION['email'] = $see['email'];
	$_SESSION['nama'] = $see['nama'];
	$_SESSION['id_masyarakat'] = $see['id_masyarakat'];
	header("location:index.php");
  exit;
}else{
 	header("location:login.php?pesan=gagal");
  exit;
}
?>
