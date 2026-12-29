<?php
ini_set('display_errors', '0'); // peringatan Dompdf lama tidak boleh ikut masuk ke berkas PDF
session_start();
require_once '../koneksi.php';
require_once '../vendor/dompdf/autoload.inc.php';
if (($_SESSION['level'] ?? '') !== 'Admin') { header('Location:login.php?pesan=daftar'); exit; }
$result = mysqli_query($koneksi, "SELECT nama,email,telepon FROM tbl_petugas WHERE level='Petugas' ORDER BY nama");
$rows = ''; $no = 1;
while ($row = mysqli_fetch_assoc($result)) {
  $rows .= '<tr><td class="center">' . $no++ . '</td><td>' . e($row['nama']) . '</td><td>' . e($row['email']) . '</td><td>' . e($row['telepon']) . '</td></tr>';
}
$html = '<!doctype html><html><head><meta charset="utf-8"><style>
@page{margin:1.35cm 1.5cm 1.45cm}*{box-sizing:border-box}body{font-family:DejaVu Sans,sans-serif;color:#263238;font-size:10px;margin:0}.brand{color:#0f766e;font-size:18px;font-weight:bold}.subtitle{color:#607d8b;font-size:9px;margin-top:3px}.topline{border-bottom:3px solid #0f766e;padding-bottom:10px;margin-bottom:16px}.meta{color:#607d8b;font-size:8px;text-align:right}h1{color:#172b4d;font-size:17px;margin:0 0 4px}.summary{background:#eef8f4;border-left:4px solid #0f766e;padding:8px 10px;margin-bottom:14px;color:#38505a}table{border-collapse:collapse;width:100%}th{background:#0f766e;color:#fff;font-size:8px;padding:9px 8px;text-align:left;text-transform:uppercase}td{border-bottom:1px solid #dbe4e7;padding:9px 8px;vertical-align:top}tr:nth-child(even) td{background:#f7faf9}.center{text-align:center}.footer{color:#78909c;font-size:7px;position:fixed;bottom:-.7cm;left:0;right:0;text-align:center}
</style></head><body><div class="topline"><table><tr><td style="border:0;padding:0"><div class="brand">SambatPasien</div><div class="subtitle">Layanan Pengaduan Pasien Puskesmas</div></td><td style="border:0;padding:0" class="meta">Dicetak pada<br>' . date('d/m/Y H:i') . '</td></tr></table></div><h1>Daftar Petugas</h1><div class="summary">Daftar petugas yang menangani dan menindaklanjuti pengaduan masyarakat.</div><table><thead><tr><th style="width:8%">No</th><th style="width:29%">Nama lengkap</th><th style="width:37%">Email</th><th style="width:26%">Telepon</th></tr></thead><tbody>' . ($rows ?: '<tr><td colspan="4" class="center">Belum ada data petugas.</td></tr>') . '</tbody></table><div class="footer">SambatPasien - Dokumen laporan layanan</div></body></html>';
$dompdf = new Dompdf\Dompdf(); $dompdf->loadHtml($html); $dompdf->setPaper('A4','portrait'); $dompdf->render(); $dompdf->stream('daftar_petugas.pdf',['Attachment'=>true]);
