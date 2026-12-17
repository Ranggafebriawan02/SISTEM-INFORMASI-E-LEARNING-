# Bedah Bab 1 Proposal Skripsi: Sistem Informasi E-Learning
**Studi Kasus:** SMA Taruna Gajah Mada Metro  
**Penulis Asli (Kating):** M. Khairil Ramadhan (NPM 23430054) - Universitas Muhammadiyah Metro  
**Tujuan Projek Kamu:** Tugas / Projek UAS Mata Kuliah **Basis Data Lanjut**

---

## 1. Identitas & Latar Belakang Masalah
* **Objek Penelitian:** SMA Taruna Gajah Mada Metro (Kec. Metro Barat, Kota Metro, Lampung).
* **Profil Singkat:** Akreditasi B, 337 siswa, 22 mata pelajaran.
* **Metode Pengembangan:** *Rapid Application Development* (RAD) (4 fase: *Requirements Planning*, *User Design*, *Construction*, *Cutover*).

### Masalah Utama (Pain Points)
1. **Penyampaian & Pengumpulan Tugas Berantakan:**
   * Daring masih via grup WhatsApp.
   * Siswa kirim foto tugas di grup, tercampur obrolan lain, memori HP guru cepat penuh, berkas rawan tertumpuk / hilang / terlewat dinilai.
2. **Kuis Tidak Terintegrasi:**
   * Kuis memakai platform pihak ketiga (Quizizz).
   * Siswa kirim *screenshot* skor ke WA, data nilai kuis terpisah dari catatan resmi sekolah.
3. **Rekapitulasi Nilai Rumit & Rentan Human Error:**
   * Guru harus mencocokkan tugas luring, tugas WA, dan *screenshot* kuis.
   * Dicatat manual di buku fisik, lalu diketik ulang ke Excel. Proses ini memakan waktu dan rentan salah catat.
4. **Masalah Saat Guru Berhalangan Hadir:**
   * Materi dan tugas hanya dioper lewat WA tanpa pemantauan terpusat.

---

## 2. Ruang Lingkup & Batasan Masalah
* **Aktor / Hak Akses (3 User Role):**
  * **Admin / Operator:** Kelola data master (data siswa, data guru, kelas, mata pelajaran).
  * **Guru:** Kelola materi pelajaran, membuat & memeriksa tugas, membuat kuis, mengelola rekap nilai.
  * **Siswa:** Mengunduh materi, mengumpulkan tugas daring, mengerjakan kuis langsung di sistem, melihat nilai.
* **Batasan Mata Pelajaran:**
  * Dibatasi hanya pada **5 Mata Pelajaran**:
    1. Bahasa Indonesia
    2. Bahasa Inggris
    3. Matematika
    4. Kimia
    5. Informatika
* **Tech Stack yang Direncanakan Kating:**
  * **Bahasa & Framework:** PHP (Laravel)
  * **Database:** MySQL
  * **Web Server:** Localhost via XAMPP
  * **Pengujian:** *Black Box Testing* & *Beta Testing*

---

## 3. Sudut Pandang Mata Kuliah: BASIS DATA LANJUT
Karena sistem ini akan dijadikan projek UAS mata kuliah **Basis Data Lanjut**, fokus nilai terbaik ada pada **perancangan arsitektur basis data, integritas relasi, normalisasi, dan fitur-fitur database tingkat lanjut**.

### A. Rencana Entitas & Relasi (Tabel-tabel Utama)
1. **Modul Pengguna & Autentikasi:**
   * `users` (id, username/email, password, role: admin/guru/siswa)
   * `guru` (id, user_id, nip, nama_lengkap, no_hp, dll.)
   * `siswa` (id, user_id, nis/nisn, nama_lengkap, kelas_id, dll.)
2. **Modul Akademik & Penjadwalan:**
   * `kelas` (id, nama_kelas, tingkat)
   * `mata_pelajaran` (id, kode_mapel, nama_mapel)
   * `pengajaran` / `kelas_mapel` (id, guru_id, mapel_id, kelas_id, tahun_ajaran)
3. **Modul Pembelajaran & Penugasan:**
   * `materi` (id, kelas_mapel_id, judul, deskripsi, file_path, link_video)
   * `tugas` (id, kelas_mapel_id, judul, instruksi, deadline, file_lampiran)
   * `pengumpulan_tugas` (id, tugas_id, siswa_id, file_path, waktu_kumpul, nilai, feedback_guru, status: tepat_waktu/terlambat)
4. **Modul Kuis & Ujian (Menggantikan Quizizz):**
   * `kuis` (id, kelas_mapel_id, judul_kuis, durasi_menit, total_bobot)
   * `soal_kuis` (id, kuis_id, pertanyaan, pilihan_a, pilihan_b, pilihan_c, pilihan_d, kunci_jawaban, poin)
   * `pengerjaan_kuis` (id, kuis_id, siswa_id, total_skor, waktu_mulai, waktu_selesai)
   * `jawaban_siswa` (id, pengerjaan_id, soal_id, jawaban_dipilih, is_benar)
5. **Modul Rekapitulasi Nilai:**
   * `rekap_nilai` (gabungan komponen nilai tugas + kuis per mapel).

### B. Nilai Tambah Database Lanjut yang Bisa Diterapkan
* **Views:**
  * View untuk rekap nilai otomatis per siswa per semester.
  * View statistik pengerjaan tugas & kuis.
* **Triggers:**
  * Trigger hitung otomatis skor saat siswa *submit* jawaban kuis.
  * Trigger validasi status keterlambatan pengumpulan tugas (*on insert* bandingkan `created_at` dengan `deadline`).
* **Stored Procedures / Functions:**
  * Procedure kalkulasi nilai akhir per mata pelajaran berdasarkan pembobotan (misal: 40% tugas + 60% kuis).
* **Indexing & Transactions:**
  * Penggunaan index pada foreign keys (`siswa_id`, `kelas_mapel_id`, dll.) dan ACID transaction saat penyimpanan kuis.

---

## 4. Langkah Selanjutnya untuk Didiskusikan
1. Apakah dosen mewajibkan membuat aplikasi web utuh (frontend + backend Laravel) atau cukup sampai skema database (ERD/CDM/PDM, query, stored procedure, triggers, view) beserta data dummy-nya?
2. Bagaimana mekanisme perhitungan rekap nilai yang kamu inginkan di database?
