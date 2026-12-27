<?php
ini_set('display_errors', '0'); // peringatan Dompdf lama tidak boleh ikut masuk ke berkas PDF
session_start();
require_once '../koneksi.php';
require_once '../vendor/dompdf/autoload.inc.php';
if (empty($_SESSION['idp']) || !in_array($_SESSION['level'] ?? '', ['Admin', 'Petugas'], true)) {
  header('Location:login.php?pesan=daftar');
  exit;
}

$result = mysqli_query($koneksi, 'SELECT g.subjek_pengaduan,g.tgl_pengaduan,g.balasan_pengaduan,m.nama,g.anonim,t.tgl_balas_tanggapan FROM tbl_pengaduan g JOIN tbl_masyarakat m ON m.id_masyarakat=g.id_masyarakat LEFT JOIN tbl_tanggapan t ON t.id_tanggapan=(SELECT MAX(t2.id_tanggapan) FROM tbl_tanggapan t2 WHERE t2.id_pengaduan=g.id_pengaduan) ORDER BY g.id_pengaduan DESC');
$rows = '';
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
  $status = $row['balasan_pengaduan'];
  $statusClass = $status === 'Selesai' ? 'done' : ($status === 'Proses' ? 'progress' : 'waiting');
  $statusLabel = $status === 'Selesai' ? 'Selesai' : ($status === 'Proses' ? 'Sedang ditangani' : 'Menunggu');
  $rows .= '<tr><td class="center">' . $no++ . '</td><td>' . e($row['subjek_pengaduan']) . '</td><td>' . e(tgl_indo($row['tgl_pengaduan'])) . '</td><td>' . e(!empty($row['anonim']) ? 'Anonim' : $row['nama']) . '</td><td><span class="status ' . $statusClass . '">' . $statusLabel . '</span></td><td>' . e(tgl_indo($row['tgl_balas_tanggapan'] ?? '')) . '</td></tr>';
}
$html = '<!doctype html><html><head><meta charset="utf-8"><style>
@page { margin: 1.35cm 1.25cm 1.45cm; }
* { box-sizing: border-box; }
body { font-family: DejaVu Sans, sans-serif; color: #263238; font-size: 9px; margin: 0; }
.brand { color: #087f5b; font-size: 18px; font-weight: bold; letter-spacing: .4px; }
.subtitle { color: #607d8b; font-size: 9px; margin-top: 3px; }
.topline { border-bottom: 3px solid #087f5b; padding-bottom: 10px; margin-bottom: 16px; }
.meta { color: #607d8b; font-size: 8px; text-align: right; }
h1 { color: #172b4d; font-size: 17px; margin: 0 0 4px; }
.summary { background: #eef8f4; border-left: 4px solid #087f5b; padding: 8px 10px; margin-bottom: 14px; color: #38505a; }
table { border-collapse: collapse; width: 100%; }
th { background: #087f5b; color: #fff; font-size: 8px; padding: 8px 6px; text-align: left; text-transform: uppercase; }
td { border-bottom: 1px solid #dbe4e7; padding: 8px 6px; vertical-align: top; }
tr:nth-child(even) td { background: #f7faf9; }
.center { text-align: center; }
.status { border-radius: 8px; display: inline-block; padding: 3px 6px; font-size: 7px; font-weight: bold; }
.waiting { background: #fde8e7; color: #b42318; }
.progress { background: #fff2cc; color: #8a5b00; }
.done { background: #dff5e9; color: #16734b; }
.footer { color: #78909c; font-size: 7px; position: fixed; bottom: -.7cm; left: 0; right: 0; text-align: center; }
</style></head><body>
<div class="topline"><table><tr><td style="border:0;padding:0"><div class="brand">SambatPasien</div><div class="subtitle">Layanan Pengaduan Pasien Puskesmas</div></td><td style="border:0;padding:0" class="meta">Dicetak pada<br>' . date('d/m/Y H:i') . '</td></tr></table></div>
<h1>Daftar Pengaduan</h1><div class="summary">Rekap seluruh laporan masyarakat beserta status penanganan dan tanggal balasan terakhir.</div>
<table><thead><tr><th style="width:5%">No</th><th style="width:29%">Subjek</th><th style="width:14%">Tanggal</th><th style="width:21%">Pengirim</th><th style="width:17%">Status</th><th style="width:14%">Tanggal balas</th></tr></thead><tbody>' . ($rows ?: '<tr><td colspan="6" class="center">Belum ada data pengaduan.</td></tr>') . '</tbody></table>
<div class="footer">SambatPasien - Dokumen laporan layanan</div></body></html>';
$dompdf = new Dompdf\Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('daftar_pengaduan.pdf', ['Attachment' => true]);
