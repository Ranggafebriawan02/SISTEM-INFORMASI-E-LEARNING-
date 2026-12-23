# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

**Guru (pengguna utama, diutamakan saat ada tradeoff desain).** 24 tenaga pendidik SMA Taruna Gajah Mada Metro; sebagian merangkap wali kelas (satu guru = satu kelas perwalian). Mengakses dari HP pribadi maupun laptop, sudah terbiasa memakai HP. Pekerjaan mereka: mengunggah materi per pertemuan, membuat tugas dan kuis, memeriksa pengumpulan, mengisi absensi, menetapkan remedial, dan merekap nilai sampai rapor. Keluhan utama mereka hari ini: berkas tugas berserak di grup WhatsApp, skor kuis berupa screenshot, lalu semuanya disalin manual ke buku nilai dan diketik ulang ke Excel.

**Siswa.** 337 siswa aktif (data berjalan 326) di kelas X, XI, XII — 15 kelas. Akses hampir seluruhnya dari HP pribadi, sebagian memakai Wi-Fi sekolah. Tugas mereka: mengunduh materi, mengumpulkan tugas sebelum batas waktu, mengerjakan kuis daring, melihat nilai, dan mengerjakan remedial. Kendala yang diakui sekolah: minat literasi/membaca rendah, sehingga instruksi dan tenggat harus terbaca jelas di layar kecil.

**Admin / operator (guru TIK, bukan staf IT khusus).** Mengelola data master — guru, siswa, kelas & wali kelas, mata pelajaran, pembagian mengajar, tahun ajaran, reset password. Bekerja dari desktop; kesalahan input berdampak ke seluruh sistem, jadi kejelasan lebih penting daripada kecepatan.

## Product Purpose

SPADA menyatukan materi, tugas, kuis, absensi, dan penilaian dalam satu sistem e-learning berbasis web untuk SMA Taruna Gajah Mada Metro, menggantikan alur grup WhatsApp + buku nilai + Excel. Tujuan produk: guru berhenti merekap manual, siswa punya satu tempat untuk semua mata pelajaran, dan nilai akhir semester terbentuk otomatis dari data yang benar-benar masuk.

Berhasil berarti: seorang guru dapat menyelesaikan satu siklus penuh — unggah materi, terbitkan tugas/kuis, periksa, tetapkan remedial, ekspor rekap — tanpa membuka Excel atau mencari berkas di WhatsApp; dan seorang siswa dapat menyelesaikan semua kewajibannya dari HP tanpa bertanya ke guru soal tenggat atau status pengumpulan.

## Positioning

Bukan LMS umum. SPADA terikat pada kebijakan penilaian sekolah ini: hanya lima mata pelajaran fokus (Bahasa Indonesia, Bahasa Inggris, Matematika, Kimia, Informatika), nilai akhir semester = empat komponen berbobot sama (tugas 25%, ulangan harian/kuis 25%, UTS 25%, UAS 25%), dan nilai akhir sengaja tidak muncul sebelum keempat komponen lengkap — komponen kosong bukan nol. Remedial yang selesai dan lebih tinggi menggantikan nilai akhir. Identitas login memakai NIS (siswa) dan kode guru, bukan email. Aturan-aturan ini milik SMA TGM, sehingga platform LMS generik tidak dapat mereplikasinya tanpa meniru kebijakan sekolahnya.

## Operating Context

