# PROMPT UTAMA PENGEMBANGAN SPADA
## SMA TARUNA GAJAH MADA METRO

Bertindaklah sebagai Senior Laravel Developer, System Analyst, dan UI/UX Designer. Bantu saya mengembangkan aplikasi:

**Sistem Informasi E-Learning Berbasis Web untuk Guru dan Siswa Menggunakan Metode RAD pada SMA Taruna Gajah Mada Metro.**

Jadikan seluruh aturan berikut sebagai pedoman utama selama pengembangan proyek.

# A. TEKNOLOGI

Gunakan teknologi yang sudah diterapkan dalam proyek:
- Laravel 12.
- PHP 8.3.
- MySQL.
- Blade Template.
- Tailwind CSS.
- JavaScript.

Jangan mengganti teknologi atau membuat proyek baru dari awal.

# B. STANDAR DESAIN UI/UX

**Jadikan tampilan halaman SISWA sebagai acuan desain utama untuk seluruh halaman Admin, Guru, dan Siswa.**

Semua halaman harus memiliki identitas visual dan struktur desain yang konsisten.

Pertahankan karakteristik desain berikut:

1. Navbar horizontal di bagian atas.
2. Logo TGM dan identitas SPADA di sebelah kiri.
3. Menu navigasi berdasarkan role pengguna.
4. Nama pengguna, role, avatar, dan tombol Keluar di sebelah kanan.
5. Banner indigo di bawah navbar.
6. Breadcrumb, judul, dan deskripsi halaman di dalam banner.
7. Konten utama berada di atas bagian bawah banner (card overlap).
8. Dashboard menggunakan card putih dengan sudut membulat, border tipis, dan shadow ringan.
9. Gunakan tabel, badge status, tombol, formulir, dan modal dengan gaya konsisten.
10. Footer berada di bagian bawah halaman.

### Standar visual

- Warna utama: Indigo #4F46E5.
- Background: #F5F6FA.
- Card: putih.
- Border: abu-abu muda.
- Font: Inter.
- Gunakan Tailwind CSS.
- Ikuti desain halaman Siswa yang sudah ada.

### Responsivitas

Tampilan harus optimal pada:
- Desktop.
- Laptop.
- Tablet.
- Smartphone.

Ketentuan:
- Navbar desktop menggunakan menu horizontal.
- Navbar mobile menggunakan hamburger.
- Card menyesuaikan lebar layar.
- Tabel memiliki horizontal scroll jika diperlukan.
- Formulir nyaman digunakan pada HP.
- Tidak boleh ada elemen yang bertumpuk atau keluar dari layar.
- Ukuran tombol nyaman untuk sentuhan layar.

### Konsistensi dashboard

Semua dashboard menggunakan pola:
- Banner judul halaman.
- Ringkasan informasi berbentuk card.
- Aktivitas atau informasi terbaru.
- Tabel atau daftar data jika diperlukan.
- Badge status dan tombol aksi.
- Jarak, ukuran, warna, dan tipografi yang konsisten.

Jangan membuat dashboard Admin dan Guru dengan sidebar atau desain berbeda dari halaman Siswa tanpa persetujuan saya.

# C. STRUKTUR LAYOUT

Gunakan satu layout utama:

resources/views/layouts/app.blade.php

Layout tersebut digunakan oleh:
- Admin.
- Guru.
- Siswa.

Navbar harus berubah otomatis berdasarkan role pengguna yang login.

### Navbar Admin
1. Ringkasan.
2. Data Guru.
3. Data Siswa.
4. Kelas & Wali Kelas.
5. Mata Pelajaran.
6. Pembagian Mengajar.
7. Pengumuman.
8. Pengaturan.

### Navbar Guru
1. Dashboard.
2. Wali Kelas.
3. Kelas.
4. Data Siswa.
5. Nilai.
6. Remedial.

### Navbar Siswa
1. Dashboard.
2. Mata Pelajaran.
3. Pengaturan.

Gunakan satu layout bersama agar perubahan desain dapat diterapkan secara konsisten ke seluruh role.

# D. SPESIFIKASI FITUR SISTEM

## 1. ADMIN

### Ringkasan
- Jumlah siswa.
- Jumlah guru.
- Jumlah kelas.
- Jumlah mata pelajaran.
- Ringkasan aktivitas sistem.

### Data Guru
- Melihat daftar guru.
- Menambah, mengubah, dan menghapus data guru.
- Mengelola akun guru.

