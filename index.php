<?php
session_start();
if (empty($_SESSION['email'])) {
  header("location:login.php");
  exit;
}
if (!empty($_SESSION['level'])) {
  header($_SESSION['level'] === 'Admin' ? 'Location:admin/index-admin.php' : 'Location:admin/index-petugas.php');
  exit;
}
$page = 'Dashboard';
$page_title = 'Dashboard';
$base_path = '';
include 'koneksi.php';
$idm = (int)$_SESSION['id_masyarakat'];
include 'partials/head.php';
include 'partials/navbar.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    
    <div class="page-pretitle">Layanan pengaduan</div><h1 class="page-heading mb-1">Halo, ada keluhan apa hari ini?</h1>
    <div class="text-secondary">Pantau laporan yang sudah dikirim dan jawaban petugas.</div>
  </div>
  <a href="create-pengaduan.php" class="btn btn-primary btn-lg"><i class="ti ti-message-plus me-2"></i>Buat Laporan</a>
</div>
<div class="row g-4">
  <div class="col-lg-8">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center"><div><h3 class="card-title mb-1">Laporan terbaru</h3><div class="text-secondary small">Pantau perkembangan laporan terakhir Anda.</div></div><a class="btn btn-sm btn-outline-secondary" href="daftar-pengaduan.php">Lihat semua</a></div>
      <div class="card-body public-dashboard-list">
        <?php
        $recent = mysqli_query($koneksi, "SELECT id_pengaduan, nomor_tiket, subjek_pengaduan, tgl_pengaduan, balasan_pengaduan FROM tbl_pengaduan WHERE id_masyarakat = '".(int)$idm."' ORDER BY id_pengaduan DESC LIMIT 4");
        if ($recent && mysqli_num_rows($recent) > 0) {
          while ($item = mysqli_fetch_assoc($recent)) {
            $itemStatus = $item['balasan_pengaduan'] === 'Belum' ? 'danger' : ($item['balasan_pengaduan'] === 'Proses' ? 'warning' : 'success');
            $itemLabel = $item['balasan_pengaduan'] === 'Belum' ? 'Menunggu' : ($item['balasan_pengaduan'] === 'Proses' ? 'Sedang ditangani' : 'Selesai');
            echo "<a class='public-report-item' href='detail-pengaduan.php?id=".(int)$item['id_pengaduan']."'><div><code>".e($item['nomor_tiket'] ?: '-')."</code><strong>".e($item['subjek_pengaduan'])."</strong><span class='small text-secondary'>".tgl_indo($item['tgl_pengaduan'])."</span></div><span class='badge bg-$itemStatus-lt text-$itemStatus'>$itemLabel</span></a>";
          }
        } else {
          echo "<div class='empty-state'><div class='empty-icon'><i class='ti ti-file-off'></i></div><p class='empty-title'>Belum ada laporan</p><p class='empty-subtitle text-secondary'>Buat laporan pertama Anda untuk mulai memantau tindak lanjut.</p><a class='btn btn-primary' href='create-pengaduan.php'>Buat laporan</a></div>";
        }
        ?>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-header"><h3 class="card-title mb-1">Panduan status</h3><div class="text-secondary small">Arti setiap tahap laporan.</div></div>
      <div class="card-body">
        <div class="d-flex gap-3 mb-3"><span class="status-dot waiting mt-2"></span><div><strong>Menunggu</strong><div class="small text-secondary">Belum ada tanggapan petugas.</div></div></div>
        <div class="d-flex gap-3 mb-3"><span class="status-dot progress mt-2"></span><div><strong>Sedang ditangani</strong><div class="small text-secondary">Petugas sedang menindaklanjuti.</div></div></div>
        <div class="d-flex gap-3"><span class="status-dot done mt-2"></span><div><strong>Selesai</strong><div class="small text-secondary">Tanggapan akhir sudah diberikan.</div></div></div>
      </div>
    </div>
  </div>
</div>
<div class="row row-deck g-2 mt-3">
  <?php
  $idm = $_SESSION['id_masyarakat'];
  $pd = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_pengaduan WHERE id_pengaduan IN
  (SELECT id_pengaduan FROM tbl_tanggapan) AND id_masyarakat = '$idm'");
  $r = mysqli_fetch_array($pd);
  ?>
  <div class="col-4">
    <div class="card dashboard-card h-100"><div class="card-body">
      <div class="d-flex justify-content-between"><div><div class="text-secondary">Sudah Ditanggapi</div><div class="h1 mb-0"><?php echo $r['jumlah']; ?></div></div><i class="ti ti-message-check icon-stat d-none d-sm-block"></i></div>
    </div></div>
  </div>
  <?php
  $pd = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_pengaduan WHERE id_pengaduan NOT IN
  (SELECT id_pengaduan FROM tbl_tanggapan) AND id_masyarakat = '$idm'");
  $r = mysqli_fetch_array($pd);
  ?>
  <div class="col-4">
    <div class="card dashboard-card h-100"><div class="card-body">
      <div class="d-flex justify-content-between"><div><div class="text-secondary">Menunggu</div><div class="h1 mb-0"><?php echo $r['jumlah']; ?></div></div><i class="ti ti-message-off icon-stat d-none d-sm-block text-danger"></i></div>
    </div></div>
  </div>
  <?php
  $tp = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_pengaduan WHERE id_masyarakat='$idm'");
  $row = mysqli_fetch_array($tp);
  ?>
  <div class="col-4">
    <div class="card dashboard-card h-100"><div class="card-body">
      <div class="d-flex justify-content-between"><div><div class="text-secondary">Total Pengaduan</div><div class="h1 mb-0"><?php echo $row['jumlah']; ?></div></div><i class="ti ti-file-description icon-stat d-none d-sm-block"></i></div>
    </div></div>
  </div>
</div>
<?php include 'partials/footer.php'; ?>
