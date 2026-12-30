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
  <div><div class="page-pretitle">Panel pengelola</div><h1 class="page-heading mb-1">Dashboard Admin</h1><div class="text-secondary">Pantau laporan masuk dan kelola pengguna dari satu tempat.</div></div>
  <span class="badge bg-teal-lt text-teal"><i class="ti ti-shield-check me-1"></i>Administrator</span>
</div>
<div class="row g-3 mb-4 dashboard-tools">
  <div class="col-12"><div class="card action-card"><div class="card-body d-flex flex-wrap align-items-center gap-3"><div class="avatar avatar-lg bg-teal-lt"><i class="ti ti-inbox fs-2"></i></div><div class="flex-fill"><div class="section-title">Mulai dari antrean</div><div class="text-secondary">Tanggapi laporan yang belum mendapat jawaban, lalu pantau perkembangannya.</div></div><a class="btn btn-primary flex-shrink-0" href="pesan-pengaduan.php">Buka antrean <i class="ti ti-arrow-right ms-2"></i></a></div></div></div>
</div>
<div class="row row-deck row-cards">
  <?php
  $pd = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_pengaduan WHERE balasan_pengaduan = 'Belum'
  AND NOT EXISTS (SELECT 1 FROM tbl_tanggapan t WHERE t.id_pengaduan = tbl_pengaduan.id_pengaduan)");
  $r = mysqli_fetch_array($pd);
  ?>
  <div class="col-sm-6 col-xl-3"><div class="card dashboard-card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><div class="text-secondary">Menunggu</div><div class="h1 mb-0"><?php echo $r['jumlah']; ?></div></div><i class="ti ti-message-off icon-stat text-danger"></i></div><a class="small" href="pesan-pengaduan.php">Buka antrean <i class="ti ti-arrow-right"></i></a></div></div></div>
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
<div class="card mt-4"><div class="card-header"><h3 class="card-title">Paling lama menunggu</h3></div><div class="list-group list-group-flush">
<?php $lama=mysqli_query($koneksi,"SELECT id_pengaduan,subjek_pengaduan,tgl_pengaduan FROM tbl_pengaduan WHERE balasan_pengaduan='Belum' ORDER BY id_pengaduan ASC LIMIT 5");
if(!mysqli_num_rows($lama)) echo '<div class="list-group-item text-secondary">Semua laporan sudah ditanggapi.</div>';
foreach($lama as $l){ $t=strtotime($l['tgl_pengaduan']); $hari=$t?max(0,(int)floor((time()-$t)/86400)):null; ?>
<a class="list-group-item list-group-item-action d-flex justify-content-between gap-3" href="detail-pengaduan.php?id=<?php echo (int)$l['id_pengaduan']; ?>"><span class="d-flex align-items-center gap-2 min-w-0"><span class="avatar avatar-sm bg-teal-lt"><?php echo e(strtoupper(substr($l['subjek_pengaduan'],0,1))); ?></span><span class="text-truncate"><?php echo e($l['subjek_pengaduan']); ?></span></span><span class="badge align-self-center text-nowrap bg-<?php echo $hari>=7?'danger':($hari>=3?'warning':'secondary'); ?>-lt"><?php echo $hari===null?'':($hari?$hari.' hari':'Hari ini'); ?></span></a>
<?php } ?></div></div>
<div class="card mt-4"><div class="card-header"><h3 class="card-title">Pengaduan per kategori</h3></div><div class="card-body">
<?php $kat=mysqli_fetch_all(mysqli_query($koneksi,'SELECT k.nama_kategori AS nama, COUNT(p.id_pengaduan) AS jumlah FROM tbl_kategori k LEFT JOIN tbl_pengaduan p ON p.id_kategori=k.id_kategori GROUP BY k.id_kategori, k.nama_kategori ORDER BY jumlah DESC'),MYSQLI_ASSOC); $total=max(1,array_sum(array_column($kat,'jumlah')));
foreach($kat as $k){ ?><div class="mb-3"><div class="d-flex justify-content-between mb-1"><span><?php echo e($k['nama']); ?></span><strong><?php echo (int)$k['jumlah']; ?></strong></div><div class="progress progress-sm"><div class="progress-bar" style="width:<?php echo round($k['jumlah']/$total*100); ?>%"></div></div></div><?php } ?>
</div></div>
<div class="card mt-4"><div class="card-header"><h3 class="card-title">Tren pengaduan 6 bulan terakhir</h3></div><div class="card-body"><div id="grafik-tren"></div></div></div>
<?php $bulan=[]; for($i=5;$i>=0;$i--) $bulan[date('Y-m', strtotime(date('Y-m-01')." -$i month"))]=0;
foreach(mysqli_query($koneksi,"SELECT DATE_FORMAT(tgl_pengaduan,'%Y-%m') AS b, COUNT(*) AS j FROM tbl_pengaduan GROUP BY b") as $r) if(isset($bulan[$r['b']])) $bulan[$r['b']]=(int)$r['j']; ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1/dist/apexcharts.min.js"></script>
<script>new ApexCharts(document.getElementById('grafik-tren'), { chart: { type: 'bar', height: 260, toolbar: { show: false }, fontFamily: 'inherit' }, series: [{ name: 'Pengaduan', data: <?php echo json_encode(array_values($bulan)); ?> }], xaxis: { categories: <?php echo json_encode(array_keys($bulan)); ?> }, colors: ['#0f766e'], dataLabels: { enabled: false }, yaxis: { labels: { formatter: (v) => Math.round(v) } } }).render();</script>
<?php include __DIR__ . '/partials/footer.php'; ?>
