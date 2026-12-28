<?php
session_start();
if (($_SESSION['level'] ?? '') !== 'Petugas') {
  header("location:login.php");
  exit;
}
$page = 'Dashboard';
$page_title = 'Dashboard Petugas';
$base_path = '../';
include '../koneksi.php';
include __DIR__ . '/partials/head.php';
include __DIR__ . '/partials/sidebar.php';
include __DIR__ . '/partials/navbar.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div><div class="page-kicker">Ruang kerja</div><h1 class="page-heading mb-1">Dashboard Petugas</h1><div class="text-secondary">Lihat antrean laporan dan catat tindak lanjutnya.</div></div>
  <span class="badge bg-teal-lt text-teal"><i class="ti ti-user-check me-1"></i>Petugas</span>
</div>
<div class="card action-card mb-4"><div class="card-body d-flex align-items-center gap-3"><div class="avatar avatar-lg bg-teal-lt"><i class="ti ti-inbox fs-2"></i></div><div class="flex-fill"><div class="section-title">Antrean yang perlu dikerjakan</div><div class="text-secondary">Mulai dari laporan yang belum ditanggapi dan tulis jawaban yang mudah dipahami.</div></div><a class="btn btn-primary d-none d-sm-inline-flex flex-shrink-0" href="pesan-pengaduan.php">Buka antrean <i class="ti ti-arrow-right ms-2"></i></a></div></div>
<div class="alert alert-primary" role="alert"><i class="ti ti-info-circle me-2"></i>Selamat datang, <strong><?php echo e($_SESSION['nama']); ?></strong>. Periksa antrean laporan yang perlu ditanggapi.</div>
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
  <div class="col-sm-6 col-xl-3"><div class="card dashboard-card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><div class="text-secondary">Total Pengaduan</div><div class="h1 mb-0"><?php echo $row['jumlah']; ?></div></div><i class="ti ti-file-description icon-stat"></i></div><a class="small" href="daftar-pengaduan.php">Lihat semua <i class="ti ti-arrow-right"></i></a></div></div></div>
  <?php
  $tp = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_pengaduan WHERE balasan_pengaduan='Proses'");
  $row = mysqli_fetch_array($tp);
  ?>
  <div class="col-sm-6 col-xl-3"><div class="card dashboard-card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><div class="text-secondary">Sedang ditangani</div><div class="h1 mb-0"><?php echo $row['jumlah']; ?></div></div><i class="ti ti-loader-2 icon-stat text-warning"></i></div><a class="small" href="daftar-pengaduan.php">Lihat laporan <i class="ti ti-arrow-right"></i></a></div></div></div>
  <?php
  $tp = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_pengaduan WHERE balasan_pengaduan='Selesai'");
  $row = mysqli_fetch_array($tp);
  ?>
  <div class="col-sm-6 col-xl-3"><div class="card dashboard-card h-100"><div class="card-body"><div class="d-flex justify-content-between"><div><div class="text-secondary">Laporan selesai</div><div class="h1 mb-0"><?php echo $row['jumlah']; ?></div></div><i class="ti ti-circle-check icon-stat text-success"></i></div><a class="small" href="daftar-pengaduan.php">Lihat laporan <i class="ti ti-arrow-right"></i></a></div></div></div>
</div>
<div class="row g-4 mt-1">
  <div class="col-lg-7">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div><h3 class="card-title mb-1">Laporan terbaru</h3><div class="text-secondary small">Laporan yang baru masuk ke sistem.</div></div>
        <a class="btn btn-sm btn-outline-secondary" href="daftar-pengaduan.php">Lihat semua</a>
      </div>
      <div class="card-body dashboard-list">
        <?php
        $latest = mysqli_query($koneksi, "SELECT p.id_pengaduan, p.nomor_tiket, p.subjek_pengaduan, k.nama_kategori AS kategori, p.prioritas, p.tgl_pengaduan, p.balasan_pengaduan FROM tbl_pengaduan p LEFT JOIN tbl_kategori k ON k.id_kategori=p.id_kategori ORDER BY p.id_pengaduan DESC LIMIT 5");
        if ($latest && mysqli_num_rows($latest) > 0) {
          while ($item = mysqli_fetch_assoc($latest)) {
            $itemStatus = $item['balasan_pengaduan'] === 'Belum' ? 'danger' : ($item['balasan_pengaduan'] === 'Proses' ? 'warning' : 'success');
            $itemLabel = $item['balasan_pengaduan'] === 'Belum' ? 'Menunggu' : ($item['balasan_pengaduan'] === 'Proses' ? 'Sedang ditangani' : 'Selesai');
            echo "<div class='list-group-item px-0'><div class='d-flex justify-content-between align-items-start gap-3'><div class='min-w-0'><div class='ticket'>".e($item['nomor_tiket'] ?: '-')."</div><a class='fw-bold d-block text-truncate' href='detail-pengaduan.php?id=".(int)$item['id_pengaduan']."'>".e($item['subjek_pengaduan'])."</a><div class='small text-secondary'>".e($item['kategori'] ?: 'Lainnya')." &middot; ".tgl_indo($item['tgl_pengaduan'])."</div></div><span class='badge bg-".$itemStatus."-lt text-".$itemStatus."'>".$itemLabel."</span></div></div>";
          }
        } else {
          echo "<div class='empty py-4'><p class='empty-title'>Belum ada laporan</p><p class='empty-subtitle text-secondary'>Laporan baru akan muncul di sini.</p></div>";
        }
        ?>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <div><h3 class="card-title mb-1">Prioritas tinggi</h3><div class="text-secondary small">Perlu perhatian lebih dahulu.</div></div>
        <i class="ti ti-alert-triangle text-danger fs-2"></i>
      </div>
      <div class="card-body dashboard-list">
        <?php
        $urgent = mysqli_query($koneksi, "SELECT id_pengaduan, nomor_tiket, subjek_pengaduan, tgl_pengaduan, balasan_pengaduan FROM tbl_pengaduan WHERE prioritas = 'Tinggi' AND balasan_pengaduan <> 'Selesai' ORDER BY id_pengaduan DESC LIMIT 5");
        if ($urgent && mysqli_num_rows($urgent) > 0) {
          while ($item = mysqli_fetch_assoc($urgent)) {
            echo "<div class='list-group-item px-0 priority-marker high'><div class='ticket'>".e($item['nomor_tiket'] ?: '-')."</div><a class='fw-bold d-block text-truncate' href='detail-pengaduan.php?id=".(int)$item['id_pengaduan']."'>".e($item['subjek_pengaduan'])."</a><div class='small text-secondary'>".tgl_indo($item['tgl_pengaduan'])."</div></div>";
          }
        } else {
          echo "<div class='empty py-4'><div class='empty-icon text-success'><i class='ti ti-circle-check'></i></div><p class='empty-title'>Tidak ada prioritas tinggi</p><p class='empty-subtitle text-secondary'>Antrean prioritas tinggi sudah tertangani.</p></div>";
        }
        ?>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/partials/footer.php'; ?>
