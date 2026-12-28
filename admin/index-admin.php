<?php
session_start();
if (($_SESSION['level'] ?? '') !== 'Admin') {
  header("location:login.php");
  exit;
}
$page = 'Dashboard';
$page_title = 'Dashboard Admin';
$base_path = '../';
include '../koneksi.php';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/sidebar.php';
include __DIR__ . '/partials/navbar.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div><div class="page-kicker">Ringkasan layanan</div><h1 class="page-heading mb-1">Dashboard Admin</h1><div class="text-secondary">Pantau laporan masuk dan kelola pengguna dari satu tempat.</div></div>
  <span class="badge bg-teal-lt text-teal"><i class="ti ti-shield-check me-1"></i>Administrator</span>
</div>
<div class="alert welcome-panel mb-4" role="alert"><div class="d-flex align-items-center gap-3"><i class="ti ti-shield-check fs-1"></i><div><div class="fw-bold fs-3">Selamat datang, <?php echo e($_SESSION['nama'] ?? 'Administrator'); ?>.</div><div class="text-secondary">Berikut pekerjaan layanan yang perlu dipantau hari ini.</div></div></div></div>
<div class="row g-3 mb-4 dashboard-tools">
  <div class="col-lg-8"><div class="card action-card"><div class="card-body d-flex align-items-center gap-3"><div class="avatar avatar-lg bg-teal-lt"><i class="ti ti-inbox fs-2"></i></div><div class="flex-fill"><div class="section-title">Mulai dari antrean</div><div class="text-secondary">Tanggapi laporan yang belum mendapat jawaban, lalu pantau perkembangannya.</div></div><a class="btn btn-primary d-none d-sm-inline-flex flex-shrink-0" href="pesan-pengaduan.php">Buka antrean <i class="ti ti-arrow-right ms-2"></i></a></div></div></div>
  <div class="col-lg-4"><div class="card"><div class="card-body"><div class="section-title mb-3">Buka data</div><div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-primary" href="daftar-pengaduan.php"><i class="ti ti-file-description me-1"></i>Pengaduan</a><a class="btn btn-sm btn-outline-primary" href="daftar-masyarakat.php"><i class="ti ti-users me-1"></i>Masyarakat</a><a class="btn btn-sm btn-outline-primary" href="daftar-petugas.php"><i class="ti ti-user-shield me-1"></i>Petugas</a></div></div></div></div>
</div>
<div class="row row-deck row-cards">
  <?php
  $pd = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_pengaduan WHERE balasan_pengaduan = 'Belum'
  AND NOT EXISTS (SELECT 1 FROM tbl_tanggapan t WHERE t.id_pengaduan = tbl_pengaduan.id_pengaduan)");
  $r = mysqli_fetch_array($pd);
  ?>
  <div class="col-sm-6 col-xl-3"><div class="card dashboard-card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><div class="text-secondary">Menunggu tanggapan</div><div class="h1 mb-0"><?php echo $r['jumlah']; ?></div></div><i class="ti ti-message-off icon-stat text-danger"></i></div><a class="small" href="pesan-pengaduan.php">Buka antrean <i class="ti ti-arrow-right"></i></a></div></div></div>
  <?php
  $tp = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_pengaduan");
  $row = mysqli_fetch_array($tp);
  ?>
  <div class="col-sm-6 col-xl-3"><div class="card dashboard-card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><div class="text-secondary">Seluruh pengaduan</div><div class="h1 mb-0"><?php echo $row['jumlah']; ?></div></div><i class="ti ti-file-description icon-stat"></i></div><a class="small" href="daftar-pengaduan.php">Buka daftar <i class="ti ti-arrow-right"></i></a></div></div></div>
  <?php
  $tp = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_petugas WHERE level='Petugas'");
  $row = mysqli_fetch_array($tp);
  ?>
  <div class="col-sm-6 col-xl-3"><div class="card dashboard-card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><div class="text-secondary">Total Petugas</div><div class="h1 mb-0"><?php echo $row['jumlah']; ?></div></div><i class="ti ti-users icon-stat"></i></div><a class="small" href="daftar-petugas.php">Kelola petugas <i class="ti ti-arrow-right"></i></a></div></div></div>
  <?php
  $tp = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_masyarakat");
  $row = mysqli_fetch_array($tp);
  ?>
  <div class="col-sm-6 col-xl-3"><div class="card dashboard-card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><div class="text-secondary">Total Masyarakat</div><div class="h1 mb-0"><?php echo $row['jumlah']; ?></div></div><i class="ti ti-user icon-stat"></i></div><a class="small" href="daftar-masyarakat.php">Lihat masyarakat <i class="ti ti-arrow-right"></i></a></div></div></div>
</div>
<div class="card mt-4"><div class="card-header"><h3 class="card-title">Alur penanganan laporan</h3></div><div class="card-body"><div class="row g-3"><div class="col-md-4"><div class="d-flex gap-3"><span class="status-dot waiting mt-2"></span><div><div class="fw-bold">Menunggu tanggapan</div><div class="small text-secondary">Petugas perlu membuka dan menjawab laporan.</div></div></div></div><div class="col-md-4"><div class="d-flex gap-3"><span class="status-dot progress mt-2"></span><div><div class="fw-bold">Sedang ditangani</div><div class="small text-secondary">Pastikan tindak lanjut tercatat dengan jelas.</div></div></div></div><div class="col-md-4"><div class="d-flex gap-3"><span class="status-dot done mt-2"></span><div><div class="fw-bold">Selesai</div><div class="small text-secondary">Periksa kembali jawaban sebelum laporan ditutup.</div></div></div></div></div></div></div>
<?php include __DIR__ . '/partials/footer.php'; ?>
