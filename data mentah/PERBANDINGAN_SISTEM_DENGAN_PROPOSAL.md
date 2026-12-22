# Perbandingan Sistem dengan Proposal Skripsi

**Tanggal pembaruan:** 22 Desember 2026  
**Sistem yang dicek:** `elearning-tgm` (Laravel 12 + MySQL)  
**Proposal pembanding:** `PROPOSAL_SKRIPSI_BAB1_SD_BAB3.md`

---

## Status Kesesuaian

| Poin Proposal | Status | Keterangan |
|---|---|---|
| User: Admin, Guru (Wali Kelas), Siswa (Bab I) | ✅ Sesuai | Login tunggal + middleware peran (`admin`, `guru`, `siswa`). |
| 5 mapel fokus: Bahasa Indonesia, Bahasa Inggris, Matematika, Kimia, Informatika | ✅ Sesuai | Nama di DB dan `Mapel::ELEARNING_MAPELS` sudah diselaraskan menjadi **`Informatika`**. |
| Laravel + MySQL (Bab I) | ✅ Sesuai | Laravel 12 + MySQL (lokal XAMPP & deploy Vercel + TiDB Cloud). |
| Materi & tugas terpusat (Bab III C.a–b) | ✅ Sesuai | Guru CRUD materi/tugas per pertemuan; siswa unggah tugas daring (status tepat waktu/terlambat). |
| Kuis daring skor otomatis (Bab III C.c) | ✅ Sesuai | Bank soal, kuis bertimer/terjadwal, penilaian otomatis. |
| Penilaian terpadu & ekspor Excel (Bab III C.d–e) | ✅ Sesuai | Komponen Tugas, Ulangan Harian/Kuis, UTS, UAS (bobot 25% x 4) di `NilaiService` + ekspor `.xlsx`. |
| Remedial otomatis (Bab III C.f) | ✅ Sesuai | Deteksi < KKM, penugasan remedial, unggah daring, input nilai & hitung ulang otomatis. |
| Daftar Hadir S/I/A (Bab III D.c) | ✅ Sesuai | Absensi per pertemuan (`H/S/I/A`). |
| Rekapitulasi Nilai Rapor per Siswa (Bab III D.d) | ✅ Sesuai | Halaman cetak rapor lintas mapel tersedia untuk **Wali Kelas** (`/guru/rapor/{siswa}`) dan **Siswa** (`/siswa/rapor`). |
| UML (Use Case, Activity, Class, Sequence) (Bab I C.3) | ✅ Sesuai | **Activity Diagram** sudah ditambahkan di `rancangan database/DIAGRAM_UML.md`. |
| Data sekolah: 337 siswa, 24 guru, 22 mapel, 15 kelas | ⚠️ Catatan Bab IV | DB berjalan memuat **326 siswa, 24 guru, 21 mapel, 15 kelas** (selisih wajar data berjalan — dicatat pada Bab IV). |

## Fitur Tambahan yang Dipertahankan
- **Absensi (`H/S/I/A`) per pertemuan**
- **Pengaturan Profil & Ganti Password**
- **Tahun Ajaran & Semester (Ganjil/Genap)** + KKM fleksibel
- **Konfigurasi Deploy (Vercel + TiDB Cloud)**

## Fitur Kelebihan yang Sudah Dihilangkan
- **Pengumuman** (Admin, Guru, dan tampilan Siswa)
- **Impor Siswa dari CSV/Excel**
- **Kenaikan Kelas Massal**
