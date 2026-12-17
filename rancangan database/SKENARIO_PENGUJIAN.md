# Skenario Pengujian Sistem (Black Box & Beta Testing)

Sesuai **Bab I Poin C.3 & F.d** Proposal Skripsi, pengujian dilakukan menggunakan **Black Box Testing** (fungsionalitas) dan **Beta Testing** (penerimaan pengguna).

---

## 1. Skenario Black Box Testing

| No | Fitur / Modul | Skenario Uji | Hasil yang Diharapkan | Status |
| :-: | :--- | :--- | :--- | :-: |
| 1 | **Login** | Input username & password valid sesuai role (`admin`, `guru`, `siswa`). | Berhasil masuk ke dashboard masing-masing role. | `[ ]` |
| 2 | **Login (Negatif)** | Input password salah atau username tidak terdaftar. | Sistem menolak akses dan menampilkan pesan error. | `[ ]` |
| 3 | **Data Master (Admin)** | Tambah/edit data guru, siswa, kelas, dan 5 mapel fokus. | Data tersimpan di MySQL dan tampil di daftar. | `[ ]` |
| 4 | **Materi & Literasi** | Siswa membuka/membaca materi yang diunggah guru. | Status pada `progres_materi` berubah menjadi `sudah`. | `[ ]` |
| 5 | **Upload Tugas (Siswa)** | Siswa mengunggah file/foto tugas sebelum deadline. | File tersimpan di server, status menjadi `terkumpul`. | `[ ]` |
| 6 | **Kuis Online** | Siswa mengerjakan soal pilihan ganda dan klik Submit. | Skor dihitung otomatis oleh sistem dan tersimpan. | `[ ]` |
| 7 | **KKM Fleksibel (Guru)** | Guru mengubah nilai KKM pada kelas yang diampu (misal 75 → 80). | Status **Tuntas / Wajib Remedial** siswa otomatis terhitung ulang. | `[ ]` |
| 8 | **Remedial** | Guru memberi tugas remedial ke siswa di bawah KKM, siswa mengumpulkan, guru input nilai. | Nilai remedial memperbarui rekap nilai siswa. | `[ ]` |
| 9 | **Ekspor Nilai** | Guru klik tombol **Ekspor Excel/PDF** pada rekap nilai. | File rekap nilai terunduh rapi sesuai format rapor. | `[ ]` |

---

## 2. Rancangan Beta Testing (Kuesioner Pengguna)
Dilakukan setelah sistem selesai diuji dengan Black Box Testing, melibatkan **Guru TIK (Admin)**, **Guru 5 Mapel**, dan perwakilan **Siswa Kelas X, XI, XII** untuk menilai:
1. **Kemudahan Penggunaan (Usability):** Apakah tampilan mobile (HP) mudah digunakan siswa dan guru?
2. **Efektivitas:** Apakah pengumpulan tugas dan kuis lebih praktis dibanding WhatsApp/Quizizz?
3. **Akurasi Rekap Nilai & Remedial:** Apakah rekap nilai otomatis dan pemantauan remedial membantu pekerjaan guru?
