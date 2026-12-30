<?php
session_start(); if(($_SESSION['level'] ?? '') === '') { header("location:login.php?pesan=daftar"); exit; } $page='pengaduan'; $page_title='Detail Pengaduan'; $base_path='../'; include '../koneksi.php'; $id=(int)($_GET['id'] ?? 0); $stmt=mysqli_prepare($koneksi,'SELECT p.*, k.nama_kategori AS kategori, m.nama, m.email FROM tbl_pengaduan p JOIN tbl_masyarakat m ON m.id_masyarakat=p.id_masyarakat LEFT JOIN tbl_kategori k ON k.id_kategori=p.id_kategori WHERE p.id_pengaduan = ? LIMIT 1'); mysqli_stmt_bind_param($stmt,'i',$id); mysqli_stmt_execute($stmt); $data=mysqli_stmt_get_result($stmt); $row=mysqli_fetch_array($data); mysqli_stmt_close($stmt); if(!$row) { header('Location:daftar-pengaduan.php?pesan=gagal'); exit; } include __DIR__.'/partials/head.php'; include __DIR__.'/partials/sidebar.php'; include __DIR__.'/partials/navbar.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4"><div><div class="page-pretitle">Panel pengelola</div><h1 class="page-heading mb-1"><?php echo e($row['subjek_pengaduan']); ?></h1><div class="text-secondary">Periksa laporan, bukti, dan riwayat tanggapan.</div></div><a href="daftar-pengaduan.php" class="btn btn-outline-secondary">Kembali ke daftar</a></div>
<div class="row g-4">
  <div class="col-lg-7">
    <div class="card detail-card h-100"><div class="card-status-top bg-<?php echo ['Tinggi'=>'danger','Sedang'=>'warning'][$row['prioritas']] ?? 'secondary'; ?>"></div><div class="card-header"><h3 class="card-title">Rincian pengaduan</h3></div><div class="card-body"><div class="datagrid"><div class="datagrid-item"><div class="datagrid-title">Nomor tiket</div><div class="datagrid-content"><strong><?php echo e($row['nomor_tiket'] ?: '-'); ?></strong></div></div><div class="datagrid-item"><div class="datagrid-title">Kategori / prioritas</div><div class="datagrid-content"><?php echo e($row['kategori'] ?: 'Lainnya'); ?> <span class="badge bg-<?php echo ['Tinggi'=>'danger','Sedang'=>'warning','Rendah'=>'secondary'][$row['prioritas']]; ?>-lt text-<?php echo ['Tinggi'=>'danger','Sedang'=>'warning','Rendah'=>'secondary'][$row['prioritas']]; ?>"><?php echo e($row['prioritas'] ?? 'Sedang'); ?></span></div></div><div class="datagrid-item"><div class="datagrid-title">Pengirim</div><div class="datagrid-content"><?php echo !empty($row['anonim']) ? '<span class="badge bg-secondary-lt text-secondary">Anonim</span>' : e($row['nama']).' ('.e($row['email']).')'; ?></div></div><div class="datagrid-item"><div class="datagrid-title">Tanggal</div><div class="datagrid-content"><?php echo tgl_indo($row['tgl_pengaduan']); ?></div></div><div class="datagrid-item"><div class="datagrid-title">Poli/Unit</div><div class="datagrid-content"><?php echo e($row['poli_unit'] ?: '-'); ?></div></div><div class="datagrid-item"><div class="datagrid-title">Tanggal kejadian</div><div class="datagrid-content"><?php echo tgl_indo($row['tanggal_kejadian']); ?></div></div><div class="datagrid-item" style="grid-column:1/-1"><div class="datagrid-title">Isi laporan</div><div class="datagrid-content"><?php echo nl2br(e($row['isi_pengaduan'])); ?></div></div><div class="datagrid-item" style="grid-column:1/-1"><div class="datagrid-title">Bukti pendukung</div><div class="datagrid-content"><?php if($row['bukti_pengaduan']){ $proof=e($row['bukti_pengaduan']); ?><a href="../bukti.php?f=<?php echo $proof; ?>" target="_blank" rel="noopener"><img class="evidence-thumb" src="../bukti.php?f=<?php echo $proof; ?>" alt="Bukti pengaduan"></a><div class="small text-secondary mt-1"><?php echo $proof; ?></div><?php } else echo 'Tidak ada'; ?></div></div></div><div class="btn-list mt-4"><a class="btn btn-primary" href="balas-pengaduan.php?id=<?php echo $id; ?>"><i class="ti ti-message me-2"></i>Beri tanggapan</a><a class="btn btn-outline-secondary" href="cetak-pengaduan.php?id=<?php echo $id; ?>"><i class="ti ti-printer me-2"></i>Cetak</a><?php if(($_SESSION['level'] ?? '') === 'Admin') { ?><a class="btn btn-danger" href="hapus-pengaduan.php?id=<?php echo $id; ?>"><i class="ti ti-trash me-2"></i>Hapus</a><?php } ?></div></div></div>
  </div>
  <div class="col-lg-5">
    <div class="card h-100"><div class="card-header"><h3 class="card-title">Perjalanan laporan</h3></div><div class="card-body">
      <?php
      $status = $row['balasan_pengaduan'];
      $hasResponse = false;
      $stmtResponse=mysqli_prepare($koneksi,'SELECT t.*, COALESCE(p.nama, \'Petugas tidak tersedia\') AS nama FROM tbl_tanggapan t LEFT JOIN tbl_petugas p ON p.id_petugas=t.id_petugas WHERE t.id_pengaduan = ? ORDER BY t.id_tanggapan ASC');
      mysqli_stmt_bind_param($stmtResponse,'i',$id);
      mysqli_stmt_execute($stmtResponse);
      $d=mysqli_stmt_get_result($stmtResponse);
      ?>
      <div class="timeline">
        <div class="timeline-item"><div class="timeline-title">Laporan dikirim</div><div class="small text-secondary"><?php echo tgl_indo($row['tgl_pengaduan']); ?></div></div>
        <?php while($r=mysqli_fetch_array($d)){ $hasResponse = true; $responseStatus = $r['status_tanggapan'] === 'Selesai' ? 'Laporan selesai' : 'Sedang ditangani'; ?>
          <div class="timeline-item"><div class="timeline-title"><?php echo e($responseStatus); ?></div><div class="small text-secondary"><?php echo tgl_indo($r['tgl_balas_tanggapan']); ?> &middot; <?php echo e($r['nama']); ?></div><p class="mb-0 mt-2"><?php echo nl2br(e($r['isi_tanggapan'])); ?></p></div>
        <?php } if (!$hasResponse) { ?><div class="timeline-item pending"><div class="timeline-title text-secondary">Menunggu tanggapan petugas</div><div class="small text-secondary">Belum ada tindak lanjut yang dicatat.</div></div><?php } ?>
      </div>
      <?php mysqli_stmt_close($stmtResponse); ?>
    </div></div>
  </div>
</div>
<?php include __DIR__.'/partials/footer.php'; ?>
