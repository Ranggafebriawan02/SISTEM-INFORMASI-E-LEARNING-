# Rancangan Database (ERD) Terbaru — 3NF

Disesuaikan dengan implementasi aktual (`elearning-tgm/database/migrations`) per 23 Desember 2026.

Perubahan utama dari rancangan sebelumnya:
- Nama tabel mengikuti implementasi: **`mapel`** (bukan `mata_pelajaran`), **`pengajaran`** (bukan `pengampu_mapel`), **`nilai`** (bukan `rekap_nilai`), **`absensis`**.
- Soal tidak lagi disimpan di `soal_tugas`; tugas cukup berisi judul, deskripsi, lampiran, dan batas waktu. Soal kuis diambil dari **`bank_soal`** melalui **`soal_kuis`**.
- Menambahkan tabel **`pertemuan`**, **`absensis`**, **`bank_soal`**, **`soal_kuis`**, dan kolom **`hasil_kuis.mulai_pada`** (batas durasi kuis ditegakkan di server).
- KKM berada di `mapel` (default sekolah) dan dapat diatur ulang per pengajaran guru di `pengajaran.kkm`.

```mermaid
erDiagram
    users ||--o| guru : "memiliki"
    users ||--o| siswa : "memiliki"
    guru ||--o{ kelas : "wali_kelas"
    kelas ||--o{ siswa : "berisi"
    guru ||--o{ pengajaran : "mengampu"
    mapel ||--o{ pengajaran : "diajarkan"
    kelas ||--o{ pengajaran : "diikuti"
    tahun_ajaran ||--o{ pengajaran : "berlaku_pada"
    pengajaran ||--o{ pertemuan : "memiliki"
    pengajaran ||--o{ materi : "memiliki"
    pengajaran ||--o{ tugas : "memiliki"
    pengajaran ||--o{ kuis : "memiliki"
    pengajaran ||--o{ nilai : "menilai"
    pengajaran ||--o{ absensis : "mencatat"
    tugas ||--o{ pengumpulan_tugas : "dikumpulkan"
    siswa ||--o{ pengumpulan_tugas : "mengumpulkan"
    guru ||--o{ bank_soal : "membuat"
    mapel ||--o{ bank_soal : "berisi"
    kuis ||--o{ soal_kuis : "berisi"
    bank_soal ||--o{ soal_kuis : "dipakai"
    kuis ||--o{ hasil_kuis : "menghasilkan"
    siswa ||--o{ hasil_kuis : "mengerjakan"
    siswa ||--o{ nilai : "memiliki"
    siswa ||--o{ absensis : "hadir"
    nilai ||--o{ remedial : "memicu"

    users {
        bigint id PK
        string username UK
        string name
        string email UK
        string password
        enum role "admin / guru / siswa"
    }
    tahun_ajaran {
        bigint id PK
        string tahun
        enum semester "Ganjil / Genap"
        boolean is_active
    }
    guru {
        bigint id PK
        bigint user_id FK
        string kode_guru UK
        string nama
        string nip
        string no_hp
        text tugas_tambahan
    }
    kelas {
        bigint id PK
        string nama_kelas UK
        enum tingkat "X / XI / XII"
        bigint wali_kelas_id FK "nullable"
    }
    siswa {
        bigint id PK
        bigint user_id FK
        bigint kelas_id FK
        string nis UK
        string nama
        enum jenis_kelamin "L / P"
        string no_hp
        string alamat
    }
    mapel {
        bigint id PK
        string nama_mapel UK
        int kkm "default sekolah"
        boolean aktif_elearning
    }
    pengajaran {
        bigint id PK
        bigint guru_id FK
        bigint mapel_id FK
        bigint kelas_id FK "nullable"
        bigint tahun_ajaran_id FK "nullable"
        int kkm "fleksibel per guru"
    }
    pertemuan {
        bigint id PK
        bigint pengajaran_id FK
        smallint nomor
        string judul "nullable"
    }
    materi {
        bigint id PK
        bigint pengajaran_id FK
        int pertemuan
        string judul
        text deskripsi
        string file_path
        string tautan
    }
    tugas {
        bigint id PK
        bigint pengajaran_id FK
        smallint pertemuan "nullable"
        string judul
        text deskripsi
        string lampiran
        datetime batas_waktu
    }
    pengumpulan_tugas {
        bigint id PK
        bigint tugas_id FK
        bigint siswa_id FK
        string file_path
        enum status "tepat_waktu / terlambat"
        decimal nilai "nullable"
        text komentar
        timestamp dikumpulkan_pada
    }
    bank_soal {
        bigint id PK
        bigint guru_id FK
        bigint mapel_id FK
        enum jenis "pilihan_ganda / isian_singkat"
        text pertanyaan
        string opsi_a
        string opsi_b
        string opsi_c
        string opsi_d
        string kunci_jawaban
    }
    kuis {
        bigint id PK
        bigint pengajaran_id FK
        smallint pertemuan "nullable"
        string judul
        int durasi_menit
        datetime jadwal_mulai
        datetime jadwal_selesai
    }
    soal_kuis {
        bigint id PK
        bigint kuis_id FK
        bigint bank_soal_id FK
        int bobot
    }
    hasil_kuis {
        bigint id PK
        bigint kuis_id FK
        bigint siswa_id FK
        json jawaban_json
        timestamp mulai_pada "nullable"
        decimal skor
        timestamp selesai_pada "nullable"
    }
    nilai {
        bigint id PK
        bigint pengajaran_id FK
        bigint siswa_id FK
        decimal nilai_tugas_luring "nullable"
        decimal nilai_uts "nullable"
        decimal nilai_uas "nullable"
        decimal nilai_akhir "default 0 = belum lengkap"
    }
    remedial {
        bigint id PK
        bigint nilai_id FK
        text tugas_remedial
        string file_jawaban
        decimal nilai_remedial
        enum status "ditugaskan / dikumpulkan / selesai"
    }
    absensis {
        bigint id PK
        bigint pengajaran_id FK
        bigint siswa_id FK
        date tanggal
        smallint pertemuan "nullable"
        enum status "H / S / I / A"
        string keterangan
    }
```

Catatan:
- `materi.pertemuan` dan `tugas.pertemuan`/`kuis.pertemuan` merujuk ke `pertemuan.nomor` secara logis (bukan foreign key), karena nomor pertemuan juga dapat dibuat langsung dari form materi/tugas/kuis.
- Tabel `pengumuman` adalah sisa skema lama dan **di luar cakupan produk**; tidak dipakai lagi oleh fitur aplikasi.
- `nilai.nilai_akhir = 0` berarti "belum ada nilai akhir" (komponen belum lengkap). Tampilan dan ekspor hanya menampilkan nilai akhir bila keempat komponen terisi.
