<?php
session_start();
require_once 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
  header('Location:lupa-password.php?pesan=gagal'); exit;
}
$email = strtolower(trim($_POST['email'] ?? ''));
$stmt = mysqli_prepare($koneksi, 'SELECT id_masyarakat FROM tbl_masyarakat WHERE email = ? LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
if ($user) {
  $token = bin2hex(random_bytes(32));
  $hash = hash('sha256', $token);
  $expires = date('Y-m-d H:i:s', time() + 3600);
  $insert = mysqli_prepare($koneksi, 'INSERT INTO tbl_password_reset (email, token_hash, expires_at) VALUES (?, ?, ?)');
  mysqli_stmt_bind_param($insert, 'sss', $email, $hash, $expires);
  mysqli_stmt_execute($insert);
  mysqli_stmt_close($insert);
  $link = rtrim(getenv('APP_URL') ?: 'http://localhost/sambatpasien', '/') . '/reset-password.php?token=' . urlencode($token);
  @mail($email, 'Reset Password SambatPasien', "Gunakan tautan berikut dalam 1 jam:\n\n$link");
}
header('Location:lupa-password.php?pesan=terkirim'); exit;