- **Tahun ajaran & semester** (Ganjil/Genap) dengan satu periode aktif; KKM default 75, dapat diatur per pembagian mengajar.
- **Absensi per pertemuan** dengan kode H/S/I/A, satu baris per siswa per pertemuan; pertemuan berikutnya diusulkan otomatis, dan rekap jumlah H/S/I/A per siswa dihitung otomatis.
- **Penilaian campuran daring dan luring**: rata-rata nilai tugas daring digabung dengan `nilai_tugas_luring` yang diisi guru; UTS dan UAS diisi manual.
- **Berkas**: pengumpulan tugas/remedial berupa PDF, DOC, DOCX, JPG, atau PNG, maksimal 5 MB, tersimpan terorganisasi per kelas/mapel/NIS; status tepat waktu vs terlambat ditentukan otomatis dari batas waktu.
- **Kuis**: bank soal per guru per mapel, kuis berjadwal dengan durasi, skor dihitung otomatis, satu percobaan per siswa, dan durasi ditegakkan di server (waktu mulai tersimpan di `hasil_kuis.mulai_pada`).
- **Ekspor & cetak**: rekap nilai diekspor ke `.xlsx`; rapor per siswa tersedia untuk wali kelas dan siswa.
- **Lingkungan**: pengembangan di XAMPP/MySQL lokal (`db_elearning_tgm`); demo publik di Vercel dengan TiDB Cloud; sekolah menyediakan Wi-Fi, berkomitmen menyediakan domain/hosting resmi, dan akan memberi data awal lewat staf TU. Komunikasi resmi sekolah masih berjalan di grup WhatsApp.

## Capabilities and Constraints

**Sudah berjalan:** login tunggal tiga role dengan middleware; CRUD guru/siswa/kelas/wali kelas/mapel/pembagian mengajar/tahun ajaran; reset password; profil & ganti kata sandi; materi, tugas, pengumpulan tugas (unggah, hapus, nilai, komentar), bank soal, kuis + soal, pengerjaan kuis, rekap nilai terpadu, ekspor `.xlsx`, remedial (deteksi < KKM, tugas remedial, unggah, nilai, hitung ulang), absensi H/S/I/A, rapor siswa & wali kelas, pengaturan.

**Batasan yang disengaja (bukan kekurangan):**
- Hanya 5 mata pelajaran fokus yang aktif di e-learning; 21–22 mapel master tetap ada di database dengan penanda `aktif_elearning` untuk data resmi sekolah. Guru dan siswa ditolak (403) saat menyentuh mapel nonaktif.
- **Pengumuman dan notifikasi berada di luar cakupan produk** dan tidak akan dibangun kembali; tabel `pengumuman` hanya sisa skema lama.
- Impor siswa dari CSV/Excel dan kenaikan kelas massal juga sudah dihapus dari cakupan.
- **Bobot 25/25/25/25 sudah final** dan tidak perlu dibuat dapat diatur Admin; KKM tetap fleksibel per pembagian mengajar.
- Satu guru hanya memegang satu kelas perwalian; menu Wali Kelas hanya muncul untuk guru yang ditunjuk.

**Batasan teknis:** Laravel 12, PHP 8.3, MySQL, Blade, Tailwind CSS, JavaScript; satu layout bersama (`layouts/app.blade.php`) dengan navbar per role. Otorisasi diperiksa di backend (middleware role + pemeriksaan kepemilikan data), bukan hanya menyembunyikan menu. Perubahan database harus lewat migration baru tanpa menghancurkan data berjalan; relasi memakai foreign key. Tailwind saat ini dimuat dari CDN (belum di-build lewat Vite) — utang teknis yang diketahui. Tidak ada staf IT khusus; operasional admin dibantu guru TIK.

**Keputusan terbuka:** standar visual mana yang mengikat — identitas indigo di `alursistem.md` atau arah redesign berbasis warna logo di `data mentah/alur-redesign-tampilan.md`; keduanya dicatat sebagai konflik, bukan diselesaikan di sini. Domain/hosting resmi sekolah belum ada.

## Brand Commitments

