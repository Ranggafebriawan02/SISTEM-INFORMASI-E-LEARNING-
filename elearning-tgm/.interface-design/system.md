# Design System — SPADA SMA Taruna Gajah Mada (halaman Guru)

Sistem minimal. Token diambil dari yang sudah ada di `resources/views/layouts/app.blade.php`
(`.card`, `.btn-primary`, `.btn-ghost`, `.pill-nav`, gaya tabel & input global) — bukan palette baru.
Berlaku untuk Blade guru: `dashboard`, `beranda`, `absensi`, `rekap-nilai`.
Perubahan hanya pada class Tailwind di Blade; logika PHP/route tidak disentuh.

## Warna

| Token | Nilai Tailwind | Pemakaian |
|---|---|---|
| Primary | `indigo-600` (#4F46E5), hover `indigo-700` | Aksi utama, pill aktif, avatar, banner atas |
| Primary tint | `indigo-50` bg, `indigo-700` teks, `indigo-200` border | Penanda konteks (kelas/mapel), badge KKM |
| Surface | `white` | Kartu, panel, input |
| Page bg | `#F5F6FA` (hanya di layout) | Latar halaman |
| Border kartu | `slate-200` | `border` kartu/header tabel/footer |
| Border input | `slate-300` | Semua input/select/textarea |
| Teks utama | `slate-900` judul, `slate-800` isi | Judul kartu, nama siswa |
| Teks sekunder | `slate-500` | Meta, helper, label kecil |
| Teks muted | `slate-400` | Placeholder nilai kosong saja |
| Sukses | `emerald-700` / `emerald-50` / `emerald-200` (dot `emerald-500`) | Sudah dinilai, Tuntas, tersimpan |
| Peringatan | `amber-700`–`800` / `amber-50` / `amber-200` | Belum dinilai, belum lengkap, alert |
| Bahaya | `red-600`–`700` / `red-50` / `red-200` (dot `red-500`) | Di bawah KKM, Remedial, error |
| Netral | `slate-500` / `slate-100` / `slate-200` | Hitungan, "belum ada nilai" |

Aturan: indigo hanya untuk aksi utama, status aktif, dan penanda konteks — bukan angka statistik dekoratif.
Tidak ada gradient, tidak ada warna arbitrary `bg-[#...]` di halaman guru, tidak ada `shadow` selain `shadow-sm` pada kartu.

## Radius

| Token | Nilai | Pemakaian |
|---|---|---|
| `rounded-xl` (12px) | Kartu `.card`, alert/flash berdiri sendiri | Satu-satunya radius kartu/panel |
| `rounded-lg` (8px) | Tombol, input, select, callout di dalam kartu, baris isi | Semua kontrol |
| `rounded-full` | Badge status & pill-nav saja | `px-2.5 py-0.5 text-xs font-semibold` + pasangan tint di atas |

Dilarang: `rounded` polos, `rounded-md`, `rounded-2xl` ke atas di halaman guru.

## Tipografi

Font hanya **Inter** (dari layout). Skala tetap:

| Peran | Class |
|---|---|
| Judul halaman | `text-2xl sm:text-3xl font-bold text-white` (di layout) |
| Konteks aktif (kelas • mapel) | `text-xl sm:text-2xl font-bold text-indigo-900` |
| Judul kartu | `text-base font-bold text-slate-900` |
| Label seksi/eyebrow | `text-xs font-semibold uppercase tracking-wide text-slate-500` |
| Isi / tabel / kontrol | `text-sm` (judul nama: `font-semibold`) |
| Meta, helper, footnote, badge | `text-xs text-slate-500` (badge: `font-semibold`) |
| Angka statistik | `text-3xl font-bold text-slate-900` |
| Angka di tabel | selalu `tabular-nums` |

Dilarang: `text-[11px]` dan arbitrary font-size lain, `font-extrabold`/`font-black`.
Weight hanya 400/500/600/700.

## Spacing

Skala 4px Tailwind saja (termasuk `py-3.5`, `gap-x-4`).

| Peran | Nilai |
|---|---|
| Jarak antar-seksi halaman | `space-y-5` (dari `main` di layout) |
| Grid kartu | `gap-4` |
| Padding kartu isi | `p-5` |
| Header/footer kartu tabel | `px-4 py-4`-setara: `p-4` |
| Sel tabel | header & isi `px-4 py-3`; baris editable padat `px-3 py-2.5` hanya bila ada kolom sticky (rekap) |
| Baris isi (list) | `p-3`, gap antar-item `space-y-3` |
| Inline (label+kontrol, badge) | `gap-2` |

## Komponen (pakai ulang dari layout, jangan tulis ulang)

| Komponen | Class |
|---|---|
| Kartu/panel | `.card` — jangan `bg-white rounded-xl border shadow-sm` manual |
| Tombol utama (≥44px) | `.btn-primary` |
| Tombol utama di dalam tabel (36px) | `.btn-primary.btn-sm` |
| Tombol sekunder | `.btn-ghost` |
| Tombol destruktif | `.btn-danger-ghost` |
| Sub-navigasi | `.pill-nav` + `.pill-nav-active` / `.pill-nav-idle` |
| Input di luar tabel | gaya global layout: `min-h-[44px]`, border `slate-300`, `rounded-lg`, `text-sm`, focus outline/indigo |
| Input di dalam sel tabel | `min-h-[36px] border border-slate-300 rounded-lg px-3 text-sm bg-white` (+ focus ring indigo hanya di rekap, karena selector global mengecualikan `td *`) |
| Tabel | andalkan gaya global `main table/th/td` (header `slate-50`, `text-xs uppercase slate-500`); class lokal hanya untuk sticky/alignment |
| Keadaan kosong tabel | `px-4 py-10 text-center text-slate-500` di semua halaman guru |
| Alert berdiri sendiri | `rounded-xl border p-5 text-sm` + pasangan tint warna; callout menyatu di kartu `rounded-lg px-3 py-2 text-xs` |

## Larangan (impeccable)

- Gradient apa pun, glassmorphism, `shadow-lg` pada kartu (kecuali dropdown di layout).
- Tombol custom per halaman (`bg-slate-700`, indigo manual) bila `.btn-primary` cukup.
- Badge tanpa border atau campuran shade `*-100` vs `*-50`: selalu pasangan bg-50 + border-200 + teks-700.
- Kontrol di luar tabel di bawah 44px; di dalam tabel di bawah 36px.
