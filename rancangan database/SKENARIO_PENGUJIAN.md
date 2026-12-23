# Skenario Pengujian Sistem (Black Box & Beta Testing)

Sesuai **Bab I Poin C.3 & F.d** Proposal Skripsi, pengujian dilakukan menggunakan **Black Box Testing** (fungsionalitas) dan **Beta Testing** (penerimaan pengguna).

Status pengujian manual (`[ ]` / `[x]`) diisi saat pengujian dilakukan. Kolom **Uji Otomatis** berisi nama tes PHPUnit yang sudah tersedia sebagai bukti pendukung (bukan pengganti pengujian manual) dan saat ini seluruhnya lulus.

---

## 1. Skenario Black Box Testing

| No | Fitur / Modul | Skenario Uji | Hasil yang Diharapkan | Uji Otomatis | Status |
| :-: | :--- | :--- | :--- | :--- | :-: |
| 1 | **Login** | Input username & password valid sesuai role (`admin`, `guru`, `siswa`). | Berhasil masuk ke dashboard masing-masing role. | `test_login_berhasil_untuk_ketiga_role_dan_gagal_untuk_password_salah` | `[ ]` |
| 2 | **Login (Negatif)** | Input password salah atau username tidak terdaftar. | Sistem menolak akses dan menampilkan pesan error. | `test_login_berhasil_untuk_ketiga_role_dan_gagal_untuk_password_salah` | `[ ]` |
| 3 | **Hak Akses** | Siswa mencoba membuka aksi milik guru/admin. | Sistem menolak (redirect/403). | `test_siswa_tidak_bisa_menjalankan_aksi_guru_atau_admin` | `[ ]` |
| 4 | **Data Master (Admin)** | Tambah/edit/hapus data guru, siswa, kelas, dan mapel. | Data tersimpan di MySQL dan tampil di daftar; mapel yang masih dipakai tidak bisa dihapus. | `test_admin_dapat_mengedit_data_master`, `test_admin_bisa_tambah_dan_hapus_mapel_yang_tidak_dipakai` | `[ ]` |
| 5 | **Pembagian Mengajar** | Admin memasangkan guru–mapel–kelas. | Hanya 5 mapel fokus yang aktif; mapel mengikuti daftar mapel guru. | `test_mapel_pengajaran_mengikuti_daftar_guru_terpilih`, `test_admin_tidak_bisa_membuat_pengajaran_untuk_mapel_nonaktif`, `test_guru_dengan_mapel_nonaktif_tidak_bisa_dipasangkan_mapel_aktif_lain` | `[ ]` |
| 6 | **Materi Pembelajaran** | Guru mengunggah materi (file/tautan) per pertemuan; siswa membuka/mengunduh materi. | Materi tersimpan dan dapat diakses siswa kapan saja. | — | `[ ]` |
| 7 | **Upload Tugas (Siswa)** | Siswa mengunggah file/foto tugas sebelum/sesudah deadline. | File tersimpan di server dengan struktur `{prefix}/{kelas}/{mapel}/{nis}/`, status `tepat_waktu`/`terlambat`. | `test_kuis_dan_tugas_online_masuk_satu_rekap_terpadu` | `[ ]` |
| 8 | **Penilaian Tugas (Guru)** | Guru membuka pengumpulan dan memberi nilai + komentar. | Nilai masuk komponen Nilai Tugas pada rekap. | `test_kuis_dan_tugas_online_masuk_satu_rekap_terpadu` | `[ ]` |
| 9 | **Kuis Online** | Siswa mengerjakan soal pilihan ganda/isian lalu klik Kumpulkan. | Skor dihitung otomatis oleh sistem dan tersimpan. | `test_kuis_dan_tugas_online_masuk_satu_rekap_terpadu` | `[ ]` |
| 10 | **Durasi Kuis (Server)** | Siswa membuka kuis, melewati durasi + toleransi, lalu mengirim jawaban. | Server menolak pengumpulan; kuis yang ditinggalkan terkumpul otomatis saat dibuka kembali. | `test_durasi_kuis_ditegakkan_di_server` | `[ ]` |
| 11 | **Penilaian Terpadu** | Rekap guru menampilkan tugas, kuis, UTS, UAS, remedial dalam satu tabel. | Komponen tampil terpisah; nilai akhir hanya muncul bila 4 komponen lengkap. | `test_komponen_kosong_tidak_dianggap_nol_dan_remedial_memperbarui_rekap` | `[ ]` |
| 12 | **KKM Fleksibel (Guru)** | Guru/Admin mengubah KKM pada pengajaran yang diampu. | Status Tuntas/Remedial mengikuti KKM pengajaran tersebut. | — | `[ ]` |
| 13 | **Remedial** | Guru menugaskan remedial ke siswa < KKM, siswa mengumpulkan jawaban, guru input nilai. | Nilai remedial memperbarui nilai akhir & rekap otomatis bila lebih tinggi. | `test_komponen_kosong_tidak_dianggap_nol_dan_remedial_memperbarui_rekap` | `[ ]` |
| 14 | **Absensi H/S/I/A** | Guru mengisi absensi per pertemuan/tanggal, menyimpan ulang, membuka pertemuan lain. | Absensi tersimpan per tanggal + pertemuan; pertemuan berbeda tidak saling menimpa. | `AbsensiTest` (5 tes) | `[ ]` |
| 15 | **Rekap Kehadiran** | Setelah beberapa pertemuan diisi, guru membuka tab absensi. | Jumlah Hadir/Sakit/Izin/Alpa dan total pertemuan per siswa tampil otomatis. | `test_rekap_kehadiran_menampilkan_jumlah_h_s_i_a` | `[ ]` |
| 16 | **Ekspor Nilai (Guru Mapel)** | Guru klik **Ekspor Excel (.xlsx)** pada rekap nilai. | File `.xlsx` asli terunduh dan berisi siswa + komponen nilai. | `test_ekspor_rekap_berupa_xlsx_asli` | `[ ]` |
| 17 | **Ekspor Rekap Wali Kelas** | Wali kelas klik **Ekspor Excel (.xlsx)** pada rekap wali kelas. | File `.xlsx` terunduh; sel nilai kosong bila komponen siswa belum lengkap (bukan 0). | `test_ekspor_rekap_wali_tidak_mengisi_nilai_untuk_komponen_belum_lengkap` | `[ ]` |
| 18 | **Rapor Siswa** | Wali kelas membuka rapor siswa; siswa membuka rapornya sendiri. | Rapor menampilkan komponen per mapel, nilai akhir, status belum lengkap, dan bisa dicetak. | — | `[ ]` |
| 19 | **Dashboard Siswa** | Siswa membuka beranda. | Ringkasan tugas menunggu, kuis terdekat, materi, dan daftar mapel tampil. | `test_dashboard_siswa_menampilkan_jumlah_dan_semua_tugas` | `[ ]` |

---

## 2. Rancangan Beta Testing (Kuesioner Pengguna)

Instrumen kuesioner, profil responden, dan format hasil tersedia di **`KUESIONER_BETA_TESTING.md`**. Pelaksanaan dan pengisian hasil dilakukan setelah Black Box Testing selesai; hasil tidak boleh diisi tanpa data nyata dari responden.

Responden yang direncanakan: **Guru TIK (Admin)**, **Guru 5 Mapel**, dan perwakilan **Siswa Kelas X, XI, XII**.

Aspek yang dinilai:
1. **Kemudahan Penggunaan (Usability):** Apakah tampilan mobile (HP) mudah digunakan siswa dan guru?
2. **Efektivitas:** Apakah pengumpulan tugas dan kuis lebih praktis dibanding WhatsApp/Quizizz?
3. **Akurasi Rekap Nilai & Remedial:** Apakah rekap nilai otomatis dan pemantauan remedial membantu pekerjaan guru?
