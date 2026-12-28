<?php 
// mengaktifkan session pada php
session_start();

// menghubungkan php dengan koneksi database
include '../koneksi.php';

// menangkap data yang dikirim dari form login
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';


if (!batas_login($email)) {
  header('location:login.php?pesan=batas');
  exit;
}

// menyeleksi data user dengan username dan password yang sesuai
$stmt = mysqli_prepare($koneksi, 'SELECT * FROM tbl_petugas WHERE email = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$login = mysqli_stmt_get_result($stmt);
// menghitung jumlah data yang ditemukan
$cek = mysqli_num_rows($login);

// cek apakah username dan password di temukan pada database
if($cek > 0){

	$data = mysqli_fetch_assoc($login);
  $valid = password_verify($password, $data['password']) || hash_equals($data['password'], md5($password));
  if (!$valid) {
    header("location:login.php?pesan=gagal");
    exit;
  }
  if (hash_equals($data['password'], md5($password))) {
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $upgrade = mysqli_prepare($koneksi, 'UPDATE tbl_petugas SET password = ? WHERE id_petugas = ?');
    mysqli_stmt_bind_param($upgrade, 'si', $newHash, $data['id_petugas']);
    mysqli_stmt_execute($upgrade);
    mysqli_stmt_close($upgrade);
  }
  batas_login($email, true);
  session_regenerate_id(true);

	// cek jika petugas login sebagai admin
	if($data['level']=="Admin"){
		// buat session login dan email
		$_SESSION['email'] = $email;
		$_SESSION['nama'] = $data['nama'];
		$_SESSION['idp'] = $data['id_petugas'];
		$_SESSION['level'] = "Admin";
		// alihkan ke halaman dashboard admin
		header("location:index-admin.php");
    exit;

	// cek jika user login sebagai petugas
	}else if($data['level']=="Petugas"){
		// buat session login dan username
		$_SESSION['email'] = $email;	
		$_SESSION['nama'] = $data['nama'];
		$_SESSION['idp'] = $data['id_petugas'];
		$_SESSION['level'] = "Petugas";
		// alihkan ke halaman dashboard petugas
		header("location:index-petugas.php");
    exit;

	}else{

		// alihkan ke halaman login kembali
		header("location:login.php?pesan=gagal");
    exit;
	}

}else{
	header("location:login.php?pesan=gagal");
  exit;
}



?>