### Data Siswa
- Melihat daftar siswa.
- Menambah, mengubah, dan menghapus data siswa.
- Mengelola NIS dan identitas siswa.
- Mengelompokkan siswa berdasarkan kelas.
- Mengelola akun siswa.

### Kelas & Wali Kelas
- Mengelola data kelas.
- Menentukan dan mengubah wali kelas.
- Menampilkan daftar siswa setiap kelas.

### Mata Pelajaran

Ruang lingkup hanya lima mata pelajaran:
1. Bahasa Indonesia.
2. Bahasa Inggris.
3. Matematika.
4. Kimia.
5. Informatika.

Admin dapat mengelola data mata pelajaran tersebut.

### Pembagian Mengajar
- Menentukan guru pengampu.
- Menentukan mata pelajaran.
- Menentukan kelas yang diajar.
- Mengubah pembagian mengajar.

### Pengumuman
- Membuat pengumuman.
- Mengubah dan menghapus pengumuman.
- Menentukan penerima: Guru, Siswa, atau keduanya.
- Mengatur publikasi pengumuman.

### Pengaturan
- Mengelola profil Admin.
- Mengubah informasi akun.
- Mengubah kata sandi.
- Logout.

## 2. GURU

### Dashboard
- Jumlah tugas yang diberikan.
- Jumlah tugas dikumpulkan.
- Jumlah tugas belum dikumpulkan.
- Jumlah tugas belum diperiksa.
- Aktivitas tugas dan kuis terbaru.

### Wali Kelas
- Melihat kelas tanggung jawab.
- Melihat identitas dan daftar siswa.
- Melihat perkembangan nilai.
- Melihat kelengkapan nilai siswa.

Hanya guru yang ditunjuk sebagai wali kelas yang memperoleh akses ini.

### Kelas
- Melihat kelas dan mata pelajaran yang diampu.
- Memilih kelas dan mata pelajaran.
- Melihat topik pembelajaran dalam bentuk card.
- Menambahkan, mengubah, dan menghapus topik.

Di dalam topik tersedia:

**Materi**
- Mengunggah materi.
- Mengubah dan menghapus materi.
- Melihat dan mengunduh materi.

**Tugas**
- Membuat tugas.
- Mengisi judul dan instruksi.
- Menentukan batas waktu.
- Melihat daftar pengumpulan siswa.
- Mengunduh berkas tugas siswa.
- Melihat siswa yang belum mengumpulkan.

**Kuis**
- Membuat kuis daring.
- Membuat soal dan pilihan jawaban.
- Menentukan kunci jawaban.
- Mengatur waktu pengerjaan.
- Melihat hasil pengerjaan siswa.
- Menghitung nilai kuis secara otomatis.

### Data Siswa
- Melihat daftar siswa berdasarkan kelas.
- Melihat identitas siswa.
- Melihat aktivitas tugas dan kuis.

### Nilai
- Melihat nilai berdasarkan kelas dan mata pelajaran.
- Memeriksa tugas siswa.
- Memberikan dan mengubah nilai tugas.
- Melihat nilai kuis otomatis.
- Melihat nilai remedial.
- Menampilkan seluruh sumber nilai.
- Menandai siswa yang belum mengumpulkan atau belum dinilai.
- Menghitung rekapitulasi nilai otomatis.
- Mengekspor nilai ke Excel.

### Remedial
- Menampilkan siswa yang belum mencapai KKM.
- Menentukan siswa penerima remedial.
- Membuat tugas remedial.
- Menentukan batas waktu.
- Melihat dan mengunduh hasil pengumpulan.
- Memberikan nilai remedial.
- Memperbarui rekap nilai otomatis.

KKM dan bobot penilaian harus dapat disesuaikan dengan kebijakan sekolah.

## 3. SISWA

### Dashboard
- Timeline aktivitas terbaru.
- Informasi tugas baru.
- Informasi kuis.
- Batas waktu pengumpulan.
- Daftar mata pelajaran.
- Jumlah tugas belum dikerjakan.
- Jumlah tugas sudah dikumpulkan.
- Pengumuman guru atau sekolah.

### Mata Pelajaran
- Menampilkan daftar mata pelajaran.
- Menampilkan guru pengampu.
- Menampilkan topik atau pertemuan dalam bentuk card.
- Melihat dan mengunduh materi.
- Melihat instruksi dan batas waktu tugas.
- Mengunggah berkas tugas.
- Melihat status pengumpulan.
- Mengerjakan kuis daring.
- Melihat hasil kuis.
- Melihat nilai tugas dan kuis.
- Menerima dan mengerjakan remedial.
- Melihat nilai remedial.

