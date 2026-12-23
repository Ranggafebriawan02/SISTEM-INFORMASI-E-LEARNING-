# Perbandingan Sistem dengan Proposal Skripsi

**Tanggal pembaruan:** 23 Desember 2026
**Sistem yang dicek:** `elearning-tgm` (Laravel 12 + MySQL)
**Proposal pembanding:** `proposal lanjut bab2-3.docx` (Bab I–III)

---

## Status Kesesuaian

| Poin Proposal | Status | Keterangan |
|---|---|---|
| User: Admin, Guru (Wali Kelas), Siswa (Bab I) | Sesuai | Login tunggal + middleware peran (`admin`, `guru`, `siswa`). |
| 5 mapel fokus: Bahasa Indonesia, Bahasa Inggris, Matematika, Kimia, Informatika | Sesuai | Ditandai `aktif_elearning`; mapel lain ditolak saat dipakai di e-learning. |
| Laravel + PHP + MySQL + XAMPP + VS Code + Chrome (Bab I) | Sesuai | Laravel 12 / PHP 8.3 / MySQL; XAMPP dipakai sebagai server lokal. |
| Materi & tugas terpusat, dapat diakses kapan saja (Bab III C.a–b) | Sesuai | Guru mengunggah materi/tugas per pertemuan; siswa dapat membukanya tanpa tergantung kehadiran guru. |
| Pengumpulan tugas daring rapi per kelas/mapel/siswa | Sesuai | Berkas disimpan pada `{prefix}/{kelas}/{mapel}/{nis}/`, dengan status tepat waktu/terlambat. |
| Kuis daring skor otomatis terintegrasi nilai (Bab III C.c) | Sesuai | Bank soal → soal kuis → skor otomatis → masuk komponen Ulangan Harian. |
| Durasi kuis dibatasi | Sesuai | Waktu mulai disimpan di server (`hasil_kuis.mulai_pada`); batas = min(mulai + durasi, jadwal selesai) + toleransi 60 detik. |
| Penilaian terpadu + penanda nilai belum lengkap (Bab III C.d) | Sesuai | Tugas, kuis, UTS, UAS, remedial dalam satu rekap; nilai akhir hanya tampil bila 4 komponen lengkap. |
| Rekap otomatis + ekspor Excel (Bab III C.e) | Sesuai | Ekspor `.xlsx` asli untuk rekap guru mapel dan rekap wali kelas. |
| Remedial otomatis < KKM, penugasan, kumpul daring, update nilai (Bab III C.f) | Sesuai | Alur lengkap; nilai remedial terbaik menggantikan nilai akhir bila lebih tinggi. |
| Daftar Hadir S/I/A (Bab III D.c) | Sesuai | Input H/S/I/A per pertemuan + rekap jumlah H/S/I/A per siswa otomatis. |
| Rekapitulasi Nilai Rapor (Bab III D.d) | Sesuai | Rapor per siswa untuk wali kelas dan siswa; istilah PTS/PAS ditampilkan sebagai UTS/UAS. |
| UML (Use Case, Activity, Class, Sequence) | Sesuai | `rancangan database/DIAGRAM_UML.md` sudah diperbarui mengikuti model aktual. |
| Data sekolah: 337 siswa, 24 guru, 22 mapel, 15 kelas | Catatan | DB berjalan: 326 siswa, 24 guru, 21 nama mapel (5 aktif), 15 kelas. 337/22 adalah data resmi sekolah; 326 tercatat di sistem. Penjelasan lengkap ada di `REVISI_PROPOSAL_BAB3.md`. |

## Catatan Penilaian

- Sistem: **Tugas 25% + Ulangan Harian/Kuis 25% + UTS 25% + UAS 25%**, nilai akhir hanya bila keempat komponen terisi, remedial menggantikan bila lebih tinggi.
- Proposal: menyebut **PTS/PAS** dan tugas 1–12 (Tabel 10) tetapi tugas 1–11 (Tabel 12).
- Tindakan: tambahkan subbab aturan penilaian di Bab III dan samakan jumlah tugas (lihat `REVISI_PROPOSAL_BAB3.md`).

## Fitur Tambahan yang Dipertahankan

- Absensi (`H/S/I/A`) per pertemuan + rekap kehadiran.
- Pengaturan profil & ganti password.
- Tahun ajaran & semester (Ganjil/Genap) + KKM fleksibel.
- Konfigurasi deploy (Vercel + MySQL/TiDB Cloud).

## Fitur yang Sudah Dihilangkan (di luar cakupan)

- Pengumuman (tabel lama masih ada, tidak dipakai).
- Impor siswa dari CSV/Excel.
- Kenaikan kelas massal.

## Status Pengujian per 23 Desember 2026

- `php artisan test`: **23 tes lulus** (195 assertion), termasuk tes absensi, kuis, remedial, ekspor, dan hak akses.
- Black Box manual: skenario tersedia di `SKENARIO_PENGUJIAN.md`, status diisi saat pengujian.
- Beta Testing: instrumen tersedia di `KUESIONER_BETA_TESTING.md`, belum dilaksanakan.
