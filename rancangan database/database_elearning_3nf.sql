-- =====================================================================
-- DATABASE SISTEM INFORMASI E-LEARNING SMA TARUNA GAJAH MADA METRO
-- Normalisasi: 1NF - 3NF (KKM Fleksibel & Pelacakan Literasi)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS db_elearning_tgm;
USE db_elearning_tgm;

-- 1. Tabel Users
CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'guru', 'siswa') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Tabel Guru
CREATE TABLE guru (
    id_guru INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    kode_guru VARCHAR(10) NOT NULL UNIQUE,
    nama_guru VARCHAR(100) NOT NULL,
    tugas_tambahan VARCHAR(100) DEFAULT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

-- 3. Tabel Kelas
CREATE TABLE kelas (
    id_kelas INT AUTO_INCREMENT PRIMARY KEY,
    nama_kelas VARCHAR(20) NOT NULL UNIQUE,
    id_wali_kelas INT DEFAULT NULL,
    FOREIGN KEY (id_wali_kelas) REFERENCES guru(id_guru) ON DELETE SET NULL
);

-- 4. Tabel Siswa
CREATE TABLE siswa (
    id_siswa INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_kelas INT NOT NULL,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama_siswa VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE RESTRICT
);

-- 5. Tabel Mata Pelajaran
CREATE TABLE mata_pelajaran (
    id_mapel INT AUTO_INCREMENT PRIMARY KEY,
    nama_mapel VARCHAR(100) NOT NULL UNIQUE,
    kkm_default INT NOT NULL DEFAULT 75
);

-- 6. Tabel Tahun Ajaran & Semester
CREATE TABLE tahun_ajaran (
    id_tahun_ajaran INT AUTO_INCREMENT PRIMARY KEY,
    tahun_ajaran VARCHAR(20) NOT NULL,
    semester ENUM('Ganjil', 'Genap') NOT NULL,
    is_active BOOLEAN DEFAULT FALSE,
    UNIQUE KEY unique_periode (tahun_ajaran, semester)
);

-- 7. Tabel Pengampu Mapel (KKM Fleksibel diatur Guru per Mapel, Kelas & Semester)
CREATE TABLE pengampu_mapel (
    id_pengampu INT AUTO_INCREMENT PRIMARY KEY,
    id_guru INT NOT NULL,
    id_mapel INT NOT NULL,
    id_kelas INT NOT NULL,
    id_tahun_ajaran INT NOT NULL,
    kkm INT NOT NULL DEFAULT 75,
    FOREIGN KEY (id_guru) REFERENCES guru(id_guru) ON DELETE CASCADE,
    FOREIGN KEY (id_mapel) REFERENCES mata_pelajaran(id_mapel) ON DELETE CASCADE,
    FOREIGN KEY (id_kelas) REFERENCES kelas(id_kelas) ON DELETE CASCADE,
    FOREIGN KEY (id_tahun_ajaran) REFERENCES tahun_ajaran(id_tahun_ajaran) ON DELETE CASCADE,
    UNIQUE KEY unique_pengampu_periode (id_guru, id_mapel, id_kelas, id_tahun_ajaran)
);

-- 7. Tabel Materi
CREATE TABLE materi (
    id_materi INT AUTO_INCREMENT PRIMARY KEY,
    id_pengampu INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    file_atau_teks TEXT NOT NULL,
    tanggal_upload DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pengampu) REFERENCES pengampu_mapel(id_pengampu) ON DELETE CASCADE
);

-- 8. Tabel Progres Materi (Pelacakan Literasi Siswa)
CREATE TABLE progres_materi (
    id_progres INT AUTO_INCREMENT PRIMARY KEY,
    id_materi INT NOT NULL,
    id_siswa INT NOT NULL,
    status_baca ENUM('belum', 'sudah') DEFAULT 'belum',
    waktu_baca DATETIME DEFAULT NULL,
    FOREIGN KEY (id_materi) REFERENCES materi(id_materi) ON DELETE CASCADE,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    UNIQUE KEY unique_progres (id_materi, id_siswa)
);

-- 9. Tabel Tugas
CREATE TABLE tugas (
    id_tugas INT AUTO_INCREMENT PRIMARY KEY,
    id_pengampu INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    deadline DATETIME NOT NULL,
    FOREIGN KEY (id_pengampu) REFERENCES pengampu_mapel(id_pengampu) ON DELETE CASCADE
);