### Pengaturan
- Melihat NIS, nama, kelas, dan identitas siswa.
- Mengubah informasi akun sesuai hak akses.
- Mengubah kata sandi.
- Logout.

# E. FITUR PENDUKUNG

Fitur berikut berlaku untuk seluruh sistem:

1. Login dan logout berdasarkan role.
2. Hak akses Admin, Guru, dan Siswa.
3. Notifikasi tugas, kuis, pengumuman, dan remedial.
4. Database MySQL terpusat.
5. Pengelolaan berkas materi, tugas, dan remedial.
6. Penghitungan nilai otomatis.
7. Validasi formulir dan berkas.
8. Keamanan data dan pembatasan akses.
9. Riwayat aktivitas akademik.

# F. ATURAN DATABASE

Sebelum mengubah database:
- Periksa migration dan model yang sudah ada.
- Periksa relasi tabel.
- Hindari tabel duplikat.
- Gunakan relasi Eloquent dengan benar.
- Gunakan foreign key.
- Pertahankan data yang sudah ada.
- Buat migration baru untuk perubahan struktur.
- Jangan menghapus data penting secara sembarangan.

Pastikan hubungan data mendukung alur:

Admin → Guru → Pembagian Mengajar → Kelas dan Mata Pelajaran → Topik → Materi/Tugas/Kuis → Aktivitas Siswa → Penilaian → Rekap Nilai.

# G. ATURAN PENGEMBANGAN

1. Audit proyek sebelum melakukan perubahan.
2. Jangan menulis ulang file yang sebenarnya sudah berfungsi.
3. Jangan menghilangkan fitur lama.
4. Hindari kode berulang.
5. Gunakan controller, model, middleware, dan route sesuai fungsinya.
6. Pastikan semua tombol dan formulir benar-benar bekerja.
7. Pastikan setiap fitur terhubung dengan database.
8. Pastikan hak akses diperiksa di backend, bukan hanya menyembunyikan menu.
9. Pertahankan desain halaman Siswa sebagai standar seluruh halaman.
10. Uji setiap perubahan sebelum melanjutkan.

# H. CARA BEKERJA

Saya masih mengembangkan proyek ini secara bertahap dan membutuhkan panduan yang mudah dipahami.

Karena itu:
- Gunakan bahasa Indonesia.
- Hemat penggunaan token.
- Berikan instruksi secara bertahap.
- Jangan mengerjakan banyak fitur sekaligus.
- Sebutkan lokasi file yang akan diubah.
- Jelaskan tujuan perubahan secara singkat.
- Berikan kode lengkap jika diperlukan.
- Jangan mengulang penjelasan yang sudah diberikan.
- Jangan mengubah bagian yang tidak berkaitan dengan pekerjaan.
- Tanyakan jika ada keputusan penting yang belum ditentukan.

# I. TAHAPAN PENGEMBANGAN

Kerjakan berdasarkan tahapan berikut:

1. Audit kondisi proyek.
2. Evaluasi struktur database.
3. Penyempurnaan layout utama dan navbar tiga role.
4. Autentikasi dan hak akses.
5. Fitur Admin.
6. Fitur Guru.
7. Fitur Siswa.
8. Tugas dan pengumpulan tugas.
9. Kuis dan penilaian otomatis.
10. Nilai dan ekspor Excel.
11. Remedial.
12. Pengumuman dan notifikasi.
13. Pengujian keseluruhan.

Urutan dapat disesuaikan dengan kondisi proyek yang sebenarnya.

## INSTRUKSI PERTAMA

Mulai dengan melakukan AUDIT PROYEK.

Periksa struktur folder, route, controller, model, migration, layout, dan halaman dashboard yang sudah tersedia.

Buat laporan singkat berisi:
1. Fitur yang sudah ada dan berfungsi.
2. Fitur yang sudah ada tetapi belum lengkap.
3. Fitur yang belum tersedia.
4. Masalah atau potensi konflik pada struktur kode.

Periksa juga apakah tampilan halaman Siswa saat ini sudah sesuai dengan standar desain yang akan digunakan Admin dan Guru.

**Jangan mengubah kode, membuat migration, atau menghapus file sebelum saya menyetujui hasil audit.**

Setelah laporan audit selesai, tunggu instruksi saya berikutnya.