# Rancangan Database (ERD) Terbaru — 3NF (KKM Fleksibel)

Perubahan utama:
- **`mata_pelajaran`** menyimpan `kkm_default` sebagai nilai standar sekolah.
- **`pengampu_mapel`** menyimpan **`kkm`** yang dapat diatur secara **fleksibel oleh masing-masing guru** per mata pelajaran dan kelas yang diampu.

```mermaid
erDiagram
    users ||--o| guru : "memiliki"
    users ||--o| siswa : "memiliki"
    guru ||--o{ kelas : "wali_kelas"
    kelas ||--o{ siswa : "berisi"
    guru ||--o{ pengampu_mapel : "mengampu"
    mata_pelajaran ||--o{ pengampu_mapel : "diajarkan"
    kelas ||--o{ pengampu_mapel : "diikuti"
    tahun_ajaran ||--o{ pengampu_mapel : "berlaku_pada"
    pengampu_mapel ||--o{ materi : "memiliki"
    pengampu_mapel ||--o{ tugas : "memiliki"
    pengampu_mapel ||--o{ kuis : "memiliki"
    tugas ||--o{ soal_tugas : "berisi"
    tugas ||--o{ pengumpulan_tugas : "dikumpulkan"
    siswa ||--o{ pengumpulan_tugas : "mengumpulkan"
    kuis ||--o{ soal_kuis : "berisi"
    kuis ||--o{ hasil_kuis : "menghasilkan"
    siswa ||--o{ hasil_kuis : "mengerjakan"
    siswa ||--o{ rekap_nilai : "memiliki"
    pengampu_mapel ||--o{ rekap_nilai : "direkap"
    rekap_nilai ||--o{ remedial : "memicu"

    users {
        int id_user PK
        string username
        string password
        enum role
    }
    guru {
        int id_guru PK
        int id_user FK
        string kode_guru
        string nama_guru
        string tugas_tambahan
    }
    kelas {
        int id_kelas PK
        string nama_kelas
        int id_wali_kelas FK
    }
    siswa {
        int id_siswa PK
        int id_user FK
        int id_kelas FK
        string nis
        string nama_siswa
    }
    mata_pelajaran {
        int id_mapel PK
        string nama_mapel
        int kkm_default
    }
    tahun_ajaran {
        int id_tahun_ajaran PK
        string tahun_ajaran "misal 2026/2027"
        enum semester "Ganjil / Genap"
        boolean is_active
    }
    pengampu_mapel {
        int id_pengampu PK
        int id_guru FK
        int id_mapel FK
        int id_kelas FK
        int id_tahun_ajaran FK
        int kkm "Fleksibel diatur guru"
    }
    materi {
        int id_materi PK
        int id_pengampu FK
        string judul
        text file_atau_teks
        datetime tanggal_upload
    }
    tugas {
        int id_tugas PK
        int id_pengampu FK
        string judul
        text deskripsi
        datetime deadline
    }
    soal_tugas {
        int id_soal_tugas PK
        int id_tugas FK
        text pertanyaan
    }
    pengumpulan_tugas {
        int id_pengumpulan PK
        int id_tugas FK
        int id_siswa FK
        string file_jawaban
        int nilai
        enum status
    }
    kuis {
        int id_kuis PK
        int id_pengampu FK
        string judul
        datetime tanggal
    }
    soal_kuis {
        int id_soal PK
        int id_kuis FK
        text pertanyaan
        string kunci_jawaban
    }
    hasil_kuis {
        int id_hasil PK
        int id_kuis FK
        int id_siswa FK
        int skor_otomatis
    }
    rekap_nilai {
        int id_rekap PK
        int id_siswa FK
        int id_pengampu FK
        int nilai_akhir
        enum status_tuntas
    }
    remedial {
        int id_remedial PK
        int id_rekap FK
        text tugas_remedial
        int nilai_remedial
        enum status
    }
```
