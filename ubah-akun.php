<?php
session_start(); if(empty($_SESSION['email'])) { header("location:login.php?pesan=no"); exit; }
$page='Ubah'; $page_title='Ubah Akun'; $base_path=''; include 'koneksi.php';
$idm=$_SESSION['id_masyarakat']; $data=mysqli_query($koneksi,"select * from tbl_masyarakat where id_masyarakat='$idm'"); $row=mysqli_fetch_array($data);
include 'partials/head.php'; include 'partials/navbar.php';
?>
<div class="mb-4"><div class="page-pretitle">Layanan pengaduan</div><h1 class="page-heading mb-1">Akun Saya</h1><div class="text-secondary">Perbarui nama atau kata sandi akun Anda.</div></div>
<?php if(isset($_GET['pesan'])){ ?><div class="alert alert-<?php echo $_GET['pesan']=='sukses'?'success':'danger'; ?>" role="alert"><?php echo $_GET['pesan']=='sukses'?'Data berhasil diubah.':'Pastikan data sudah benar. Ulangi password harus sama jika muncul pesan tersebut.'; ?></div><?php } ?>
<div class="card account-card"><div class="card-header"><h3 class="card-title">Informasi akun</h3></div><div class="card-body"><form action="update-akun.php" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
<input type="hidden" name="IdMasyarakat" value="<?php echo $_SESSION['id_masyarakat']; ?>">
<div class="mb-3"><label class="form-label">NIK</label><input type="text" class="form-control" value="<?php echo e($row['nik']); ?>" disabled></div>
<div class="mb-3"><label class="form-label" for="nama">Nama lengkap</label><input type="text" class="form-control" name="nama" id="nama" value="<?php echo e($row['nama']); ?>"></div>
<div class="mb-3"><label class="form-label">Email</label><input type="text" class="form-control" value="<?php echo e($row['email']); ?>" disabled></div>
<div class="mb-3"><label class="form-label" for="password1">Kata sandi baru</label><div class="input-group input-group-flat"><input type="password" class="form-control" name="password1" id="password1"><button class="btn" type="button" data-password-toggle="password1" aria-label="Tampilkan kata sandi"><i class="ti ti-eye"></i></button></div></div>
<div class="mb-3"><label class="form-label" for="password2">Ulangi kata sandi</label><div class="input-group input-group-flat"><input type="password" class="form-control" name="password2" id="password2"><button class="btn" type="button" data-password-toggle="password2" aria-label="Tampilkan kata sandi"><i class="ti ti-eye"></i></button></div><div class="form-hint">Kosongkan jika tidak ingin mengganti kata sandi.</div></div>
<div class="d-flex flex-wrap gap-2"><a href="index.php" class="btn btn-outline-secondary">Batal</a><button type="submit" name="send" class="btn btn-primary">Simpan perubahan</button></div>
</form></div></div>
<?php include 'partials/footer.php'; ?>
