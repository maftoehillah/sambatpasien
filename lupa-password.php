<?php
session_start();
require_once 'koneksi.php';
$page_title = 'Lupa Password';
include 'partials/login-head.php';
?>
<div class="container-tight py-5">
  <div class="card card-md">
    <div class="card-body">
      <div class="text-center mb-4"><div class="login-brand"><i class="ti ti-heart-handshake me-2"></i>SambatPasien</div><h1 class="h2 mt-3 mb-1">Atur ulang kata sandi</h1><p class="text-secondary mb-0">Masukkan email akun Anda untuk menerima tautan reset.</p></div>
      <?php if (isset($_GET['pesan'])): ?><div class="alert alert-<?php echo $_GET['pesan'] === 'terkirim' ? 'success' : 'danger'; ?>" role="alert"><i class="ti ti-info-circle me-2"></i><?php echo $_GET['pesan'] === 'terkirim' ? 'Jika email terdaftar, tautan reset password telah dikirim.' : 'Permintaan gagal atau tautan tidak berlaku. Ajukan reset kembali.'; ?></div><?php endif; ?>
      <form action="kirim-reset-password.php" method="post">
        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
        <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" type="email" name="email" id="email" required autocomplete="email"></div>
        <button class="btn btn-primary w-100" type="submit"><i class="ti ti-mail-forward me-2"></i>Kirim tautan reset</button>
      </form>
    </div>
  </div>
  <div class="text-center text-secondary mt-3"><a href="login.php">Kembali ke login</a></div>
</div>
<?php include 'partials/footer.php'; ?>
