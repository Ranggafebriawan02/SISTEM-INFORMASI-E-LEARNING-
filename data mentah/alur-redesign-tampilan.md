# Alur Redesign Tampilan SPADA TGM

Panduan kerja untuk merapikan tampilan aplikasi (Laravel + Blade + Tailwind) bersama agent di Antigravity.
Prinsip utamanya: **putuskan arah desain dulu, baru minta agent mengerjakan.** Agent yang diberi instruksi "buat lebih bagus" akan menghasilkan tampilan generik.

---

## Ringkasan Alur

| # | Tahap | Hasil | Perkiraan waktu |
|---|-------|-------|-----------------|
| 0 | Persiapan skill dan snapshot | Skill terpasang, git commit aman | 15 menit |
| 1 | Kumpulkan referensi | 2-3 screenshot referensi + catatan | 30 menit |
| 2 | Tetapkan identitas visual | Palet, font, radius, spacing | 30 menit |
| 3 | Tulis design system | File `.interface-design/system.md` | 15 menit |
| 4 | Audit halaman yang ada | Daftar masalah per halaman | 30 menit |
| 5 | Terapkan per halaman | Halaman baru satu per satu | per halaman |
| 6 | Uji dan finishing | Lolos checklist | per halaman |

---

## Tahap 0 - Persiapan

- [ ] Pasang skill: **Impeccable** dan **Interface Design** (cara pasang ada di percakapan sebelumnya).
- [ ] Jalankan `/impeccable init` sekali.
- [ ] Commit kondisi sekarang supaya mudah dikembalikan:
  ```bash
  git add -A
  git commit -m "snapshot sebelum redesign tampilan"
  git checkout -b redesign-tampilan
  ```
- [ ] Kerjakan di branch `redesign-tampilan`, bukan di `main`.

---

## Tahap 1 - Kumpulkan Referensi

Tujuannya bukan menyalin, tetapi menentukan **rasa** yang Anda inginkan. Ambil 2-3 referensi, simpan screenshot ke folder `rancangan tampilan/referensi/`.

### Referensi yang bisa dibuka

**1. Skuma - School Management Dashboard (studi kasus)**
https://medium.com/@sahidaldis.design/skuma-school-management-dashboard-dd4c4a51f877
Dirancang dari sudut pandang admin sekolah. Berguna untuk melihat cara menyusun data guru, siswa, dan kelas dalam satu dashboard, plus alasan di balik keputusan desainnya.

**2. Dribbble - koleksi "LMS Swipe File"**
https://dribbble.com/thefemidavids/collections/6299223-LMS-SWIpE-FILE
Kumpulan puluhan desain LMS, termasuk dashboard administrator dan dashboard siswa. Cocok untuk membandingkan banyak gaya sekaligus.

**3. Dribbble - tag "learning management system" (termasuk gaya bento)**
https://dribbble.com/ryanindraaaa/tags/learning-management-system
Berisi contoh dashboard e-learning bergaya bento (kartu dengan ukuran bervariasi), alternatif dari kartu statistik seragam yang Anda pakai sekarang.

> Catatan: saya hanya bisa membaca judul dan tag halaman-halaman ini, belum melihat gambarnya satu per satu. Pilih sendiri desain yang cocok dengan selera Anda, jangan hanya mengikuti urutan di daftar.

### Apa yang dicatat dari tiap referensi

Jangan hanya "bagus". Tulis hal yang spesifik:

- Bagaimana menu navigasi disusun (atas atau samping)?
- Bagaimana angka statistik ditampilkan (ukuran, warna, ikon)?
- Seberapa renggang jarak antar kartu?
- Warna apa yang dipakai untuk status (lengkap, peringatan, terlambat)?

Simpan catatan ini di `rancangan tampilan/referensi/catatan.md`.

---

## Tahap 2 - Tetapkan Identitas Visual

Isi tabel ini sebelum menyentuh kode.

| Elemen | Keputusan | Catatan |
|--------|-----------|---------|
| Warna utama | _(ambil dari logo: merah tua)_ | Pakai eyedropper di Figma atau coolors.co |
| Warna aksen | _(ambil dari logo: emas)_ | Pakai sedikit saja, untuk penanda penting |
| Latar | _(netral hangat, bukan abu kebiruan)_ | Contoh arah: putih gading, bukan slate |
| Warna status | hijau, kuning, merah | Tetap konvensional agar mudah dipahami |
| Font | Plus Jakarta Sans atau DM Sans | Google Fonts, pilih satu keluarga |
| Radius | 1 nilai untuk kartu, 1 untuk kontrol | Konsisten di semua halaman |
| Ikon | Lucide atau Heroicons | Pilih satu set saja |

Uji palet di **realtimecolors.com** dan buat skala warna Tailwind di **uicolors.app**.

Cek kontras: teks biasa minimal rasio 4.5:1 (alat: contrast-ratio.com).

---

## Tahap 3 - Tulis Design System

Buat file `.interface-design/system.md`. Template:

