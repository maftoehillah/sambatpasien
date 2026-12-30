<header class="navbar navbar-expand-md d-print-none bg-white border-bottom">
  <div class="container-xl">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#public-nav" aria-controls="public-nav" aria-expanded="false" aria-label="Buka navigasi">
      <i class="ti ti-menu-2"></i>
    </button>
    <a class="navbar-brand" href="<?php echo $base_path; ?>index.php" aria-label="SambatPasien, dashboard">
      <i class="ti ti-heart-handshake me-2"></i>SambatPasien
    </a>
    <div class="navbar-nav ms-auto ms-md-2 order-md-last ui-bell">
        <?php $unreadNotifications = 0; if (!empty($_SESSION['id_masyarakat']) && tabel_tersedia('tbl_notifikasi')) { $noticeStmt = mysqli_prepare($koneksi, 'SELECT COUNT(*) FROM tbl_notifikasi n JOIN tbl_pengaduan p ON p.id_pengaduan=n.id_pengaduan WHERE p.id_masyarakat = ? AND n.sudah_dibaca = 0'); if ($noticeStmt) { mysqli_stmt_bind_param($noticeStmt, 'i', $_SESSION['id_masyarakat']); mysqli_stmt_execute($noticeStmt); mysqli_stmt_bind_result($noticeStmt, $unreadNotifications); mysqli_stmt_fetch($noticeStmt); mysqli_stmt_close($noticeStmt); } } ?>
        <?php if (!empty($_SESSION['id_masyarakat']) && tabel_tersedia('tbl_notifikasi')): ?><div class="nav-item dropdown"><a class="nav-link" href="#" data-bs-toggle="dropdown" aria-label="Notifikasi"><i class="ti ti-bell fs-2"></i><?php if ($unreadNotifications > 0): ?><span class="badge bg-danger text-white ms-1"><?php echo $unreadNotifications; ?></span><?php endif; ?></a><div class="dropdown-menu dropdown-menu-end"><h6 class="dropdown-header">Notifikasi belum dibaca</h6><?php $list = mysqli_query($koneksi, 'SELECT p.id_pengaduan, p.subjek_pengaduan, n.judul FROM tbl_notifikasi n JOIN tbl_pengaduan p ON p.id_pengaduan=n.id_pengaduan WHERE p.id_masyarakat = ' . (int)$_SESSION['id_masyarakat'] . ' AND n.sudah_dibaca = 0 ORDER BY n.id_notifikasi DESC LIMIT 5'); foreach ($list as $n) { ?><a class="dropdown-item d-block" href="<?php echo $base_path; ?>detail-pengaduan.php?id=<?php echo (int)$n['id_pengaduan']; ?>"><strong class="d-block"><?php echo e($n['judul']); ?></strong><span class="small text-secondary"><?php echo e($n['subjek_pengaduan']); ?></span></a><?php } if (!$unreadNotifications) { ?><span class="dropdown-item-text text-secondary">Tidak ada notifikasi baru.</span><?php } ?><div class="dropdown-divider"></div><a class="dropdown-item" href="<?php echo $base_path; ?>daftar-pengaduan.php?notifikasi=1">Tandai semua dibaca</a></div></div><?php endif; ?>
    </div>
    <div class="collapse navbar-collapse" id="public-nav">
      <div class="navbar-nav ms-auto align-items-md-center public-menu">
        <a class="nav-link <?php echo $page == 'Dashboard' ? 'active' : ''; ?>" href="<?php echo $base_path; ?>index.php"><i class="ti ti-layout-dashboard me-1"></i>Dashboard</a>
        <a class="nav-link <?php echo $page == 'Buat' ? 'active' : ''; ?>" href="<?php echo $base_path; ?>create-pengaduan.php"><i class="ti ti-message-plus me-1"></i>Buat Laporan</a>
        <a class="nav-link <?php echo $page == 'List' ? 'active' : ''; ?>" href="<?php echo $base_path; ?>daftar-pengaduan.php"><i class="ti ti-list me-1"></i>Pengaduan Saya</a>
        <div class="nav-item dropdown"><a class="nav-link d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown"><span class="avatar avatar-sm bg-teal-lt"><?php echo e(strtoupper(substr($_SESSION['nama'] ?? 'P', 0, 1))); ?></span><?php echo e($_SESSION['nama'] ?? 'Pasien'); ?></a><div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item" href="<?php echo $base_path; ?>ubah-akun.php"><i class="ti ti-user me-2"></i>Akun</a><a class="dropdown-item text-danger" href="<?php echo $base_path; ?>logout.php"><i class="ti ti-logout me-2"></i>Keluar</a></div></div>
      </div>
    </div>
  </div>
</header>
<main class="container-xl py-4">
