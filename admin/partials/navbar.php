<header class="navbar navbar-expand-md bg-white border-bottom d-print-none">
  <div class="container-fluid">
    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#admin-menu" aria-label="Buka menu">
      <i class="ti ti-menu-2"></i>
    </button>
    <div class="navbar-brand d-lg-none text-primary fw-bold"><i class="ti ti-heart-handshake me-2"></i>SambatPasien</div>
    <div class="ms-auto dropdown">
      <button class="btn btn-ghost-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
        <span class="avatar avatar-sm bg-teal-lt"><?php echo e(strtoupper(substr($_SESSION['nama'] ?? 'P', 0, 1))); ?></span> <span class="d-none d-sm-inline ms-1"><?php echo e($_SESSION['nama'] ?? 'Pengguna'); ?></span>
      </button>
      <div class="dropdown-menu dropdown-menu-end">
        <a class="dropdown-item" href="ubah-akun.php"><i class="ti ti-user-edit me-2"></i>Ubah Akun</a>
        <a class="dropdown-item text-danger" href="logout.php"><i class="ti ti-logout me-2"></i>Keluar</a>
      </div>
    </div>
  </div>
</header>
<main class="container-fluid p-3 p-md-4">

<?php
$daftarPesan = ['sukses'=>'Data berhasil disimpan.','hapus'=>'Data berhasil dihapus.','gagal'=>'Permintaan gagal diproses.','lengkapi'=>'Lengkapi data terlebih dahulu.','sama'=>'Periksa kembali data yang diisi.'];
$kodePesan = $_GET['pesan'] ?? '';
if (is_string($kodePesan) && isset($daftarPesan[$kodePesan])) { ?>
<div class="alert alert-<?php echo in_array($kodePesan, ['sukses','hapus'], true) ? 'success' : 'danger'; ?>" role="alert"><i class="ti ti-<?php echo in_array($kodePesan, ['sukses','hapus'], true) ? 'circle-check' : 'alert-circle'; ?> me-2"></i><?php echo $daftarPesan[$kodePesan]; ?></div>
<?php } ?>
