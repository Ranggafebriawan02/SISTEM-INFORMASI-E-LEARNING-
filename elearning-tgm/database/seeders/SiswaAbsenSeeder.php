<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiswaAbsenSeeder extends Seeder
{
    public function run(): void
    {
        $base = dirname(base_path()) . DIRECTORY_SEPARATOR . 'data mentah';
        $files = [
            $base . DIRECTORY_SEPARATOR . 'ABSEN MURID X.csv',
            $base . DIRECTORY_SEPARATOR . 'ABSEN MURID XI.csv',
            $base . DIRECTORY_SEPARATOR . 'ABSEN MURID XII.csv',
        ];

        $password = Hash::make('123456');

        foreach ($files as $file) {
            if (!file_exists($file)) {
                $this->command?->warn("File absen tidak ditemukan: {$file}");
                continue;
            }
            $this->importFile($file, $password);
        }
    }

    private function importFile(string $file, string $password): void
    {
        $lines = file($file, FILE_IGNORE_NEW_LINES);
        $currentKelas = null;
        $inTable = false;
        $seq = 0;

        foreach ($lines as $line) {
            $cols = str_getcsv($line);
            $c0 = trim($cols[0] ?? '');

            if (preg_match('/^Kelas/i', $c0)) {
                $currentKelas = $this->normClass($line);
                $inTable = false;
                $seq = 0;
                continue;
            }
            if (preg_match('/^No\s*,?\s*NIS/i', $line) || (stripos($c0, 'No') === 0 && stripos($line, 'Nama') !== false)) {
                $inTable = true;
                continue;
            }
            if (!$inTable || !$currentKelas) continue;

            $no = trim($cols[0] ?? '');
            $nisRaw = trim($cols[1] ?? '');
            $nama = trim($cols[2] ?? '');
            $jk = strtoupper(trim($cols[3] ?? ''));
            if (!preg_match('/^\d+$/', $no)) continue;
            if ($nama === '' || !in_array($jk, ['L', 'P'], true)) continue;
            $seq++;

            $kelas = Kelas::where('nama_kelas', $currentKelas)->first();
            if (!$kelas) continue;

            $nis = $nisRaw !== '' ? $nisRaw : ('S' . $this->kelasCode($currentKelas) . '-' . str_pad((string) $seq, 2, '0', STR_PAD_LEFT));
            $username = $this->usernameFromName($nama);

            $existingSiswa = Siswa::where('nama', $nama)->where('kelas_id', $kelas->id)->first();
            if ($existingSiswa) {
                $user = User::find($existingSiswa->user_id);
                if ($user) {
                    $desired = $username;
                    if (User::where('username', $desired)->where('id', '!=', $user->id)->exists()) {
                        $desired = $username . '.' . strtolower($this->kelasCode($currentKelas));
                    }
                    if (User::where('username', $desired)->where('id', '!=', $user->id)->exists()) {
                        $desired = $username . '.' . strtolower($this->kelasCode($currentKelas)) . $seq;
                    }
                    $user->update(['username' => $desired, 'name' => $nama, 'role' => 'siswa']);
                }
                $existingSiswa->update(['nis' => $existingSiswa->nis ?: $nis, 'jenis_kelamin' => $jk]);
                continue;
            }

            $baseUsername = $username;
            $finalUsername = $username;
            $n = 2;
            while (User::where('username', $finalUsername)->exists()) {
                $finalUsername = $baseUsername . '.' . strtolower($this->kelasCode($currentKelas));
                if (User::where('username', $finalUsername)->exists()) {
                    $finalUsername = $baseUsername . '.' . strtolower($this->kelasCode($currentKelas)) . $n;
                }
                $n++;
                if ($n > 50) { $finalUsername = $baseUsername . '.' . $nis; break; }
            }

            $finalNis = $nis;
            $nN = 1;
            while (Siswa::where('nis', $finalNis)->exists()) {
                $nN++;
                $finalNis = $nis . '-' . $nN;
            }

            $email = strtolower(str_replace(['.', ' ', '-'], '', $finalNis)) . '@siswa.smatgm.sch.id';
            $baseEmail = $email;
            $en = 1;
            while (User::where('email', $email)->exists()) { $en++; $email = $en . $baseEmail; }

            $user = User::create([
                'username' => $finalUsername,
                'name' => $nama,
                'email' => $email,
                'password' => $password,
                'role' => 'siswa',
            ]);
            Siswa::create([
                'user_id' => $user->id,
                'kelas_id' => $kelas->id,
                'nis' => $finalNis,
                'nama' => $nama,
                'jenis_kelamin' => $jk,
            ]);
        }
    }

    private function normClass(string $s): ?string
    {
        if (preg_match('/(XII|XI|X)\s*\.?\s*(\d+)/i', $s, $m)) {
            return strtoupper($m[1]) . '.' . $m[2];
        }
        return null;
    }

    private function usernameFromName(string $nama): string
    {
        $base = strtolower(trim($nama));
        $base = preg_replace('/[^a-z0-9\s.]/', ' ', $base);
        $base = preg_replace('/\s+/', '.', trim($base));
        $base = trim($base, '.');
        $base = preg_replace('/\.+/', '.', $base);
        return $base ?: 'siswa';
    }

    private function kelasCode(string $namaKelas): string
    {
        return str_replace('.', '', $namaKelas);
    }
}
