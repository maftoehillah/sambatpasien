<header class="navbar navbar-expand-md d-print-none bg-white border-bottom">
  <div class="container-xl">
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#public-nav" aria-controls="public-nav" aria-expanded="false" aria-label="Buka navigasi">
      <i class="ti ti-menu-2"></i>
    </button>
    <a class="navbar-brand" href="<?php echo $base_path; ?>index.php" aria-label="SambatPasien, dashboard">
      <i class="ti ti-heart-handshake me-2"></i>SambatPasien
    </a>
    <div class="collapse navbar-collapse" id="public-nav">
      <div class="navbar-nav ms-auto align-items-md-center public-menu">
        <?php $unreadNotifications = 0; if (!empty($_SESSION['id_masyarakat']) && tabel_tersedia('tbl_notifikasi')) { $noticeStmt = mysqli_prepare($koneksi, 'SELECT COUNT(*) FROM tbl_notifikasi n JOIN tbl_pengaduan p ON p.id_pengaduan=n.id_pengaduan WHERE p.id_masyarakat = ? AND n.sudah_dibaca = 0'); if ($noticeStmt) { mysqli_stmt_bind_param($noticeStmt, 'i', $_SESSION['id_masyarakat']); mysqli_stmt_execute($noticeStmt); mysqli_stmt_bind_result($noticeStmt, $unreadNotifications); mysqli_stmt_fetch($noticeStmt); mysqli_stmt_close($noticeStmt); } } ?>
        <?php if ($unreadNotifications > 0): ?><a class="nav-link" href="<?php echo $base_path; ?>daftar-pengaduan.php?notifikasi=1"><i class="ti ti-bell me-1"></i>Notifikasi <span class="badge bg-danger text-white"><?php echo $unreadNotifications; ?></span></a><?php endif; ?>
        <a class="nav-link <?php echo $page == 'Dashboard' ? 'active' : ''; ?>" href="<?php echo $base_path; ?>index.php"><i class="ti ti-layout-dashboard me-1"></i>Dashboard</a>
        <a class="nav-link <?php echo $page == 'Buat' ? 'active' : ''; ?>" href="<?php echo $base_path; ?>create-pengaduan.php"><i class="ti ti-message-plus me-1"></i>Buat Laporan</a>
        <a class="nav-link <?php echo $page == 'List' ? 'active' : ''; ?>" href="<?php echo $base_path; ?>daftar-pengaduan.php"><i class="ti ti-list me-1"></i>Pengaduan Saya</a>
        <a class="nav-link <?php echo $page == 'Ubah' ? 'active' : ''; ?>" href="<?php echo $base_path; ?>ubah-akun.php"><i class="ti ti-user me-1"></i>Akun</a>
        <span class="nav-link user-greeting d-none d-md-inline-flex"><i class="ti ti-user-circle me-1"></i><?php echo e($_SESSION['nama'] ?? 'Pasien'); ?></span>
        <a class="nav-link text-danger" href="<?php echo $base_path; ?>logout.php"><i class="ti ti-logout me-1"></i>Keluar</a>
      </div>
    </div>
  </div>
</header>
<main class="container-xl py-4">
