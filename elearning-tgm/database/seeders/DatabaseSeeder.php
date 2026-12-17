<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('123456');

        // 1. Admin / Guru TIK
        DB::table('users')->insert([
            'username' => 'admin',
            'name' => 'Misgianto T. / Guru TIK',
            'email' => 'admin@smatgm.sch.id',
            'password' => $password,
            'role' => 'admin',
        ]);

        // 2. 5 Mata Pelajaran Fokus (Bab I Proposal Skripsi)
        $mapels = [
            ['nama_mapel' => 'Bahasa Indonesia', 'kkm_default' => 75],
            ['nama_mapel' => 'Bahasa Inggris', 'kkm_default' => 75],
            ['nama_mapel' => 'Matematika', 'kkm_default' => 75],
            ['nama_mapel' => 'Kimia', 'kkm_default' => 75],
            ['nama_mapel' => 'Informatika', 'kkm_default' => 75],
        ];
        DB::table('mata_pelajaran')->insert($mapels);

        // 3. Data 24 Guru (Sesuai Data Wawancara SMA Taruna Gajah Mada Metro)
        $gurusData = [
            ['1A', 'Zaenudin, M.Pd.I', 'Kepsek'],
            ['2B', 'Lilik Toyibah, S.Pd', 'Bendahara'],
            ['13B', 'Jayus Sutarmono, S.Pd.I', 'Wali Kelas XI.4'],
            ['3C', 'Dwi Wijayanti, S.Pd', 'Wali Kelas XII.1'],
            ['4D', 'Nur Wahid, S.Pd', 'Wali Kelas XII.2 / Wakur'],
            ['11E', 'Anisa Novianti, S.Pd', 'Wali Kelas XI.1'],
            ['10M', 'Ernawati, S.Pd', 'Wali Kelas XII.3'],
            ['12J', 'Putri Nuramallia, S.Pd', null],
            ['19N', 'Raisha Fauziyah, S.Si', 'Wali Kelas XI.3'],
            ['17J', 'Surya Widiastuti, S.Pd', 'Wali Kelas XII.5'],
            ['14O', 'Bagus Yudha Prasetiya, S.Pd', 'Wali Kelas X.3'],
            ['20S', 'Panca Nova A., S.Sos', 'Wali Kelas X.4'],
            ['5F', 'Guntur Ferdian Yusuf, S.Pd', null],
            ['6F', 'Adi Prasetiyo, S.Pd', 'Wali Kelas X.2'],
            ['7G', 'Nur Indah Tika Haswuri, S.Pd', 'Wali Kelas XII.4'],
            ['22I', 'Nia Asniati, S.Pd', null],
            ['18T', 'Dessy Wiliyawati, S.Pd', 'Wali Kelas X.5'],
            ['16Q', 'Ridwan, M.Pd', 'Wakasis'],
            ['9K', 'Chrystiana Andy P, S.Pd', null],
            ['21K', 'Panggih Mulyanto, S.Pd', null],
            ['15A', 'Chairul Ariantono, S.Pd.I', 'Wali Kelas XI.5'],
            ['25I', 'Luthfi Sabrina', 'Wali Kelas XI.2'],
            ['24L', 'Fitra Setiawan, S.Kom', null],
            ['23P', 'Fahmi Khoirudin', null],
        ];

        $guruMap = [];
        $usernameMapel = [
            '3C' => 'guru bahasa indonesia',
            '7G' => 'guru bahasa inggris',
            '4D' => 'guru matematika',
            '19N' => 'guru kimia',
            '11E' => 'guru informatika',
        ];

        foreach ($gurusData as $g) {
            $uId = DB::table('users')->insertGetId([
                'username' => $usernameMapel[$g[0]] ?? $g[0],
                'name' => $g[1],
                'email' => strtolower($g[0]) . '@smatgm.sch.id',
                'password' => $password,
                'role' => 'guru',
            ]);
            $guruMap[$g[0]] = DB::table('guru')->insertGetId([
                'id_user' => $uId,
                'kode_guru' => $g[0],
                'nama_guru' => $g[1],
                'tugas_tambahan' => $g[2],
            ]);
        }

        // 4. Tahun Ajaran & Semester (Ganjil / Genap)
        $taGanjil = DB::table('tahun_ajaran')->insertGetId([
            'tahun_ajaran' => '2026/2027',
            'semester' => 'Ganjil',
            'is_active' => true,
        ]);
        DB::table('tahun_ajaran')->insert([
            'tahun_ajaran' => '2026/2027',
            'semester' => 'Genap',
            'is_active' => false,
        ]);

        // 5. Kelas (X, XI, XII)
        $kelasX1 = DB::table('kelas')->insertGetId(['nama_kelas' => 'X.1', 'id_wali_kelas' => $guruMap['16Q']]);
        $kelasXI1 = DB::table('kelas')->insertGetId(['nama_kelas' => 'XI.1', 'id_wali_kelas' => $guruMap['11E']]);
        $kelasXII1 = DB::table('kelas')->insertGetId(['nama_kelas' => 'XII.1', 'id_wali_kelas' => $guruMap['3C']]);

        // 6. Pengampu 5 Mapel Fokus di Kelas XI.1 (Semester Ganjil 2026/2027)
        $pBindo = DB::table('pengampu_mapel')->insertGetId(['id_guru' => $guruMap['3C'], 'id_mapel' => 1, 'id_kelas' => $kelasXI1, 'id_tahun_ajaran' => $taGanjil, 'kkm' => 75]);
        $pBing = DB::table('pengampu_mapel')->insertGetId(['id_guru' => $guruMap['7G'], 'id_mapel' => 2, 'id_kelas' => $kelasXI1, 'id_tahun_ajaran' => $taGanjil, 'kkm' => 75]);
        $pMtk = DB::table('pengampu_mapel')->insertGetId(['id_guru' => $guruMap['4D'], 'id_mapel' => 3, 'id_kelas' => $kelasXI1, 'id_tahun_ajaran' => $taGanjil, 'kkm' => 75]);
        $pKimia = DB::table('pengampu_mapel')->insertGetId(['id_guru' => $guruMap['19N'], 'id_mapel' => 4, 'id_kelas' => $kelasXI1, 'id_tahun_ajaran' => $taGanjil, 'kkm' => 75]);
        $pInfo = DB::table('pengampu_mapel')->insertGetId(['id_guru' => $guruMap['11E'], 'id_mapel' => 5, 'id_kelas' => $kelasXI1, 'id_tahun_ajaran' => $taGanjil, 'kkm' => 75]);

        // 6. Data Siswa Contoh Kelas XI.1
        $siswasData = [
            ['2024001', 'Ahmad Fauzi', 88, 86, 'siswa1'],
            ['2024002', 'Budi Santoso', 66, 70, 'siswa'],
            ['2024003', 'Citra Lestari', 92, 90, 'siswa3'],
            ['2024004', 'Dewi Anggraini', 74, 72, 'siswa4'],
        ];

        $siswaIds = [];
        foreach ($siswasData as $s) {
            $uId = DB::table('users')->insertGetId([
                'username' => $s[4],
                'name' => $s[1],
                'email' => $s[0] . '@siswa.smatgm.sch.id',
                'password' => $password,
                'role' => 'siswa',
            ]);
            $sId = DB::table('siswa')->insertGetId([
                'id_user' => $uId,
                'id_kelas' => $kelasXI1,
                'nis' => $s[0],
                'nama_siswa' => $s[1],
            ]);
            $siswaIds[] = ['id' => $sId, 'tugas' => $s[2], 'kuis' => $s[3]];
        }

        // 7. Materi Pembelajaran & Progres Literasi
        $mMtk = DB::table('materi')->insertGetId([
            'id_pengampu' => $pMtk,
            'judul' => 'Bab 1: Persamaan dan Fungsi Kuadrat',
            'file_atau_teks' => "Persamaan kuadrat adalah persamaan polinomial berorde dua dengan bentuk umum ax² + bx + c = 0 (a ≠ 0).\n\nCara penyelesaian:\n1. Pemfaktoran\n2. Melengkapkan kuadrat sempurna\n3. Rumus ABC: x = (-b ± √(b² - 4ac)) / 2a.",
        ]);
        DB::table('materi')->insert([
            'id_pengampu' => $pInfo,
            'judul' => 'Pengenalan Basis Data Relasional & Normalisasi',
            'file_atau_teks' => "Basis data relasional menyimpan data dalam tabel-tabel yang saling terhubung melalui Primary Key dan Foreign Key. Normalisasi 1NF-3NF mencegah duplikasi data.",
        ]);
        DB::table('materi')->insert([
            'id_pengampu' => $pBindo,
            'judul' => 'Teks Prosedur Kompleks',
            'file_atau_teks' => "Teks prosedur berisi langkah-langkah sistematis untuk melakukan atau membuat sesuatu. Strukturnya meliputi tujuan, material, dan langkah-langkah.",
        ]);

        // Tandai siswa pertama sudah membaca materi Matematika
        DB::table('progres_materi')->insert([
            'id_materi' => $mMtk,
            'id_siswa' => $siswaIds[0]['id'],
            'status_baca' => 'sudah',
            'waktu_baca' => now(),
        ]);

        // 8. Tugas & Pengumpulan Tugas
        $tMtk = DB::table('tugas')->insertGetId([
            'id_pengampu' => $pMtk,
            'judul' => 'Latihan Soal Persamaan Kuadrat',
            'deskripsi' => 'Kerjakan 5 soal persamaan kuadrat di buku tulis lalu unggah foto/PDF hasil pekerjaan.',
            'deadline' => now()->addDays(7),
        ]);

        // Soal-soal tugas (diisi guru, tampil bernomor pada halaman siswa)
        DB::table('soal_tugas')->insert([
            ['id_tugas' => $tMtk, 'pertanyaan' => 'Tentukan akar-akar dari persamaan x² - 5x + 6 = 0 dengan cara pemfaktoran.'],
            ['id_tugas' => $tMtk, 'pertanyaan' => 'Selesaikan persamaan 2x² + 4x - 6 = 0 menggunakan rumus ABC.'],
            ['id_tugas' => $tMtk, 'pertanyaan' => 'Hitung nilai diskriminan dari x² + 2x + 5 = 0, lalu tentukan jenis akar-akarnya.'],
        ]);

        foreach ($siswaIds as $s) {
            DB::table('pengumpulan_tugas')->insert([
                'id_tugas' => $tMtk,
                'id_siswa' => $s['id'],
                'file_jawaban' => 'contoh_jawaban_siswa.pdf',
                'nilai' => $s['tugas'],
                'status' => 'dinilai',
            ]);
        }

        // 9. Kuis Online & Soal Pilihan Ganda
        $kMtk = DB::table('kuis')->insertGetId([
            'id_pengampu' => $pMtk,
            'judul' => 'Kuis Harian: Akar Persamaan Kuadrat',
            'tanggal' => now(),
        ]);

        DB::table('soal_kuis')->insert([
            [
                'id_kuis' => $kMtk,
                'pertanyaan' => 'Bentuk umum persamaan kuadrat adalah...',
                'opsi_a' => 'ax + b = 0',
                'opsi_b' => 'ax² + bx + c = 0',
                'opsi_c' => 'ax³ + bx = 0',
                'opsi_d' => 'a + b = c',
                'kunci_jawaban' => 'B',
            ],
            [
                'id_kuis' => $kMtk,
                'pertanyaan' => 'Akar-akar dari x² - 5x + 6 = 0 adalah...',
                'opsi_a' => '2 dan 3',
                'opsi_b' => '-2 dan -3',
                'opsi_c' => '1 dan 6',
                'opsi_d' => '-1 dan 6',
                'kunci_jawaban' => 'A',
            ],
            [
                'id_kuis' => $kMtk,
                'pertanyaan' => 'Nilai diskriminan (D) dirumuskan sebagai...',
                'opsi_a' => 'b² + 4ac',
                'opsi_b' => 'b² - 4ac',
                'opsi_c' => '4ac - b²',
                'opsi_d' => '2a + b',
                'kunci_jawaban' => 'B',
            ],
        ]);

        // 10. Hasil Kuis, Rekap Nilai & Remedial Otomatis
        foreach ($siswaIds as $idx => $s) {
            // Biarkan siswa ke-2 (Budi Santoso) belum mengerjakan kuis agar bisa diuji coba.
            $sudahKuis = $idx !== 1;
            if ($sudahKuis) {
                DB::table('hasil_kuis')->insert([
                    'id_kuis' => $kMtk,
                    'id_siswa' => $s['id'],
                    'skor_otomatis' => $s['kuis'],
                ]);
            }

            // Sama dengan rumus hitungUlangRekap(): jika belum ada nilai kuis, nilai akhir = rata-rata tugas.
            $rataKuis = $sudahKuis ? $s['kuis'] : 0;
            $akhir = $sudahKuis ? round(($s['tugas'] + $s['kuis']) / 2, 2) : round((float) $s['tugas'], 2);
            $status = $akhir >= 75 ? 'tuntas' : 'wajib_remedial';

            $rekapId = DB::table('rekap_nilai')->insertGetId([
                'id_siswa' => $s['id'],
                'id_pengampu' => $pMtk,
                'rata_tugas' => $s['tugas'],
                'rata_kuis' => $rataKuis,
                'nilai_akhir' => $akhir,
                'status_tuntas' => $status,
            ]);

            if ($status === 'wajib_remedial') {
                DB::table('remedial')->insert([
                    'id_rekap' => $rekapId,
                    'tugas_remedial' => 'Kerjakan ulang soal latihan Persamaan Kuadrat dengan langkah penyelesaian lengkap.',
                    'status' => 'ditugaskan',
                ]);
            }
        }

        // 11. Jalankan Seeder Data Siswa Asli (Kelas X.1-X.5, XI.1-XI.5, XII.1-XII.5)
        $this->call(SiswaSeeder::class);
    }
}
