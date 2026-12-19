<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Pengajaran;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $passwordGuru = Hash::make('guru123');

        // Tahun ajaran default (dibutuhkan form pengajaran)
        \App\Models\TahunAjaran::updateOrCreate(
            ['tahun' => '2026/2027', 'semester' => 'Ganjil'],
            ['is_active' => true]
        );

        // 1) 21 Mapel master sekolah (aktif_elearning hanya 5 mapel fokus sesuai batasan masalah)
        $mapelAktif = Mapel::ELEARNING_MAPELS;

        $mapelList = [
            'Pendidikan Agama Islam dan Budi Pekerti/PAI',
            'Pendidikan Pancasila dan Kewarganegaraan/PKN',
            'Bahasa Indonesia',
            'Matematika',
            'Matematika Tingkat Lanjut',
            'Informatika',
            'Fisika',
            'Kewirausahaan/KWU',
            'Kimia',
            'Ekonomi',
            'Biologi',
            'Sosiologi',
            'Sejarah',
            'Bahasa Inggris',
            'Bahasa Inggris Tingkat Lanjut',
            'Kesenian',
            'Geografi',
            'Pendidikan Anti Korupsi/PAK',
            'Bahasa Arab',
            'PJOK (Pendidikan Jasmani, Olahraga, dan Kesehatan)',
            'Teknik Sepeda Motor',
        ];

        $mapels = [];
        foreach ($mapelList as $namaMapel) {
            $mapels[$namaMapel] = Mapel::updateOrCreate(
                ['nama_mapel' => $namaMapel],
                [
                    'kkm' => 75,
                    'aktif_elearning' => in_array($namaMapel, $mapelAktif, true),
                ]
            );
        }

        // Alias untuk pencocokan nama mapel dari data guru
        $mapelAlias = [
            'PAI' => 'Pendidikan Agama Islam dan Budi Pekerti/PAI',
            'Pendidikan Agama Islam dan Budi Pekerti/PAI' => 'Pendidikan Agama Islam dan Budi Pekerti/PAI',
            'PKN' => 'Pendidikan Pancasila dan Kewarganegaraan/PKN',
            'Pendidikan Pancasila dan Kewarganegaraan/PKN' => 'Pendidikan Pancasila dan Kewarganegaraan/PKN',
            'Bahasa Indonesia' => 'Bahasa Indonesia',
            'Matematika' => 'Matematika',
            'Matematika Tingkat Lanjut' => 'Matematika Tingkat Lanjut',
            'Teknik Informatika' => 'Informatika',
            'Informatika' => 'Informatika',
            'Fisika' => 'Fisika',
            'Kewirausahaan/KWU' => 'Kewirausahaan/KWU',
            'KWU' => 'Kewirausahaan/KWU',
            'Kimia' => 'Kimia',
            'Ekonomi' => 'Ekonomi',
            'Biologi' => 'Biologi',
            'Sosiologi' => 'Sosiologi',
            'Sejarah' => 'Sejarah',
            'Bahasa Inggris' => 'Bahasa Inggris',
            'Bahasa Inggris Tingkat Lanjut' => 'Bahasa Inggris Tingkat Lanjut',
            'Kesenian' => 'Kesenian',
            'Geografi' => 'Geografi',
            'Pendidikan Anti Korupsi/PAK' => 'Pendidikan Anti Korupsi/PAK',
            'PAK' => 'Pendidikan Anti Korupsi/PAK',
            'Bahasa Arab' => 'Bahasa Arab',
            'PJOK' => 'PJOK (Pendidikan Jasmani, Olahraga, dan Kesehatan)',
            'PJOK (Pendidikan Jasmani, Olahraga, dan Kesehatan)' => 'PJOK (Pendidikan Jasmani, Olahraga, dan Kesehatan)',
            'Teknik Sepeda Motor' => 'Teknik Sepeda Motor',
        ];

        $resolveMapel = function (string $nama) use ($mapelAlias, $mapels): Mapel {
            $nama = trim($nama);
            $canonical = $mapelAlias[$nama] ?? $nama;
            if (!isset($mapels[$canonical])) {
                throw new \RuntimeException("Mapel tidak ditemukan: {$nama}");
            }
            return $mapels[$canonical];
        };

        // 2) 15 Kelas (wali_kelas_id diisi setelah guru dibuat)
        $kelasList = ['X.1','X.2','X.3','X.4','X.5','XI.1','XI.2','XI.3','XI.4','XI.5','XII.1','XII.2','XII.3','XII.4','XII.5'];
        $kelasModels = [];
        foreach ($kelasList as $namaKelas) {
            [$tingkat] = explode('.', $namaKelas);
            $kelasModels[$namaKelas] = Kelas::updateOrCreate(
                ['nama_kelas' => $namaKelas],
                ['tingkat' => $tingkat, 'wali_kelas_id' => null]
            );
        }

        // 3) Data Guru
        $guruData = [
            ['kode' => '1A', 'nama' => 'Zaenudin, M.Pd.I', 'mapel' => ['Pendidikan Agama Islam dan Budi Pekerti/PAI'], 'tugas_tambahan' => 'Kepala Sekolah', 'wali_kelas' => null],
            ['kode' => '2B', 'nama' => 'Lilik Toyibah, S.Pd', 'mapel' => ['Pendidikan Pancasila dan Kewarganegaraan/PKN'], 'tugas_tambahan' => 'Bendahara', 'wali_kelas' => null],
            ['kode' => '13B', 'nama' => 'Jayus Sutarmono, S.Pd.I', 'mapel' => ['PKN'], 'tugas_tambahan' => null, 'wali_kelas' => 'XI.4'],
            ['kode' => '3C', 'nama' => 'Dwi Wijayanti, S.Pd', 'mapel' => ['Bahasa Indonesia'], 'tugas_tambahan' => null, 'wali_kelas' => 'XII.1'],
            ['kode' => '4D', 'nama' => 'Nur Wahid, S.Pd', 'mapel' => ['Matematika'], 'tugas_tambahan' => 'Wakil Kurikulum', 'wali_kelas' => 'XII.2'],
            ['kode' => '11E+11L', 'nama' => 'Anisa Novianti, S.Pd', 'mapel' => ['Matematika Tingkat Lanjut', 'Teknik Informatika'], 'tugas_tambahan' => null, 'wali_kelas' => 'XI.1'],
            ['kode' => '10M', 'nama' => 'Ernawati, S.Pd', 'mapel' => ['Fisika'], 'tugas_tambahan' => null, 'wali_kelas' => 'XII.3'],
            ['kode' => '12J', 'nama' => 'Putri Nuramallia, S.Pd', 'mapel' => ['Kewirausahaan/KWU'], 'tugas_tambahan' => null, 'wali_kelas' => null],
            ['kode' => '19N', 'nama' => 'Raisha Fauziyah, S.Si', 'mapel' => ['Kimia'], 'tugas_tambahan' => null, 'wali_kelas' => 'XI.3'],
            ['kode' => '17J+17U', 'nama' => 'Surya Widiastuti, S.Pd', 'mapel' => ['Kewirausahaan/KWU', 'Ekonomi'], 'tugas_tambahan' => null, 'wali_kelas' => 'XII.5'],
            ['kode' => '14O', 'nama' => 'Bagus Yudha Prasetiya, S.Pd', 'mapel' => ['Biologi'], 'tugas_tambahan' => null, 'wali_kelas' => 'X.3'],
            ['kode' => '20S+20J', 'nama' => 'Panca Nova A., S.Sos', 'mapel' => ['Sosiologi', 'Kewirausahaan/KWU'], 'tugas_tambahan' => null, 'wali_kelas' => 'X.4'],
            ['kode' => '5F', 'nama' => 'Guntur Ferdian Yusuf, S.Pd', 'mapel' => ['Sejarah'], 'tugas_tambahan' => null, 'wali_kelas' => null],
            ['kode' => '6F+6G', 'nama' => 'Adi Prasetiyo, S.Pd', 'mapel' => ['Sejarah', 'Bahasa Inggris'], 'tugas_tambahan' => null, 'wali_kelas' => 'X.2'],
            ['kode' => '7G+7H', 'nama' => 'Nur Indah Tika Haswuri, S.Pd', 'mapel' => ['Bahasa Inggris', 'Bahasa Inggris Tingkat Lanjut'], 'tugas_tambahan' => null, 'wali_kelas' => 'XII.4'],
            ['kode' => '22I', 'nama' => 'Nia Asniati, S.Pd', 'mapel' => ['Kesenian'], 'tugas_tambahan' => 'Kepala Perpustakaan', 'wali_kelas' => null],
            ['kode' => '18T+18R', 'nama' => 'Dessy Wiliyawati, S.Pd', 'mapel' => ['Geografi', 'Pendidikan Anti Korupsi/PAK'], 'tugas_tambahan' => null, 'wali_kelas' => 'X.5'],
            ['kode' => '16Q+16A', 'nama' => 'Ridwan, M.Pd', 'mapel' => ['Bahasa Arab', 'Pendidikan Agama Islam dan Budi Pekerti/PAI'], 'tugas_tambahan' => 'Wakasis', 'wali_kelas' => 'X.1'],
            ['kode' => '9K', 'nama' => 'Chrystiana Andy P, S.Pd', 'mapel' => ['PJOK'], 'tugas_tambahan' => null, 'wali_kelas' => null],
            ['kode' => '21K+21R', 'nama' => 'Panggih Mulyanto, S.Pd', 'mapel' => ['PJOK', 'Pendidikan Anti Korupsi/PAK'], 'tugas_tambahan' => null, 'wali_kelas' => null],
            ['kode' => '15A', 'nama' => 'Chairuj Ariantono, S.Pd.I', 'mapel' => ['Pendidikan Agama Islam dan Budi Pekerti/PAI'], 'tugas_tambahan' => null, 'wali_kelas' => 'XI.5'],
            ['kode' => '25I+25R', 'nama' => 'Luthfi Sabrina', 'mapel' => ['Kesenian', 'Pendidikan Anti Korupsi/PAK', 'Pendidikan Pancasila dan Kewarganegaraan/PKN'], 'tugas_tambahan' => null, 'wali_kelas' => 'XI.2'],
            ['kode' => '24L', 'nama' => 'Fitra Setiawan, S.Kom', 'mapel' => ['Teknik Informatika'], 'tugas_tambahan' => null, 'wali_kelas' => null],
            ['kode' => '23P', 'nama' => 'Fahmi Kholirudin', 'mapel' => ['Teknik Sepeda Motor'], 'tugas_tambahan' => null, 'wali_kelas' => null],
        ];

        $guruModels = [];

        foreach ($guruData as $g) {
            $kode = $g['kode'];
            $username = $this->usernameFromName($g['nama']);
            $emailLocal = str_replace(['+', ' '], '', strtolower($kode));
            $email = $emailLocal . '@smatgm.sch.id';

            // cari user lama berdasarkan username kode (untuk migrasi data lama) atau email
            $user = User::where('username', $username)
                ->orWhere('email', $email)
                ->first();

            if ($user) {
                // pastikan username tidak bentrok dengan user lain
                $conflict = User::where('username', $username)->where('id', '!=', $user->id)->exists();
                $finalUsername = $conflict ? $username . '.' . strtolower(str_replace(['+', ' '], '', $kode)) : $username;
                $user->update([
                    'username' => $finalUsername,
                    'name' => $g['nama'],
                    'email' => $email,
                    'password' => $passwordGuru,
                    'role' => 'guru',
                ]);
            } else {
                $conflict = User::where('username', $username)->exists();
                $finalUsername = $conflict ? $username . '.' . strtolower(str_replace(['+', ' '], '', $kode)) : $username;
                $user = User::create([
                    'username' => $finalUsername,
                    'name' => $g['nama'],
                    'email' => $email,
                    'password' => $passwordGuru,
                    'role' => 'guru',
                ]);
            }

            $guru = Guru::updateOrCreate(
                ['kode_guru' => $kode],
                [
                    'user_id' => $user->id,
                    'nama' => $g['nama'],
                    'nip' => null,
                    'tugas_tambahan' => $g['tugas_tambahan'] ?: null,
                ]
            );

            $guruModels[$kode] = $guru;

            // 4) Pengajaran: hanya relasi guru-mapel aktif e-learning (kelas belum ditetapkan).
            //    Guru tetap dibuat sebagai pengguna/master, tetapi mapel di luar 5 fokus tidak dibuat pengajarannya.
            foreach ($g['mapel'] as $namaMapel) {
                $mapel = $resolveMapel($namaMapel);
                if (!$mapel->aktif_elearning) {
                    continue;
                }
                $existing = Pengajaran::where('guru_id', $guru->id)
                    ->where('mapel_id', $mapel->id)
                    ->whereNull('kelas_id')
                    ->whereNull('tahun_ajaran_id')
                    ->first();

                if ($existing) {
                    $existing->update(['kkm' => $mapel->kkm ?? 75]);
                } else {
                    Pengajaran::create([
                        'guru_id' => $guru->id,
                        'mapel_id' => $mapel->id,
                        'kelas_id' => null,
                        'tahun_ajaran_id' => null,
                        'kkm' => $mapel->kkm ?? 75,
                    ]);
                }
            }
        }

        // 5) Set wali kelas
        foreach ($guruData as $g) {
            if (!empty($g['wali_kelas'])) {
                $kelas = $kelasModels[$g['wali_kelas']] ?? null;
                $guru = $guruModels[$g['kode']] ?? null;
                if ($kelas && $guru) {
                    $kelas->update(['wali_kelas_id' => $guru->id]);
                }
            }
        }

        // Opsional: akun admin tetap ada agar sistem bisa dikelola
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin / Guru TIK',
                'email' => 'admin@smatgm.sch.id',
                'password' => Hash::make('123456'),
                'role' => 'admin',
            ]
        );

        // Import siswa dari file absen (data mentah)
        $this->call(SiswaAbsenSeeder::class);
    }

    private function usernameFromName(string $nama): string
    {
        $base = trim(explode(',', $nama)[0]); // buang gelar
        $base = strtolower($base);
        $base = preg_replace('/[^a-z0-9\s.]/', ' ', $base);
        $base = preg_replace('/\s+/', '.', trim($base));
        $base = trim($base, '.');
        $base = preg_replace('/\.+/', '.', $base);
        return $base ?: 'guru';
    }
}

