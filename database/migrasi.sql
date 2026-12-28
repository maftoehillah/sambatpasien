-- Migrasi database LAMA ke struktur baru (7 tabel). Jalankan SEKALI.
-- BACKUP database dulu (phpMyAdmin > Export). Pemasangan baru tidak perlu file ini.

-- 1. Cek data bermasalah. Jika ada, migrasi berhenti di sini tanpa mengubah apa pun.
DROP PROCEDURE IF EXISTS cek_migrasi;
DELIMITER $$
CREATE PROCEDURE cek_migrasi()
BEGIN
  IF EXISTS (SELECT 1 FROM tbl_masyarakat GROUP BY nik HAVING COUNT(*) > 1) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ada NIK ganda di tbl_masyarakat';
  END IF;
  IF EXISTS (SELECT 1 FROM tbl_masyarakat GROUP BY email HAVING COUNT(*) > 1) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ada email ganda di tbl_masyarakat';
  END IF;
  IF EXISTS (SELECT 1 FROM tbl_petugas GROUP BY email HAVING COUNT(*) > 1) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ada email ganda di tbl_petugas';
  END IF;
  IF EXISTS (SELECT 1 FROM tbl_pengaduan p LEFT JOIN tbl_masyarakat m USING (id_masyarakat) WHERE m.id_masyarakat IS NULL) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ada pengaduan tanpa pemilik di tbl_pengaduan';
  END IF;
  IF EXISTS (SELECT 1 FROM tbl_tanggapan t LEFT JOIN tbl_pengaduan p USING (id_pengaduan) WHERE p.id_pengaduan IS NULL) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ada tanggapan tanpa pengaduan di tbl_tanggapan';
  END IF;
  IF EXISTS (SELECT 1 FROM tbl_notifikasi n LEFT JOIN tbl_pengaduan p USING (id_pengaduan) WHERE p.id_pengaduan IS NULL) THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Ada notifikasi tanpa pengaduan di tbl_notifikasi';
  END IF;
END$$
DELIMITER ;
CALL cek_migrasi();
DROP PROCEDURE cek_migrasi;

-- 2. Tabel kategori (nilai lama di luar 6 pilihan ikut disimpan)
CREATE TABLE tbl_kategori (
  id_kategori int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nama_kategori varchar(40) NOT NULL,
  UNIQUE KEY uq_kategori_nama (nama_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO tbl_kategori (nama_kategori) VALUES ('Pelayanan'),('Antrean'),('Obat'),('Kebersihan'),('Fasilitas'),('Petugas');
INSERT IGNORE INTO tbl_kategori (nama_kategori) SELECT DISTINCT kategori FROM tbl_pengaduan WHERE kategori <> '';

ALTER TABLE tbl_pengaduan ADD COLUMN id_kategori int(11) DEFAULT NULL AFTER subjek_pengaduan;
UPDATE tbl_pengaduan p JOIN tbl_kategori k ON k.nama_kategori = p.kategori SET p.id_kategori = k.id_kategori;
UPDATE tbl_pengaduan SET nomor_tiket = CONCAT('SP-OLD-', LPAD(id_pengaduan, 6, '0')) WHERE nomor_tiket IS NULL OR nomor_tiket = '';
ALTER TABLE tbl_pengaduan
  DROP COLUMN kategori,
  DROP COLUMN notifikasi_dibaca,
  MODIFY nomor_tiket varchar(24) NOT NULL,
  MODIFY balasan_pengaduan enum('Belum','Proses','Selesai') NOT NULL DEFAULT 'Belum';

-- 3. Penyesuaian tabel lain
ALTER TABLE tbl_tanggapan MODIFY id_petugas int(10) DEFAULT NULL;
UPDATE tbl_tanggapan t LEFT JOIN tbl_petugas p ON p.id_petugas = t.id_petugas SET t.id_petugas = NULL WHERE p.id_petugas IS NULL;

ALTER TABLE tbl_notifikasi
  DROP INDEX idx_notifikasi_masyarakat,
  DROP COLUMN id_masyarakat,
  MODIFY id_pengaduan int(10) NOT NULL,
  ADD KEY idx_notifikasi_pengaduan (id_pengaduan, sudah_dibaca);

-- Token reset hanya berlaku 1 jam, aman dikosongkan
DELETE FROM tbl_password_reset;
ALTER TABLE tbl_password_reset
  MODIFY email varchar(50) NOT NULL,
  DROP INDEX idx_password_reset_token,
  ADD UNIQUE KEY uq_password_reset_token (token_hash);

-- 4. UNIQUE dan FOREIGN KEY
ALTER TABLE tbl_masyarakat ADD UNIQUE KEY uq_masyarakat_nik (nik), ADD UNIQUE KEY uq_masyarakat_email (email);
ALTER TABLE tbl_petugas ADD UNIQUE KEY uq_petugas_email (email);
ALTER TABLE tbl_pengaduan
  ADD CONSTRAINT fk_pengaduan_masyarakat FOREIGN KEY (id_masyarakat) REFERENCES tbl_masyarakat (id_masyarakat) ON DELETE CASCADE,
  ADD CONSTRAINT fk_pengaduan_kategori FOREIGN KEY (id_kategori) REFERENCES tbl_kategori (id_kategori) ON DELETE RESTRICT;
ALTER TABLE tbl_tanggapan
  ADD CONSTRAINT fk_tanggapan_pengaduan FOREIGN KEY (id_pengaduan) REFERENCES tbl_pengaduan (id_pengaduan) ON DELETE CASCADE,
  ADD CONSTRAINT fk_tanggapan_petugas FOREIGN KEY (id_petugas) REFERENCES tbl_petugas (id_petugas) ON DELETE SET NULL;
ALTER TABLE tbl_notifikasi
  ADD CONSTRAINT fk_notifikasi_pengaduan FOREIGN KEY (id_pengaduan) REFERENCES tbl_pengaduan (id_pengaduan) ON DELETE CASCADE;
ALTER TABLE tbl_password_reset
  ADD CONSTRAINT fk_reset_email FOREIGN KEY (email) REFERENCES tbl_masyarakat (email) ON DELETE CASCADE ON UPDATE CASCADE;

-- 5. Status diperbarui oleh aplikasi, trigger tidak dipakai
DROP TRIGGER IF EXISTS update_balasan;
