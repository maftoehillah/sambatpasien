<?php 
date_default_timezone_set('Asia/Jakarta');
// Kegagalan query dikembalikan sebagai false (sama di PHP 7.4 dan 8.x)
mysqli_report(MYSQLI_REPORT_OFF);
$koneksi = mysqli_connect("localhost","root","","pengaduan_db");
 
// Check connection
if (mysqli_connect_errno()){
	exit("Koneksi database gagal : " . mysqli_connect_error());
}
 

function tgl_indo($tanggal){
	if (!$tanggal || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
		return '-';
	}
	$bulan = array (
		1 =>   'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	$pecahkan = explode('-', $tanggal);
	return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
}

function csrf_token(){
	if (session_status() !== PHP_SESSION_ACTIVE) {
		session_start();
	}
	if (empty($_SESSION['csrf_token'])) {
		$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
	}
	return $_SESSION['csrf_token'];
}

function csrf_valid($token){
	return is_string($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function e($value){
	return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function tabel_tersedia($nama){
	global $koneksi;
	$nama = mysqli_real_escape_string($koneksi, $nama);
	$result = mysqli_query($koneksi, "SELECT 1 FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = '$nama' LIMIT 1");
	return $result && mysqli_num_rows($result) === 1;
}

function upload_bukti($file, $targetDir){
	if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
		return null;
	}
	if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'] ?? '')) {
		return false;
	}
	$maxBytes = 5 * 1024 * 1024;
	if (($file['size'] ?? 0) <= 0 || $file['size'] > $maxBytes) {
		return false;
	}
	$finfo = new finfo(FILEINFO_MIME_TYPE);
	$mime = $finfo->file($file['tmp_name']);
	$allowed = [
		'image/jpeg' => 'jpg',
		'image/png' => 'png',
		'image/bmp' => 'bmp',
	];
	if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
		return false;
	}
	$filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
	if (!is_dir($targetDir) && !mkdir($targetDir, 0750, true)) {
		return false;
	}
	return move_uploaded_file($file['tmp_name'], rtrim($targetDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename) ? $filename : false;
}

function id_kategori($nama){
	global $koneksi;
	$stmt = mysqli_prepare($koneksi, 'SELECT id_kategori FROM tbl_kategori WHERE nama_kategori = ?');
	mysqli_stmt_bind_param($stmt, 's', $nama);
	mysqli_stmt_execute($stmt);
	$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
	mysqli_stmt_close($stmt);
	return $row ? (int)$row['id_kategori'] : null;
}

// Nama file foto bukti, dicari sebelum barisnya dihapus
function daftar_bukti($kolom, $id){
	global $koneksi;
	$kolom = $kolom === 'id_masyarakat' ? 'id_masyarakat' : 'id_pengaduan';
	$hasil = mysqli_query($koneksi, "SELECT bukti_pengaduan FROM tbl_pengaduan WHERE $kolom = " . (int)$id);
	return $hasil ? array_column(mysqli_fetch_all($hasil, MYSQLI_ASSOC), 'bukti_pengaduan') : [];
}

// Hapus file hanya jika sudah tidak dipakai laporan mana pun
function hapus_bukti($nama){
	global $koneksi;
	if (!$nama) {
		return;
	}
	$stmt = mysqli_prepare($koneksi, 'SELECT 1 FROM tbl_pengaduan WHERE bukti_pengaduan = ? LIMIT 1');
	mysqli_stmt_bind_param($stmt, 's', $nama);
	$cek = mysqli_stmt_execute($stmt);
	$dipakai = !$cek || mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
	mysqli_stmt_close($stmt);
	$file = __DIR__ . '/buktifoto/' . basename($nama);
	if (!$dipakai && is_file($file)) {
		@unlink($file);
	}
}

// Maksimal 5 percobaan login per email dan alamat IP dalam 15 menit
function batas_login($email, $reset = false){
	$file = sys_get_temp_dir() . '/sp_login_' . hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . strtolower($email));
	if ($reset) {
		@unlink($file);
		return true;
	}
	$fp = @fopen($file, 'c+');
	if (!$fp) {
		return true;
	}
	flock($fp, LOCK_EX);
	[$jumlah, $mulai] = json_decode(stream_get_contents($fp), true) ?: [0, time()];
	if (time() - $mulai >= 900) {
		[$jumlah, $mulai] = [0, time()];
	}
	$jumlah++;
	ftruncate($fp, 0);
	rewind($fp);
	fwrite($fp, json_encode([$jumlah, $mulai]));
	fclose($fp);
	return $jumlah <= 5;
}

function buat_nomor_tiket(){
	return 'SP-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
}
?>