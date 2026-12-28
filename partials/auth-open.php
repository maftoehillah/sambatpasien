<?php
$intro = isset($intro) ? $intro : ['Layanan pengaduan pasien', 'Laporkan kendala layanan puskesmas.', 'Ceritakan masalah yang Anda alami, lalu pantau jawaban petugas melalui akun Anda.',
  ['send' => 'Kirim laporan dengan rincian kejadian', 'eye' => 'Lihat status laporan kapan saja', 'message-check' => 'Baca jawaban dari petugas']];
?>
<main class="login-page py-4">
  <div class="container">
    <div class="row justify-content-center login-shell g-0 mx-auto">
      <div class="col-12 col-md-5">
        <section class="login-intro h-100">
          <div class="login-brand text-white"><i class="ti ti-heart-handshake me-2"></i>SambatPasien</div>
          <div class="mt-5 position-relative z-1">
            <div class="text-uppercase small fw-bold opacity-75 mb-2"><?php echo $intro[0]; ?></div>
            <h2><?php echo $intro[1]; ?></h2>
            <p class="mt-3 mb-0"><?php echo $intro[2]; ?></p>
          </div>
          <ul class="login-benefits">
            <?php foreach ($intro[3] as $icon => $text) { ?><li><i class="ti ti-<?php echo $icon; ?>"></i><span><?php echo $text; ?></span></li><?php } ?>
          </ul>
        </section>
      </div>
      <div class="col-12 col-md-7">
        <div class="card card-md shadow-sm login-form-panel border-0 h-100">
          <div class="card-body p-4 p-md-5 w-100">
