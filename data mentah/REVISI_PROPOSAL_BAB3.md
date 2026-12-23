# Revisi Proposal (Bab I–III) agar Sesuai dengan Sistem

Berkas ini berisi teks yang perlu diubah di `proposal lanjut bab2-3.docx`. Perubahan dilakukan manual di Word (Find & Replace) agar format dokumen tidak rusak.

---

## 1. Data sekolah (Bab I dan Bab III)

**Lokasi: Bab III, subbab Sejarah Singkat (paragraf jumlah peserta didik).**

Teks lama:

> Saat ini, SMA Taruna Gajah Mada Metro dipimpin oleh Bapak Zaenudin sebagai kepala sekolah dan dibantu oleh Bapak Misgianto T. sebagai operator pengelola data sekolah. Proses belajar mengajar didukung oleh 24 orang guru yang mengampu 22 mata pelajaran. Pada tahun ajaran 2026/2027, jumlah peserta didik yang dimiliki sekolah ini sebanyak 337 siswa.

Teks baru:

> Saat ini, SMA Taruna Gajah Mada Metro dipimpin oleh Bapak Zaenudin sebagai kepala sekolah dan dibantu oleh Bapak Misgianto T. sebagai operator pengelola data sekolah. Proses belajar mengajar didukung oleh 24 orang guru yang mengampu 22 mata pelajaran. Pada tahun ajaran 2026/2027, jumlah peserta didik yang dimiliki sekolah ini sebanyak 337 siswa. Dari jumlah tersebut, 326 siswa telah tercatat pada basis data sistem e-learning yang dikembangkan, sedangkan data mata pelajaran tersimpan sebagai 21 nama unik karena beberapa nama mata pelajaran yang sama digabung, dan 5 di antaranya aktif digunakan di e-learning.

**Catatan konsistensi:** Bab I (teknik dokumentasi) menyebut "(337 siswa) dan mata pelajaran (22 mata pelajaran)". Angka tersebut tetap dapat dipertahankan karena merupakan data resmi sekolah; perbedaan dengan basis data dijelaskan di Bab III seperti di atas.

**Temuan pemeriksaan data (23 Desember 2026):** berkas `ABSEN SISWA 2026-2027.xlsx` memuat **333 nama siswa** pada lembar daftar nama, sedangkan basis data sistem memuat **326 siswa**; **7 siswa** berikut belum ada di sistem: Juniar Ahmad Alahyar, Fenka Riski Saputra Sulmadi, Veldi Vyrnando, Revan Damar Dwianto, Rendy Saputra, Reva Agustiana, dan Bagus Purnama Putra. NIS ketujuh siswa tersebut tidak tersedia di berkas absensi, sehingga belum dapat diimpor dengan aman. Proposal menyebut 337 siswa (4 lebih banyak dari daftar absensi). Sebelum menulis Bab IV, minta data terbaru ke TU sekolah, lalu impor siswa yang kurang atau perbarui angka proposal.

---

## 2. Konsistensi jumlah tugas (Tabel 10 vs Tabel 12)

**Tabel 10 (Dokumen Daftar Nilai Tugas Siswa), baris Isi:**

Teks lama:

> nilai tugas ke-1 sampai ke-12 beserta tanggal pelaksanaan, nilai UTS Ganjil/Genap, dan nilai UAS Ganjil/Genap

Teks baru:

> nilai tugas ke-1 sampai ke-12 beserta tanggal pelaksanaan, nilai UTS (PTS) Ganjil/Genap, dan nilai UAS (PAS) Ganjil/Genap

**Tabel 12 (Dokumen Rekapitulasi Nilai Rapor), baris Isi:**

Teks lama:

> Nomor urut, nama siswa, nilai tugas (tugas 1 sampai 11), nilai PTS, nilai PAS, total nilai tugas, nilai akhir (NA), dan nilai jadi (NJ) per semester

Teks baru:

> Nomor urut, nama siswa, nilai tugas (tugas 1 sampai 12), nilai PTS (UTS), nilai PAS (UAS), total nilai tugas, nilai akhir (NA), dan nilai jadi (NJ) per semester

---

## 3. Subbab baru: Aturan Penilaian dan Rekap pada Sistem yang Dirancang

Sisipkan setelah subbab **Kebutuhan sistem** (sebelum **Analisis Dokumen**), atau di Bab IV bagian perancangan bila dosen menghendaki.

> **Aturan Penilaian pada Sistem E-Learning**
>
> Nilai akhir semester setiap mata pelajaran dihitung dari empat komponen utama dengan bobot masing-masing 25%, yaitu: (1) Nilai Tugas, yang merupakan gabungan rata-rata nilai tugas daring yang dikumpulkan siswa dengan nilai tugas luring bila guru mengisinya; (2) Nilai Ulangan Harian, yaitu rata-rata skor kuis daring yang telah diselesaikan; (3) Nilai UTS (setara PTS); dan (4) Nilai UAS (setara PAS).
>
> Nilai akhir hanya ditampilkan apabila keempat komponen telah terisi. Apabila belum lengkap, sistem menandainya sebagai "Belum lengkap" dan tidak menganggap komponen yang kosong sebagai nol. Ketuntasan siswa ditentukan dengan membandingkan nilai akhir terhadap KKM yang berlaku, yang dapat diatur per mata pelajaran maupun per kelas yang diampu guru. Siswa yang belum tuntas diidentifikasi otomatis sebagai peserta remedial. Guru menugaskan remedial, siswa mengumpulkan jawaban secara daring, dan setelah nilai remedial diinput, nilai terbaik menggantikan nilai akhir bila lebih tinggi serta rekap nilai diperbarui otomatis.
>
> Selain nilai, sistem mencatat kehadiran siswa per pertemuan (Hadir, Sakit, Izin, Alpa) dan menyajikan rekapitulasi jumlah setiap status secara otomatis. Kuis daring memiliki durasi yang dihitung sejak siswa membuka kuis dan dibatasi oleh jadwal kuis, dengan batas waktu yang ditegakkan di sisi server agar tidak dapat diubah dari browser.

---

## 4. Rapor

**Lokasi:** Tabel 12 atau subbab kebutuhan penilaian.

Kalimat pengantar yang disarankan:

> Pada sistem, istilah PTS dan PAS ditampilkan padanannya sebagai UTS dan UAS agar konsisten dengan format buku penilaian sekolah.

---

## 5. Yang TIDAK diubah

- Batasan masalah (3 role, 5 mapel fokus, PHP/Laravel, MySQL, XAMPP, VS Code, Google Chrome, RAD, OOP, UML, Black Box & Beta Testing).
- Bab II (tinjauan pustaka) tidak terdampak.
- Struktur organisasi, visi/misi, dan analisis kendala sistem berjalan.
