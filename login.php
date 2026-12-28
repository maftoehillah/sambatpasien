<?php
session_start();
if (!empty($_SESSION['email'])) {
  header("location:index.php");
  exit;
}
$base_path = '';
$page_title = 'Login Masyarakat';
include 'partials/login-head.php';
?>
<?php include __DIR__ . '/partials/auth-open.php'; ?>
            <div class="text-center mb-4">
              <div class="login-brand"><i class="ti ti-heart-handshake me-2"></i>SambatPasien</div>
              <h1 class="h2 mt-3 mb-1">Login Masyarakat</h1>
              <p class="text-secondary mb-0">Masuk untuk membuat dan memantau laporan Anda.</p>
            </div>
            <?php if (isset($_GET['pesan']) && ($_GET['pesan'] == 'gagal' || $_GET['pesan'] == 'no')) { ?>
              <div class="alert alert-danger" role="alert">
                <i class="ti ti-alert-circle me-2"></i>
                <?php echo $_GET['pesan'] == 'gagal' ? 'Email atau kata sandi salah.' : 'Anda harus login dulu.'; ?>
              </div>
            <?php } ?>
            <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'batas') { ?><div class="alert alert-danger" role="alert">Terlalu banyak percobaan login. Coba lagi dalam 15 menit.</div><?php } ?>
            <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'reset') { ?><div class="alert alert-success" role="alert">Kata sandi berhasil diubah. Silakan login.</div><?php } ?>
            <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'terdaftar') { ?><div class="alert alert-success" role="alert">Pendaftaran berhasil. Silakan login.</div><?php } ?>
            <form action="cek-login.php" method="post">
            <div class="text-end mb-3"><a href="lupa-password.php">Lupa password?</a></div>
              <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" autocomplete="username" required>
              </div>
              <div class="mb-3">
                <label class="form-label" for="password">Kata Sandi</label>
                <div class="input-group input-group-flat">
                  <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                  <button class="btn" type="button" data-password-toggle="password" aria-label="Tampilkan kata sandi"><i class="ti ti-eye"></i></button>
                </div>
              </div>
              <button type="submit" class="btn btn-primary w-100"><i class="ti ti-login me-2"></i>Login</button>
            </form>
            <div class="text-center text-secondary mt-4">
              Belum memiliki akun? <a href="register.php">Daftar sebagai pasien</a>
            </div>
          
        
        <p class="text-center text-secondary small mt-3">Layanan Pengaduan Pasien Puskesmas</p>
<?php include __DIR__ . '/partials/auth-close.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.5.1/dist/js/tabler.min.js"></script>
<script>
  document.querySelectorAll('[data-password-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      var input = document.getElementById(button.getAttribute('data-password-toggle'));
      var icon = button.querySelector('i');
      input.type = input.type === 'password' ? 'text' : 'password';
      icon.className = input.type === 'password' ? 'ti ti-eye' : 'ti ti-eye-off';
    });
  });
</script>
</body>
</html>
