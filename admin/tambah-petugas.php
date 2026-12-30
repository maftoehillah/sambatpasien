<?php
session_start();
if (($_SESSION['level'] ?? '') !== 'Admin') { header('location:login.php?pesan=daftar'); exit; }
$page = 'petugas';
$page_title = 'Tambah Petugas';
$base_path = '../';
include '../koneksi.php';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/sidebar.php';
include __DIR__ . '/partials/navbar.php';
$pesan = ['lengkapi' => 'Lengkapi semua data. Kata sandi minimal 6 karakter dan harus sama.', 'email' => 'Email sudah dipakai akun lain.', 'gagal' => 'Petugas gagal ditambahkan.'];
?>
<div class="mb-4"><div class="page-pretitle">Panel pengelola</div><h1 class="page-heading mb-1">Tambah petugas</h1><div class="text-secondary">Buat akun baru untuk petugas layanan.</div></div>
<div class="card">
  <div class="card-header"><h3 class="card-title">Informasi petugas</h3></div>
  <div class="card-body">
    <?php if (isset($pesan[$_GET['err'] ?? ''])) { ?><div class="alert alert-danger" role="alert"><?php echo $pesan[$_GET['err']]; ?></div><?php } ?>
    <form action="add-petugas.php" method="post">
      <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
      <?php foreach ([['nama', 'Nama lengkap', 'text', 90], ['email', 'Email', 'email', 50], ['telepon', 'Telepon', 'tel', 16], ['password', 'Kata sandi', 'password', 72], ['password2', 'Ulangi kata sandi', 'password', 72]] as [$id, $label, $type, $max]) { ?>
        <div class="mb-3"><label class="form-label" for="<?php echo $id; ?>"><?php echo $label; ?></label><input class="form-control" type="<?php echo $type; ?>" id="<?php echo $id; ?>" name="<?php echo $id; ?>" maxlength="<?php echo $max; ?>" <?php echo $type === 'password' ? 'minlength="6" autocomplete="new-password"' : ''; ?> required></div>
      <?php } ?>
      <div class="d-flex flex-wrap gap-2"><a class="btn btn-outline-secondary" href="daftar-petugas.php">Batal</a><button type="submit" class="btn btn-primary">Tambah petugas</button></div>
    </form>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