- **Nama produk:** SPADA — Sistem E-Learning, SMA Taruna Gajah Mada Metro. Nama sekolah dan singkatan SPADA selalu tampil bersama logo.
- **Aset:** `public/images/logogjahmada.jpeg` (logo sekolah) dan `public/images/bgweb.jpeg` (foto untuk halaman login).
- **Bahasa:** seluruh antarmuka berbahasa Indonesia, termasuk istilah baku: Dasbor, Mata Pelajaran, Wali Kelas, Pembagian Mengajar, Rekap Nilai, Remedial, KKM, Tahun Ajaran, Pengaturan.
- **Suara:** lugas dan administratif seperti dokumen sekolah; tidak memakai gaya pemasaran.
- **Identitas visual:** ada dua arahan yang saling bertentangan dan belum diputuskan (lihat Keputusan terbuka). Jangan memperluas salah satunya sebelum arahnya ditetapkan.

## Evidence on Hand

- `data mentah/ABSEN MURID X.csv`, `XI.csv`, `XII.csv`, `ABSEN SISWA 2026-2027.xlsx` — data absensi/daftar siswa nyata.
- `DATA_WAWANCARA_DAN_GURU.md` — wawancara Wakil Kepala Sekolah (26 Oktober 2026) berisi keluhan, harapan, dan daftar 24 guru beserta mapel & tugas tambahan.
- `data mentah/PROPOSAL_SKRIPSI_BAB1.md`, `PROPOSAL_SKRIPSI_BAB1_SD_BAB3.md`, `proposal lanjut bab2-3.docx` — proposal akademik (metode RAD, ruang lingkup).
- `rancangan database/` — ERD, 3NF, flowchart, skenario, diagram UML.
- `rancangan tampilan/UI_Mockup_Sistem_ELearning_SMA_Taruna_Gajah_Mada.jpg` — mockup tampilan awal.
- `elearning-tgm/alursistem.md` — spesifikasi fitur dan standar tampilan; `data mentah/PERBANDINGAN_SISTEM_DENGAN_PROPOSAL.md` — status kesesuaian sistem vs proposal; `data mentah/alur-redesign-tampilan.md` — rencana redesign.
- Data seed berjalan: 24 guru, 15 kelas, 21 mapel, 326 siswa, tahun ajaran 2026/2027 Ganjil.
- **Tidak tersedia:** testimoni, studi kasus, metrik penggunaan nyata, atau hasil pengujian pengguna. Jangan mengarang angka atau kutipan.

## Product Principles

1. **Rekap nilai adalah pekerjaan inti.** Setiap layar guru harus memperpendek jalan dari "tugas/kuis masuk" ke "nilai rapor selesai"; jika sebuah perubahan menambah langkah rekap, perubahan itu salah.
2. **Nilai tidak pernah dikarang.** Komponen kosong tetap kosong, bukan nol; nilai akhir hanya muncul saat keempat komponen lengkap, dan remedial hanya menaikkan.
3. **Satu sistem, satu pola, tiga role.** Layout, navbar, kartu, tabel, badge, dan formulir konsisten di Admin, Guru, dan Siswa; jangan membuat dashboard dengan struktur berbeda per role.
4. **Siswa di HP, guru di HP dan laptop, admin di desktop.** Tata letak harus selesai di layar 375px lebih dulu, lalu melebar; tabel lebar digeser, bukan memecah layout.
5. **Lima mapel adalah batas akademik yang disengaja.** Jangan memperluas cakupan mapel, menambah modul di luar daftar fitur, atau menghidupkan kembali fitur yang sudah dihapus tanpa persetujuan.
6. **Data sekolah nyata tidak boleh rusak.** Migration baru, bukan tulis ulang; jangan hapus data atau fitur yang sudah berjalan.

## Accessibility & Inclusion

Target praktis, bukan sertifikasi formal: Admin nyaman dioperasikan di desktop; Guru nyaman dioperasikan dari HP maupun laptop; Siswa nyaman dioperasikan dari HP. Turunannya: target sentuh minimal 44px, teks dan status terbaca dengan kontras memadai, label formulir eksplisit (bukan hanya placeholder), fokus keyboard terlihat, dan tidak ada teks terpotong atau elemen meluber di layar kecil. Bahasa Indonesia sederhana, karena sebagian pengguna guru berusia beragam dan siswa berminat baca rendah.