-- 9b. Tabel Soal Tugas (pertanyaan yang diisi guru untuk setiap tugas)
CREATE TABLE soal_tugas (
    id_soal_tugas INT AUTO_INCREMENT PRIMARY KEY,
    id_tugas INT NOT NULL,
    pertanyaan TEXT NOT NULL,
    FOREIGN KEY (id_tugas) REFERENCES tugas(id_tugas) ON DELETE CASCADE
);

-- 10. Tabel Pengumpulan Tugas
CREATE TABLE pengumpulan_tugas (
    id_pengumpulan INT AUTO_INCREMENT PRIMARY KEY,
    id_tugas INT NOT NULL,
    id_siswa INT NOT NULL,
    file_jawaban VARCHAR(255) NOT NULL,
    nilai DECIMAL(5,2) DEFAULT NULL,
    status ENUM('terkumpul', 'dinilai', 'terlambat') DEFAULT 'terkumpul',
    tanggal_kumpul DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_tugas) REFERENCES tugas(id_tugas) ON DELETE CASCADE,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    UNIQUE KEY unique_pengumpulan (id_tugas, id_siswa)
);

-- 11. Tabel Kuis
CREATE TABLE kuis (
    id_kuis INT AUTO_INCREMENT PRIMARY KEY,
    id_pengampu INT NOT NULL,
    judul VARCHAR(150) NOT NULL,
    tanggal DATETIME NOT NULL,
    FOREIGN KEY (id_pengampu) REFERENCES pengampu_mapel(id_pengampu) ON DELETE CASCADE
);

-- 12. Tabel Soal Kuis
CREATE TABLE soal_kuis (
    id_soal INT AUTO_INCREMENT PRIMARY KEY,
    id_kuis INT NOT NULL,
    pertanyaan TEXT NOT NULL,
    opsi_a VARCHAR(255) NOT NULL,
    opsi_b VARCHAR(255) NOT NULL,
    opsi_c VARCHAR(255) NOT NULL,
    opsi_d VARCHAR(255) NOT NULL,
    kunci_jawaban ENUM('A', 'B', 'C', 'D') NOT NULL,
    FOREIGN KEY (id_kuis) REFERENCES kuis(id_kuis) ON DELETE CASCADE
);

-- 13. Tabel Hasil Kuis
CREATE TABLE hasil_kuis (
    id_hasil INT AUTO_INCREMENT PRIMARY KEY,
    id_kuis INT NOT NULL,
    id_siswa INT NOT NULL,
    skor_otomatis DECIMAL(5,2) NOT NULL,
    tanggal_selesai DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_kuis) REFERENCES kuis(id_kuis) ON DELETE CASCADE,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    UNIQUE KEY unique_hasil_kuis (id_kuis, id_siswa)
);

-- 14. Tabel Rekap Nilai (Otomatisasi Rapor: Tugas + Kuis)
CREATE TABLE rekap_nilai (
    id_rekap INT AUTO_INCREMENT PRIMARY KEY,
    id_siswa INT NOT NULL,
    id_pengampu INT NOT NULL,
    rata_tugas DECIMAL(5,2) DEFAULT 0,
    rata_kuis DECIMAL(5,2) DEFAULT 0,
    nilai_akhir DECIMAL(5,2) DEFAULT 0,
    status_tuntas ENUM('tuntas', 'wajib_remedial') NOT NULL,
    FOREIGN KEY (id_siswa) REFERENCES siswa(id_siswa) ON DELETE CASCADE,
    FOREIGN KEY (id_pengampu) REFERENCES pengampu_mapel(id_pengampu) ON DELETE CASCADE,
    UNIQUE KEY unique_rekap (id_siswa, id_pengampu)
);

-- 15. Tabel Remedial
CREATE TABLE remedial (
    id_remedial INT AUTO_INCREMENT PRIMARY KEY,
    id_rekap INT NOT NULL,
    tugas_remedial TEXT NOT NULL,
    file_jawaban VARCHAR(255) DEFAULT NULL,
    nilai_remedial DECIMAL(5,2) DEFAULT NULL,
    status ENUM('ditugaskan', 'dikumpulkan', 'selesai') DEFAULT 'ditugaskan',
    FOREIGN KEY (id_rekap) REFERENCES rekap_nilai(id_rekap) ON DELETE CASCADE
);

-- =====================================================================
-- SEEDER DATA AWAL: 5 MATA PELAJARAN FOKUS (BAB I)
-- =====================================================================
INSERT INTO mata_pelajaran (nama_mapel, kkm_default) VALUES
('Bahasa Indonesia', 75),
('Bahasa Inggris', 75),
('Matematika', 75),
('Kimia', 75),
('Informatika', 75);
