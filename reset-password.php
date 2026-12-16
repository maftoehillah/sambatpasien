<?php
session_start();
require_once 'koneksi.php';
$token = trim($_GET['token'] ?? '');
$valid = false;
if (preg_match('/^[a-f0-9]{64}$/', $token)) {
  $hash = hash('sha256', $token);
  $stmt = mysqli_prepare($koneksi, 'SELECT id_reset FROM tbl_password_reset WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1');
  mysqli_stmt_bind_param($stmt, 's', $hash); mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt); $valid = mysqli_num_rows($result) === 1; mysqli_stmt_close($stmt);
}
include 'partials/login-head.php';
?>
<div class="container-tight py-5"><div class="card card-md"><div class="card-body">
  <div class="text-center mb-4"><div class="login-brand"><i class="ti ti-heart-handshake me-2"></i>SambatPasien</div><h1 class="h2 mt-3 mb-1">Buat kata sandi baru</h1><p class="text-secondary mb-0">Gunakan kata sandi baru untuk masuk kembali.</p></div>
  <?php if (!$valid): ?><div class="alert alert-danger">Tautan reset tidak valid atau sudah kedaluwarsa.</div><a class="btn btn-outline-secondary w-100" href="lupa-password.php">Minta tautan baru</a>
  <?php else: ?><form action="simpan-password-baru.php" method="post"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>"><input type="hidden" name="token" value="<?php echo e($token); ?>"><div class="mb-3"><label class="form-label" for="password">Kata sandi baru</label><input class="form-control" id="password" type="password" name="password" minlength="8" required autocomplete="new-password"></div><div class="mb-3"><label class="form-label" for="password_confirmation">Ulangi kata sandi</label><input class="form-control" id="password_confirmation" type="password" name="password_confirmation" minlength="8" required autocomplete="new-password"></div><button class="btn btn-primary w-100"><i class="ti ti-lock me-2"></i>Simpan kata sandi</button></form><?php endif; ?>
</div></div></div>
<?php include 'partials/footer.php'; ?>
