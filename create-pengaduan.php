<?php
session_start();
if (empty($_SESSION['email'])) header("location:login.php?pesan=no");
include 'koneksi.php'; $page='Buat'; $page_title='Buat Laporan'; $base_path='';
include 'partials/head.php'; include 'partials/navbar.php';
?>
<div class="mb-4"><div class="page-kicker">Layanan pengaduan</div><h1 class="page-heading mb-1">Buat Laporan</h1><div class="text-secondary">Isi laporan dengan jelas agar petugas dapat menindaklanjutinya.</div></div>
<?php if (isset($_GET['pesan'])) { $pesan=$_GET['pesan']; $pesan_teks=$pesan=='sukses'?'Data berhasil dikirim.':($pesan=='ekstensi'?'Format foto tidak didukung. Gunakan JPG, JPEG, PNG, atau BMP.':($pesan=='lengkapi'?'Subjek, laporan, dan data wajib harus diisi.':'Pastikan data sudah diisi dengan benar.')); ?><div class="alert alert-<?php echo $pesan=='sukses'?'success':'danger'; ?>" role="alert"><i class="ti ti-alert-circle me-2"></i><?php echo $pesan_teks; ?></div><?php } ?>
<div class="row g-4"><div class="col-lg-8"><div class="card"><div class="card-body">
<form action="add-pengaduan.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
  <input type="hidden" name="IdMasyarakat" value="<?php echo $_SESSION['id_masyarakat']; ?>">
  <div class="mb-3"><label class="form-label">Tanggal dikirim</label><div class="form-control-plaintext"><?php echo tgl_indo(date('Y-m-d')); ?></div></div>
  <div class="mb-3"><label class="form-label" for="subjek">Judul laporan <span class="text-danger">*</span></label><input type="text" class="form-control" placeholder="Contoh: Pelayanan pendaftaran" name="subjek" id="subjek" required></div>
  <div class="row">
    <div class="col-md-6 mb-3"><label class="form-label" for="kategori">Kategori</label><select class="form-select" name="kategori" id="kategori"><option value="">Pilih kategori</option><option>Pelayanan</option><option>Antrean</option><option>Obat</option><option>Kebersihan</option><option>Fasilitas</option><option>Petugas</option></select></div>
    <div class="col-md-3 mb-3"><label class="form-label" for="poli_unit">Poli/Unit</label><input class="form-control" name="poli_unit" id="poli_unit" placeholder="Contoh: Poli Umum"></div>
    <div class="col-md-3 mb-3"><label class="form-label" for="prioritas">Prioritas</label><select class="form-select" name="prioritas" id="prioritas"><option value="Sedang" selected>Sedang</option><option value="Tinggi">Tinggi</option><option value="Rendah">Rendah</option></select><div class="form-hint">Pilih tinggi jika berdampak pada keselamatan atau layanan kritis.</div></div>
  </div>
  <div class="mb-3"><label class="form-label" for="tanggal_kejadian">Tanggal Kejadian</label><input type="date" class="form-control" name="tanggal_kejadian" id="tanggal_kejadian" max="<?php echo date('Y-m-d'); ?>"></div>
  <div class="mb-3"><label class="form-label" for="isi">Isi laporan <span class="text-danger">*</span></label><textarea name="isi" id="isi" class="form-control" rows="6" placeholder="Jelaskan apa yang terjadi, kapan, dan di mana..." required></textarea></div>
  <div class="mb-3"><label class="form-label" for="customFile">Bukti Pendukung <span class="text-secondary">(opsional)</span></label><input type="file" class="form-control" name="gambar" id="customFile" accept=".jpg,.jpeg,.png,.bmp,image/jpeg,image/png,image/bmp"><div class="form-hint">Unggah JPG, PNG, atau BMP dengan ukuran maksimal 5 MB.</div><div id="image-preview" class="mt-2"></div></div>
  <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="anonim" value="1" id="anonim"><label class="form-check-label" for="anonim">Kirim sebagai anonim</label><div class="form-hint">Identitas tetap tersimpan untuk petugas, tetapi tidak ditampilkan kepada publik.</div></div>
  <div class="d-flex flex-wrap gap-2"><button type="submit" name="send" class="btn btn-primary" id="submit-pengaduan"><i class="ti ti-send me-2"></i>Kirim Laporan</button><a href="daftar-pengaduan.php" class="btn btn-outline-secondary">Batal</a></div>
</form></div></div></div><div class="col-lg-4"><div class="card bg-teal-lt border-0"><div class="card-body"><div class="section-title mb-3"><i class="ti ti-info-circle me-1"></i>Petunjuk pengisian</div><ul class="small text-secondary ps-3 mb-0"><li class="mb-2">Gunakan subjek yang singkat dan jelas.</li><li class="mb-2">Jelaskan waktu, lokasi, dan kronologi kejadian.</li><li class="mb-2">Lampirkan bukti jika tersedia.</li><li>Jangan menuliskan kata sandi atau data rahasia.</li></ul></div></div><div class="card mt-3"><div class="card-body"><div class="section-title mb-2">Setelah dikirim</div><div class="small text-secondary">Laporan akan ditinjau petugas. Tanggapan dapat dilihat melalui menu Pengaduan Saya.</div></div></div></div></div>
<script>document.getElementById('customFile').addEventListener('change',function(e){var p=document.getElementById('image-preview');p.innerHTML='';if(e.target.files[0]){var i=document.createElement('img');i.src=URL.createObjectURL(e.target.files[0]);i.alt='Pratinjau bukti';i.className='img-thumbnail';i.style.maxWidth='240px';p.appendChild(i);}});document.querySelector('form').addEventListener('submit',function(){var b=document.getElementById('submit-pengaduan');b.disabled=true;b.innerHTML='<i class="ti ti-loader-2 me-2"></i>Mengirim...';});</script>
<?php include 'partials/footer.php'; ?>
