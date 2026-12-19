# Proposal Skripsi (Bab I – Bab III)

**Judul:** Sistem Informasi E-Learning Berbasis Web untuk Guru dan Siswa Menggunakan Metode Rapid Application Development (RAD) pada SMA Taruna Gajah Mada Metro  
**Penyusun:** M. Khairil Ramadhan (NPM 23430054)  
**Program Studi:** Ilmu Komputer, Fakultas Ilmu Komputer, Universitas Muhammadiyah Metro (2026)  

---

## BAB I — Pendahuluan
- **Lokasi:** SMA Taruna Gajah Mada Metro, Kec. Metro Barat, Kota Metro, Lampung (berdiri 10 Januari 1996, Akreditasi B).
- **Data Sekolah:** Kepala Sekolah Bapak Zaenudin, Operator Bapak Misgianto T., 337 siswa, 24 guru, 22 mata pelajaran.
- **Batasan Masalah:**
  - **User:** Siswa, Guru, Admin.
  - **5 Mata Pelajaran Fokus:** Bahasa Indonesia, Bahasa Inggris, Matematika, Kimia, Informatika.
  - **Tech Stack:** PHP (Laravel), MySQL, XAMPP, VS Code, Google Chrome.
  - **Metode & Pengujian:** RAD (*Requirements Planning, User Design, Construction, Cutover*), OOP, UML (*Use Case, Activity, Class Diagram*), *Black Box Testing*, dan *Beta Testing*.

---

## BAB II — Tinjauan Pustaka (Ringkasan)
- Konsep dasar: Sistem, Informasi, Sistem Informasi, *E-Learning* (*Synchronous* & *Asynchronous*), Guru, Siswa, SMA, Website, MySQL, Tipe Data (*String, Numerik, Date*).
- Aplikasi & Teknologi: XAMPP, Visual Studio Code, Web Browser, PHP, HTML, CSS, Framework Laravel (MVC), RAD, OOP, Flowchart, UML, ERD, *Black Box Testing*, *Beta Testing*, serta 5 penelitian terdahulu yang relevan.

---

## BAB III — Gambaran Umum Organisasi & Analisis Sistem
### A. Profil & Struktur Organisasi
- **Alamat:** Jl. Raya Tempuran No.17, Kel. Ganjaragung, Kec. Metro Barat, Kota Metro, Lampung (34125).
- **Struktur:** Kepala Sekolah (Zaenudin, M.Pd.I), Ka. Tata Usaha (Misgianto), Waka Kurikulum (Nur Wahid, S.Pd), Waka Kesiswaan (Ridwan, M.Pd), Ka. Perpustakaan (Nur Indah Tika H., M.Pd), Ka. Laboratorium (Ernawati, S.Pd), Guru, Wali Kelas, Siswa.
- **Sarana:** 15 ruang kelas, lab komputer, perpustakaan, mushola/masjid.

### B. Kendala Sistem yang Berjalan
1. Materi lewat LKS/buku cetak dan tugas lewat grup WhatsApp (sering tertumpuk & memenuhi memori HP guru).
2. Kuis lewat platform terpisah (Quizizz) dan siswa kirim *screenshot* ke grup WA.
3. Rekap nilai dilakukan manual dari berbagai sumber (buku fisik + foto WA + *screenshot* Quizizz) ke buku penilaian lalu diketik ulang ke Excel.
4. Pemantauan siswa wajib remedial dan pembaruan nilai remedial sulit dilakukan.

### C. Kebutuhan Sistem
1. Wadah terpusat untuk materi dan tugas.
2. Pengumpulan tugas daring terorganisir per kelas, mapel, dan siswa.
3. Kuis daring terintegrasi dengan skor otomatis.
4. Penilaian terpadu (tugas, kuis, remedial) dalam satu tampilan.
5. Rekap nilai otomatis dengan ekspor ke Excel.
6. Fitur remedial (identifikasi otomatis di bawah KKM, penugasan remedial oleh guru, penerimaan hasil secara daring, dan pembaruan nilai/rekap otomatis setelah nilai remedial diinput).

### D. Analisis Dokumen
1. Daftar Guru dan Mata Pelajaran
2. Daftar Nilai Tugas Siswa (tugas 1–12, UTS, UAS Ganjil/Genap)
3. Daftar Hadir Siswa (Sakit, Izin, Alpa)
4. Rekapitulasi Nilai Rapor (Tugas, PTS, PAS)
