<?php
session_start();
require_once 'koneksi.php';
$token = trim($_POST['token'] ?? '');
$password = $_POST['password'] ?? '';
$confirmation = $_POST['password_confirmation'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null) || !preg_match('/^[a-f0-9]{64}$/', $token) || strlen($password) < 8 || $password !== $confirmation) {
  header('Location:lupa-password.php?pesan=gagal'); exit;
}
$hashToken = hash('sha256', $token);
$stmt = mysqli_prepare($koneksi, 'SELECT id_reset, email FROM tbl_password_reset WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1');
mysqli_stmt_bind_param($stmt, 's', $hashToken); mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt); $reset = mysqli_fetch_assoc($result); mysqli_stmt_close($stmt);
if (!$reset) { header('Location:lupa-password.php?pesan=gagal'); exit; }
$newHash = password_hash($password, PASSWORD_DEFAULT);
$update = mysqli_prepare($koneksi, 'UPDATE tbl_masyarakat SET password = ? WHERE email = ?');
mysqli_stmt_bind_param($update, 'ss', $newHash, $reset['email']); mysqli_stmt_execute($update); mysqli_stmt_close($update);
$used = mysqli_prepare($koneksi, 'UPDATE tbl_password_reset SET used_at = NOW() WHERE id_reset = ?');
mysqli_stmt_bind_param($used, 'i', $reset['id_reset']); mysqli_stmt_execute($used); mysqli_stmt_close($used);
header('Location:login.php?pesan=reset'); exit;
