# Rancangan UML Sistem E-Learning SMA Taruna Gajah Mada Metro

Sesuai **Bab I Poin C.3** Proposal Skripsi, berikut adalah perancangan visual menggunakan **Unified Modeling Language (UML)** yang terdiri dari Use Case Diagram, Activity Diagram, Class Diagram, dan Sequence Diagram.

---

## 1. Use Case Diagram

```mermaid
flowchart LR
    Admin([Admin])
    Guru([Guru])
    WaliKelas([Wali Kelas])
    Siswa([Siswa])

    subgraph Sistem E-Learning SMA TGM Metro
        UC1(Login & Autentikasi)
        UC2(Kelola Data Master: Guru, Siswa, Kelas, Mapel, Tahun Ajaran)
        UC3(Pembagian Mengajar & Wali Kelas)
        UC4(Kelola Materi Pembelajaran)
        UC5(Kelola Tugas & Penilaian)
        UC6(Kelola Bank Soal & Kuis Online)
        UC7(Kelola Absensi H/S/I/A)
        UC8(Rekap Nilai, KKM & Ekspor Excel)
        UC9(Kelola Tugas & Nilai Remedial)
        UC10(Rekap Wali Kelas & Cetak Rapor)
        UC11(Baca/Unduh Materi)
        UC12(Upload Tugas)
        UC13(Kerjakan Kuis & Lihat Skor)
        UC14(Lihat Nilai, Rapor & Kumpul Remedial)
    end

    Admin --> UC1
    Admin --> UC2
    Admin --> UC3

    Guru --> UC1
    Guru --> UC4
    Guru --> UC5
    Guru --> UC6
    Guru --> UC7
    Guru --> UC8
    Guru --> UC9

    WaliKelas --> UC10

    Siswa --> UC1
    Siswa --> UC11
    Siswa --> UC12
    Siswa --> UC13
    Siswa --> UC14
```

---

## 2. Activity Diagram (Alur Pembelajaran, Penilaian & Remedial)

```mermaid
flowchart TD
    Start((Mulai)) --> Login[Login sesuai Role: Admin / Guru / Siswa]
    Login --> CekRole{Validasi Role?}

    CekRole -->|Admin| AdminMaster[Kelola Data Master: Guru, Siswa, Kelas, Mapel, Tahun Ajaran, Pembagian Mengajar]
    AdminMaster --> Selesai((Selesai))

    CekRole -->|Guru| PilihKelas[Pilih Kelas & Mata Pelajaran]
    PilihKelas --> AktivitasGuru[Unggah Materi, Buat Tugas, Buat Kuis, Isi Absensi]
    AktivitasGuru --> SiswaAkses[Siswa Akses Materi, Kumpul Tugas, Kerjakan Kuis]

    CekRole -->|Siswa| SiswaAkses
    SiswaAkses --> NilaiProses[Kuis Dinilai Otomatis & Guru Nilai Tugas + Input UTS/UAS]
    NilaiProses --> HitungRekap[Sistem Hitung Nilai Akhir Berbobot 25% x 4 Komponen]
    HitungRekap --> CekKKM{Nilai Akhir >= KKM?}

    CekKKM -->|Ya| Tuntas[Status: Tuntas]
    CekKKM -->|Tidak| Remedial[Status: Wajib Remedial -> Guru Beri Tugas Remedial]
    Remedial --> KumpulRem[Siswa Unggah Jawaban Remedial]
    KumpulRem --> NilaiRem[Guru Input Nilai Remedial -> Perbarui Nilai Akhir]

    Tuntas --> Rapor[Rekap Nilai, Cetak Rapor per Siswa & Ekspor Excel]
    NilaiRem --> Rapor
    Rapor --> Selesai
```

---

## 3. Class Diagram (OOP / Laravel Models)

```mermaid
classDiagram
    class User {
        +int id
        +string username
        +string password
        +enum role
    }
    class Guru {
        +int id
        +string kode_guru
        +string nama
        +string nip
    }
    class Siswa {
        +int id
        +string nis
        +string nama
        +enum jenis_kelamin
    }
    class Kelas {
        +int id
        +string nama_kelas
        +enum tingkat
        +int wali_kelas_id
    }
    class Mapel {
        +int id
        +string nama_mapel
        +int kkm
        +bool aktif_elearning
    }
    class TahunAjaran {
        +int id
        +string tahun
        +enum semester
        +bool is_active
    }
    class Pengajaran {
        +int id
        +int kkm
    }
    class Materi {
        +int id
        +int pertemuan
        +string judul
        +string file_path
        +string tautan
    }
    class Tugas {
        +int id
        +string judul
        +datetime batas_waktu
    }
    class Kuis {
        +int id
        +string judul
        +int durasi_menit
    }
    class Nilai {
        +int id
        +decimal nilai_tugas_luring
        +decimal nilai_uts
        +decimal nilai_uas
        +decimal nilai_akhir
    }
    class Remedial {
        +int id
        +text tugas_remedial
        +decimal nilai_remedial
        +enum status
    }

    User "1" --> "0..1" Guru
    User "1" --> "0..1" Siswa
    Guru "1" --> "0..1" Kelas : wali_kelas
    Kelas "1" --> "*" Siswa
    Guru "1" --> "*" Pengajaran
    Mapel "1" --> "*" Pengajaran
    Kelas "1" --> "*" Pengajaran
    TahunAjaran "1" --> "*" Pengajaran
    Pengajaran "1" --> "*" Materi
    Pengajaran "1" --> "*" Tugas
    Pengajaran "1" --> "*" Kuis
    Pengajaran "1" --> "*" Nilai
    Siswa "1" --> "*" Nilai
    Nilai "1" --> "*" Remedial
```

---

## 4. Sequence Diagram (Alur Penilaian Otomatis & Remedial)

```mermaid
sequenceDiagram
    actor Siswa
    participant Sistem as Sistem E-Learning (Laravel)
    participant DB as Database MySQL
    actor Guru

    Siswa->>Sistem: Submit Jawaban Kuis / Upload Tugas
    Sistem->>DB: Simpan jawaban & hitung skor kuis otomatis
    Guru->>Sistem: Input nilai tugas, UTS, UAS
    Sistem->>DB: Hitung Nilai Akhir & bandingkan dengan KKM
    alt Nilai Akhir >= KKM
        DB-->>Sistem: Status = Tuntas
    else Nilai Akhir < KKM
        DB-->>Sistem: Status = Remedial
        Guru->>Sistem: Kirim Tugas Remedial
        Siswa->>Sistem: Kerjakan & Submit Remedial
        Guru->>Sistem: Input Nilai Remedial
        Sistem->>DB: Perbarui Nilai Akhir otomatis
    end
    Guru->>Sistem: Ekspor Rekap Excel / Lihat Rapor Siswa
```
