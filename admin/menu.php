<?php if ($_SESSION['level'] == 'Admin') { ?>
  <a class="nav-link <?php echo $page == 'Dashboard' ? 'active' : ''; ?>" href="index-admin.php"><i class="ti ti-layout-dashboard me-2"></i><span class="nav-link-title">Dashboard</span></a>
<?php } else { ?>
  <a class="nav-link <?php echo $page == 'Dashboard' ? 'active' : ''; ?>" href="index-petugas.php"><i class="ti ti-layout-dashboard me-2"></i><span class="nav-link-title">Dashboard</span></a>
<?php } ?>
<div class="sidebar-section-label">Kelola layanan</div>
<?php $pendingQueue = 0; $queueResult = mysqli_query($koneksi, "SELECT COUNT(*) AS jumlah FROM tbl_pengaduan p WHERE p.balasan_pengaduan = 'Belum' AND NOT EXISTS (SELECT 1 FROM tbl_tanggapan t WHERE t.id_pengaduan = p.id_pengaduan)"); if ($queueResult) { $pendingQueue = (int)mysqli_fetch_assoc($queueResult)['jumlah']; } ?>
<a class="nav-link <?php echo $page == 'pesan' ? 'active' : ''; ?>" href="pesan-pengaduan.php"><i class="ti ti-message-2 me-2"></i><span class="nav-link-title">Perlu Ditanggapi</span><?php if ($pendingQueue > 0) { ?><span class="badge bg-danger ms-auto"><?php echo $pendingQueue; ?></span><?php } ?></a>
<a class="nav-link <?php echo $page == 'pengaduan' ? 'active' : ''; ?>" href="daftar-pengaduan.php"><i class="ti ti-file-description me-2"></i><span class="nav-link-title">Semua Pengaduan</span></a>
<div class="sidebar-section-label">Pengguna</div>
<a class="nav-link <?php echo $page == 'masyarakat' ? 'active' : ''; ?>" href="daftar-masyarakat.php"><i class="ti ti-users me-2"></i><span class="nav-link-title">Masyarakat</span></a>
<?php if ($_SESSION['level'] == 'Admin') { ?>
  <a class="nav-link <?php echo $page == 'petugas' ? 'active' : ''; ?>" href="daftar-petugas.php"><i class="ti ti-user-shield me-2"></i><span class="nav-link-title">Petugas</span></a>
<?php } ?>
<?php if ($_SESSION['level'] == 'Petugas') { ?>
  <a class="nav-link <?php echo $page == 'Ubah' ? 'active' : ''; ?>" href="ubah-akun.php"><i class="ti ti-user-edit me-2"></i><span class="nav-link-title">Ubah Akun</span></a>
<?php } ?>