```markdown
# Design System SPADA TGM

## Warna
- primary: #______  (merah dari logo)
- accent:  #______  (emas dari logo)
- surface: #______
- text:    #______
- success / warning / danger: #______ / #______ / #______

## Tipografi
- Font: ______ (satu keluarga)
- Judul halaman: ___px / bold
- Judul kartu:   ___px / semibold
- Isi:           ___px / regular
- Keterangan:    ___px / regular

## Bentuk
- Radius kartu: ___
- Radius tombol dan input: ___
- Bayangan: satu level saja

## Spacing
- Jarak antar kartu: ___
- Padding kartu: ___

## Pola komponen
- Kartu statistik: ikon, angka, label (tanpa huruf kapital semua)
- Tombol utama / sekunder / teks
- Badge status
- Tabel: header, baris, aksi
- Peringatan dan keadaan kosong

## Larangan
- Banner berwarna polos besar di atas halaman
- Label huruf kapital semua
- Warna acak untuk angka statistik
- Lebih dari satu set ikon
```

---

## Tahap 4 - Audit Halaman yang Ada

Urutan audit mengikuti seberapa sering halaman dipakai:

1. Login
2. Dashboard Guru (dan sub-halaman: materi, tugas, absensi, rekap nilai)
3. Dashboard Siswa
4. Dashboard Admin

Prompt:

```
Gunakan skill impeccable.
Jalankan audit untuk halaman [NAMA HALAMAN] di [path file blade].
Nilai: hierarki teks, konsistensi spacing, kontras warna, tampilan di HP (375px),
navigasi, dan keadaan kosong.
Keluarkan daftar masalah berurutan dari yang paling berdampak.
Jangan ubah kode dulu.
```

Masalah yang sudah teridentifikasi di dashboard admin:

- [ ] Menu atas terpotong ("Pembagian Meng...")
- [ ] Kata "Ringkasan" muncul tiga kali
- [ ] Tiga lapis header bertumpuk sebelum isi
- [ ] Banner biru besar dan datar
- [ ] Angka statistik berwarna-warni tanpa makna
- [ ] Label huruf kapital semua
- [ ] Avatar menampilkan "A/"
- [ ] Hierarki teks lemah, tautan aksi terlihat seperti teks biasa
- [ ] Belum ada identitas sekolah (warna indigo bawaan Tailwind)

---

## Tahap 5 - Terapkan per Halaman

Kerjakan **satu halaman per sesi**. Jangan minta agent merombak semuanya sekaligus.

Prompt dasar:

```
Gunakan skill impeccable dan interface-design.
Baca .interface-design/system.md dan ikuti seluruhnya.
Rapikan halaman [NAMA HALAMAN] di [path file blade] mengikuti screenshot referensi terlampir.

Aturan:
- Jangan ubah logika PHP, nama variabel, route, atau @include.
- Hanya ubah markup Blade dan class Tailwind.
- Pertahankan semua fitur yang ada.
- Pakai komponen dan pola yang sudah tercatat di system.md.
- Setelah selesai, tambahkan pola baru yang muncul ke system.md.
```

Lampirkan: screenshot halaman sekarang, screenshot referensi, dan daftar masalah dari Tahap 4.

Untuk perbaikan kecil gunakan perintah Impeccable:

```
/impeccable polish halaman rekap nilai
/impeccable critique halaman absensi
```

---

## Tahap 6 - Uji dan Finishing

Checklist per halaman sebelum dianggap selesai:

**Tampilan**
- [ ] Dicek di zoom 100% (bukan 125% atau lebih)
- [ ] Hanya satu elemen yang menonjol per halaman
- [ ] Warna hanya dari palet di system.md
- [ ] Tidak ada teks yang terpotong atau meluber

**HP**
- [ ] Dicek di lebar 375px
- [ ] Tabel lebar bisa digeser, bukan memecah layout
- [ ] Tombol dan tautan mudah ditekan (minimal 44px)

**Aksesibilitas**
- [ ] Kontras teks memadai
- [ ] Fokus keyboard terlihat (tekan Tab)
- [ ] Gambar dan ikon punya label bila bermakna

**Fungsi**
- [ ] Semua form tetap tersimpan
- [ ] Semua filter dan tab tetap bekerja
- [ ] Tidak ada error di log Laravel

Setelah lolos: `git commit -m "redesign: [nama halaman]"`.

---

## Perbaikan Teknis yang Disarankan (di Luar Tampilan)

- [ ] Ganti `cdn.tailwindcss.com` dengan Tailwind yang di-build lewat Vite (CDN tidak untuk produksi).
- [ ] Pisahkan komponen berulang menjadi komponen Blade: `<x-card>`, `<x-button>`, `<x-badge>`, `<x-stat>`.
- [ ] Perbaiki aturan inisial avatar agar tidak menghasilkan "A/".
- [ ] Persingkat label menu agar tidak terpotong, atau kelompokkan ke dropdown.

---

## Alat Bantu

| Kebutuhan | Alat |
|-----------|------|
| Referensi tampilan | Dribbble, Behance, Awwwards |
| Palet dan kontras | realtimecolors.com, uicolors.app, contrast-ratio.com |
| Font | Google Fonts |
| Ikon | Lucide, Heroicons |
| Grafik | Chart.js, ApexCharts |
| Sketsa | Figma |
| Komponen berbasis Tailwind | Flowbite, daisyUI, Preline, Tabler |
| Audit dan polish | Skill Impeccable di Antigravity |
