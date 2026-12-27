<?php
session_start();
require_once 'koneksi.php';
if (!empty($_SESSION['email'])) {
  header('Location:index.php');
  exit;
}
$base_path = '';
$page_title = 'Daftar Pasien';
include 'partials/login-head.php';
?>
<main class="login-page py-4">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12 col-sm-9 col-md-6 col-lg-5">
        <div class="card card-md shadow-sm">
          <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
              <div class="login-brand"><i class="ti ti-heart-handshake me-2"></i>SambatPasien</div>
              <h1 class="h2 mt-3 mb-1">Daftar Pasien</h1>
              <p class="text-secondary mb-0">Daftarkan diri untuk membuat laporan dan melihat jawabannya.</p>
            </div>
            <?php if (isset($_GET['pesan'])) { ?>
              <div class="alert alert-danger" role="alert"><?php echo $_GET['pesan'] === 'email' ? 'Email sudah terdaftar.' : ($_GET['pesan'] === 'nik' ? 'NIK sudah terdaftar.' : 'Pastikan semua data diisi dengan benar.'); ?></div>
            <?php } ?>
            <form action="add-masyarakat.php" method="post">
              <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
              <div class="mb-3"><label class="form-label" for="nik">NIK</label><input class="form-control" type="text" id="nik" name="nik" maxlength="50" inputmode="numeric" required></div>
              <div class="mb-3"><label class="form-label" for="nama">Nama lengkap</label><input class="form-control" type="text" id="nama" name="nama" maxlength="90" autocomplete="name" required></div>
              <div class="mb-3"><label class="form-label" for="email">Email</label><input class="form-control" type="email" id="email" name="email" maxlength="50" autocomplete="email" required></div>
              <div class="mb-3"><label class="form-label" for="password">Kata sandi</label><div class="input-group input-group-flat"><input class="form-control" type="password" id="password" name="password" minlength="6" autocomplete="new-password" required><button class="btn" type="button" data-password-toggle="password" aria-label="Tampilkan kata sandi"><i class="ti ti-eye"></i></button></div><div class="form-hint">Gunakan minimal 6 karakter dan jangan memakai kata sandi yang mudah ditebak.</div></div>
              <div class="mb-3"><label class="form-label" for="password2">Ulangi kata sandi</label><div class="input-group input-group-flat"><input class="form-control" type="password" id="password2" name="password2" minlength="6" autocomplete="new-password" required><button class="btn" type="button" data-password-toggle="password2" aria-label="Tampilkan kata sandi"><i class="ti ti-eye"></i></button></div></div>
              <button class="btn btn-primary w-100" type="submit" name="daftar" id="register-submit"><i class="ti ti-user-plus me-2"></i>Daftar akun</button>
            </form>
            <div class="text-center text-secondary mt-4">Sudah memiliki akun? <a href="login.php">Login pasien</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.5.1/dist/js/tabler.min.js"></script>
<script>document.querySelectorAll('[data-password-toggle]').forEach(function(button){button.addEventListener('click',function(){var input=document.getElementById(button.getAttribute('data-password-toggle'));var icon=button.querySelector('i');input.type=input.type==='password'?'text':'password';icon.className=input.type==='password'?'ti ti-eye':'ti ti-eye-off';button.setAttribute('aria-label',input.type==='password'?'Tampilkan kata sandi':'Sembunyikan kata sandi');});});document.querySelector('form').addEventListener('submit',function(){var button=document.getElementById('register-submit');button.disabled=true;button.innerHTML='<i class="ti ti-loader-2 me-2"></i>Mendaftarkan...';});</script>
</body>
</html>
