# Sambat Pasien

Sistem layanan pengaduan pasien untuk Puskesmas. Masyarakat atau pasien dapat melaporkan kendala pada pelayanan, antrean, obat, kebersihan, fasilitas, maupun petugas. Laporan ditinjau dan ditanggapi oleh petugas atau admin, lalu perkembangannya bisa dipantau langsung dari akun pelapor.

Dibangun dengan PHP native + MySQL/MariaDB, dengan tampilan memakai [Tabler](https://tabler.io/) (tema teal).


## Hak Akses

| Peran | Yang bisa dilakukan |
|---|---|
| **Masyarakat** | Mendaftar, membuat laporan (opsional anonim dan unggah foto bukti), memantau status, membaca tanggapan, mengubah akun, mencetak laporan ke PDF |
| **Petugas** | Melihat antrean laporan yang perlu ditanggapi, membalas laporan, mengubah status, melihat data masyarakat |
| **Admin** | Semua akses petugas, ditambah kelola data petugas, hapus data, dan cetak rekap |

## Fitur

**Sisi masyarakat**
- Registrasi, login, dan lupa/reset password (tautan berlaku 1 jam)
- Form laporan: subjek, kategori, poli/unit, prioritas, tanggal kejadian, isi laporan, foto bukti (JPG/PNG/BMP, maks. 5 MB)
- Opsi kirim laporan sebagai **anonim**
- Nomor tiket otomatis (contoh `SP-20261216-A1B2C3D4`)
- Dashboard ringkasan: sudah ditanggapi, menunggu tanggapan, total pengaduan, dan laporan terbaru
- Status laporan: **Menunggu**, **Sedang ditangani**, **Selesai**
- Notifikasi saat laporan mendapat tanggapan
- Cetak laporan dan tanggapan ke PDF

**Sisi admin dan petugas**
- Dashboard ringkasan layanan dan alur penanganan laporan
- Halaman **Perlu Ditanggapi** dengan penanda jumlah antrean
- Daftar semua pengaduan, detail, balasan, dan hapus
- Kelola data masyarakat dan petugas (khusus admin untuk petugas)
- Admin dapat menambah akun petugas baru
- Cetak daftar pengaduan, masyarakat, dan petugas

**Keamanan**
- Password disimpan dengan `password_hash`; hash MD5 lama otomatis diperbarui saat login
- Proteksi CSRF pada form
- Login dibatasi 5 percobaan per email dan alamat IP dalam 15 menit
- Output di-escape untuk mencegah XSS
- Validasi tipe dan ukuran file unggahan, nama file diacak

## Kategori Laporan

Pelayanan, Antrean, Obat, Kebersihan, Fasilitas, Petugas.

## Teknologi

- PHP 7.4+ (disarankan 8.x) dengan ekstensi `mysqli`, `fileinfo`, `mbstring`, dan `dom`
- MySQL / MariaDB
- Tabler 1.5, Tabler Icons, jQuery, DataTables (dimuat lewat CDN, jadi perlu koneksi internet)
- Dompdf 3.1.6 untuk ekspor PDF (sudah disertakan di `vendor/dompdf`, tidak perlu Composer)

## Struktur Folder

```
sambatpasien/
├── admin/          # Halaman admin dan petugas
├── database/       # pengaduan_db.sql
├── buktifoto/      # Foto bukti yang diunggah (isinya tidak ikut di-commit)
├── docs/           # Screenshot untuk README
├── font/           # Font Nunito dan lisensinya
├── img/            # Logo aplikasi
├── partials/       # head, navbar, footer
├── vendor/         # Dompdf (ekspor PDF)
├── koneksi.php     # Koneksi DB dan fungsi bantu
└── index.php       # Dashboard masyarakat
```

## Instalasi

1. Clone atau unduh repository ini.
2. Letakkan folder `sambatpasien` di `htdocs` (XAMPP) atau `www` (WAMP).
3. Buka phpMyAdmin, lalu buat database bernama `pengaduan_db`.
4. Impor file `database/pengaduan_db.sql` ke database tersebut.
5. Sesuaikan kredensial database di `koneksi.php` bila perlu (bawaan: host `localhost`, user `root`, password kosong).
6. Pastikan folder `buktifoto/` dapat ditulis oleh web server.
7. Buka `http://localhost/sambatpasien/` di browser.

**Sudah punya database versi lama?** Jangan impor ulang. Backup dulu, lalu impor `database/migrasi.sql` sekali ke database tersebut.

## Akun Demo

| Peran | Email | Password | Halaman login |
|---|---|---|---|
| Admin | `admin@gmail.com` | `admin` | `/admin/login.php` |
| Petugas | `petugas@gmail.com` | `petugas` | `/admin/login.php` |
| Masyarakat | daftar sendiri lewat halaman registrasi | | `/login.php` |

> Ganti password akun demo sebelum aplikasi dipakai di server publik.

## Pengiriman Email Reset Password

Fitur lupa password memakai fungsi `mail()` bawaan PHP. Di localhost fungsi ini biasanya tidak mengirim email kecuali SMTP sudah dikonfigurasi. Untuk produksi, sebaiknya gunakan SMTP (misalnya PHPMailer).

## Screenshot

### Masyarakat

| Login | Dashboard |
|---|---|
| ![Login masyarakat](docs/screenshots/login-masyarakat.png) | ![Dashboard masyarakat](docs/screenshots/dashboard-masyarakat.png) |

![Form buat laporan](docs/screenshots/buat-laporan.png)

### Petugas

| Dashboard | Antrean Perlu Ditanggapi |
|---|---|
| ![Dashboard petugas](docs/screenshots/dashboard-petugas.png) | ![Perlu ditanggapi](docs/screenshots/perlu-ditanggapi.png) |

![Form beri tanggapan](docs/screenshots/beri-tanggapan.png)

### Admin

![Dashboard admin](docs/screenshots/dashboard-admin.png)

## Lisensi

Dirilis di bawah [Lisensi MIT](LICENSE). Library pihak ketiga mengikuti lisensinya masing-masing (Dompdf: LGPL, Tabler: MIT).
