# Rancangan UML Sistem E-Learning SMA Taruna Gajah Mada Metro

Sesuai **Bab I Poin C.3** Proposal Skripsi, berikut adalah perancangan visual menggunakan **Unified Modeling Language (UML)** yang terdiri dari Use Case Diagram, Class Diagram, dan Sequence Diagram.

---

## 1. Use Case Diagram

```mermaid
flowchart LR
    Admin([Admin / Guru TIK])
    Guru([Guru])
    Siswa([Siswa])

    subgraph Sistem E-Learning SMA TGM Metro
        UC1(Login & Autentikasi)
        UC2(Kelola Data Master: Guru, Siswa, Kelas, Mapel)
        UC3(Kelola Materi & Pantau Literasi)
        UC4(Kelola Tugas & Penilaian)
        UC5(Kelola Kuis Online)
        UC6(Atur KKM Fleksibel & Rekap Nilai Otomatis)
        UC7(Kelola Tugas & Nilai Remedial)
        UC8(Ekspor Rekap Nilai Rapor Excel/PDF)
        UC9(Baca/Unduh Materi)
        UC10(Upload Tugas)
        UC11(Kerjakan Kuis & Lihat Skor)
        UC12(Kerjakan Tugas Remedial)
    end

    Admin --> UC1
    Admin --> UC2

    Guru --> UC1
    Guru --> UC3
    Guru --> UC4
    Guru --> UC5
    Guru --> UC6
    Guru --> UC7
    Guru --> UC8

    Siswa --> UC1
    Siswa --> UC9
    Siswa --> UC10
    Siswa --> UC11
    Siswa --> UC12
```

---

## 2. Class Diagram (OOP / Laravel Models)

```mermaid
classDiagram
    class User {
        +int id_user
        +string username
        +string password
        +enum role
        +login()
        +logout()
    }
    class Guru {
        +int id_guru
        +string kode_guru
        +string nama_guru
        +string tugas_tambahan
        +aturKKM()
        +eksporNilai()
    }
    class Siswa {
        +int id_siswa
        +string nis
        +string nama_siswa
        +bacaMateri()
        +kumpulTugas()
        +kerjakanKuis()
    }
    class PengampuMapel {
        +int id_pengampu
        +int kkm
        +hitungRekapNilai()
    }
    class Materi {
        +int id_materi
        +string judul
        +text file_atau_teks
        +tandaiSudahBaca()
    }
    class Tugas {
        +int id_tugas
        +string judul
        +datetime deadline
        +nilaiTugas()
    }
    class Kuis {
        +int id_kuis
        +string judul
        +hitungSkorOtomatis()
    }
    class RekapNilai {
        +int id_rekap
        +decimal nilai_akhir
        +enum status_tuntas
        +cekStatusKKM()
    }

    User "1" --> "0..1" Guru
    User "1" --> "0..1" Siswa
    Guru "1" --> "*" PengampuMapel
    PengampuMapel "1" --> "*" Materi
    PengampuMapel "1" --> "*" Tugas
    PengampuMapel "1" --> "*" Kuis
    PengampuMapel "1" --> "*" RekapNilai
    Siswa "1" --> "*" RekapNilai
```

---

## 3. Sequence Diagram (Alur Penilaian Otomatis & Remedial)

```mermaid
sequenceDiagram
    actor Siswa
    participant Sistem as Sistem E-Learning (Laravel)
    participant DB as Database MySQL
    actor Guru

    Siswa->>Sistem: Submit Jawaban Kuis / Upload Tugas
    Sistem->>DB: Simpan jawaban & hitung skor kuis otomatis
    Guru->>Sistem: Input nilai tugas siswa
    Guru->>Sistem: Atur KKM Fleksibel (misal: 75)
    Sistem->>DB: Hitung Nilai Akhir & bandingkan dengan KKM
    alt Nilai Akhir >= KKM
        DB-->>Sistem: Status = Tuntas
    else Nilai Akhir < KKM
        DB-->>Sistem: Status = Wajib Remedial
        Guru->>Sistem: Kirim Tugas Remedial
        Siswa->>Sistem: Kerjakan & Submit Remedial
        Guru->>Sistem: Input Nilai Remedial
        Sistem->>DB: Perbarui Rekap Nilai Otomatis
    end
    Guru->>Sistem: Ekspor Rekap Nilai Rapor (Excel/PDF)
```
