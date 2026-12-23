<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Pengajaran;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $tabRequest = $request->query('tab', 'ringkasan');

        // Tab utama untuk navbar layout + sub-tab untuk konten.
        // 'tahun' berada di bawah Ringkasan, 'users' berada di bawah Pengaturan.
        $tabMap = [
            'ringkasan' => 'ringkasan',
            'tahun' => 'ringkasan',
            'guru' => 'guru',
            'siswa' => 'siswa',
            'kelas' => 'kelas',
            'mapel' => 'mapel',
            'pengajaran' => 'pengajaran',
            'pengaturan' => 'pengaturan',
            'users' => 'pengaturan',
        ];
        $tab = $tabMap[$tabRequest] ?? 'ringkasan';
        $subtab = match ($tabRequest) {
            'tahun' => 'tahun',
            'users' => 'users',
            'pengaturan' => 'profil',
            default => $tab,
        };

        $q = trim((string) $request->query('q', ''));
        $filterKelasId = $request->query('kelas_id');
        $qUser = trim((string) $request->query('q', ''));

        $siswas = $this->siswaTerfilter($q, $filterKelasId);

        // Peta guru_id => daftar mapel yang diampu guru sesuai daftar pengajaran.
        // Di form, nama mapel guru terpilih langsung ditampilkan (bukan dropdown);
        // mapel di luar 5 fokus tetap ditampilkan sebagai teks keterangan.
        $mapelPerGuru = Pengajaran::with('mapel')
            ->get(['guru_id', 'mapel_id'])
            ->groupBy('guru_id')
            ->map(fn ($rows) => $rows
                ->map(fn ($p) => [
                    'id' => (int) $p->mapel_id,
                    'nama' => $p->mapel?->nama_mapel,
                    'aktif' => (bool) $p->mapel?->aktif_elearning,
                ])
                ->unique('id')
                ->values()
                ->all())
            ->toArray();

        // Cadangan untuk guru yang belum memiliki daftar mapel sama sekali:
        // semua mapel aktif ditawarkan sebagai pilihan.
        $mapelAktifList = Mapel::aktifElearning()
            ->orderBy('id')
            ->get(['id', 'nama_mapel'])
            ->map(fn ($m) => ['id' => (int) $m->id, 'nama' => $m->nama_mapel, 'aktif' => true])
            ->all();

        return view('admin.dashboard', [
            'tab' => $tab,
            'subtab' => $subtab,
            'totalGuru' => Guru::count(),
            'totalSiswa' => Siswa::count(),
            'totalKelas' => Kelas::count(),
            'totalMapel' => Mapel::count(),
            'tahunAjarans' => TahunAjaran::orderByDesc('tahun')->orderBy('semester')->get(),
            'gurus' => Guru::with('user')->orderBy('kode_guru')->get(),
            'kelass' => Kelas::with('waliKelas')->orderBy('nama_kelas')->get(),
            'siswaPerKelas' => Kelas::with('waliKelas')->withCount('siswa')->orderBy('nama_kelas')->get(),
            'siswas' => $siswas,
            'q' => $q,
            'filterKelasId' => $filterKelasId,
            'mapels' => Mapel::orderBy('id')->get(),
            'mapelPerGuru' => $mapelPerGuru,
            'mapelAktifList' => $mapelAktifList,
            'pengajarans' => Pengajaran::with(['guru', 'mapel', 'kelas', 'tahunAjaran'])->get(),
            'users' => $this->usersTerfilter($qUser),
            'qUser' => $qUser,
        ]);
    }

    // ==================== TAHUN AJARAN ====================
    public function storeTahunAjaran(Request $request)
    {
        $data = $request->validate([
            'tahun' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'in:Ganjil,Genap'],
        ]);

        TahunAjaran::firstOrCreate($data);
        return back()->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function aktifkanTahunAjaran(TahunAjaran $tahunAjaran)
    {
        TahunAjaran::query()->update(['is_active' => false]);
        $tahunAjaran->update(['is_active' => true]);
        return back()->with('success', "Periode {$tahunAjaran->tahun} ({$tahunAjaran->semester}) diaktifkan.");
    }

    public function destroyTahunAjaran(TahunAjaran $tahunAjaran)
    {
        $tahunAjaran->delete();
        return back()->with('success', 'Tahun ajaran dihapus.');
    }

    // ==================== GURU ====================
    public function storeGuru(Request $request)
    {
        $data = $request->validate([
            'kode_guru' => ['required', 'string', 'max:20', 'unique:guru,kode_guru'],
            'nama' => ['required', 'string', 'max:100'],
            'nip' => ['nullable', 'string', 'max:30'],
        ]);

        $username = $this->usernameFromName($data['nama']);
        $base = $username;
        $i = 2;
        while (User::where('username', $username)->exists()) {
            $username = $base . $i;
            $i++;
        }

        DB::transaction(function () use ($data, $username) {
            $user = User::create([
                'username' => $username,
                'name' => $data['nama'],
                'email' => str_replace(['+', ' '], '', strtolower($data['kode_guru'])) . '@smatgm.sch.id',
                'password' => Hash::make('123456'),
                'role' => 'guru',
            ]);
            Guru::create([
                'user_id' => $user->id,
                'kode_guru' => $data['kode_guru'],
                'nama' => $data['nama'],
                'nip' => $data['nip'] ?? null,
            ]);
        });

        return back()->with('success', "Data guru berhasil ditambahkan (username: {$username}, password default: 123456).");
    }

    private function usernameFromName(string $nama): string
    {
        $base = trim(explode(',', $nama)[0]);
        $base = strtolower($base);
        $base = preg_replace('/[^a-z0-9\s.]/', ' ', $base);
        $base = preg_replace('/\s+/', '.', trim($base));
        $base = trim($base, '.');
        $base = preg_replace('/\.+/', '.', $base);
        return $base ?: 'guru';
    }

    public function destroyGuru(Guru $guru)
    {
        $guru->user()->delete();
        return back()->with('success', 'Data guru berhasil dihapus.');
    }

    public function updateGuru(Request $request, Guru $guru)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nip' => ['nullable', 'string', 'max:30'],
            'kode_guru' => ['required', 'string', 'max:20', 'unique:guru,kode_guru,' . $guru->id],
        ]);

        DB::transaction(function () use ($data, $guru) {
            $guru->update($data);
            $guru->user()->update(['name' => $data['nama']]);
        });

        return back()->with('success', 'Data guru berhasil diperbarui.');
    }

    // ==================== SISWA ====================
    /**
     * Query siswa dengan filter pencarian & kelas, lalu urutkan per tingkat/kelas/nama.
     */
    private function siswaTerfilter(string $q, $filterKelasId)
    {
        $siswaQuery = Siswa::with(['kelas', 'user']);
        if ($q !== '') {
            $siswaQuery->where(function ($w) use ($q) {
                $w->where('nis', 'like', "%{$q}%")
                    ->orWhere('nama', 'like', "%{$q}%")
                    ->orWhereHas('user', fn ($u) => $u->where('username', 'like', "%{$q}%"))
                    ->orWhereHas('kelas', fn ($k) => $k->where('nama_kelas', 'like', "%{$q}%"));
            });
        }
        if ($filterKelasId) {
            $siswaQuery->where('kelas_id', $filterKelasId);
        }

        $urutanTingkat = ['X' => 1, 'XI' => 2, 'XII' => 3];
        return $siswaQuery->get()->sort(function ($a, $b) use ($urutanTingkat) {
            $ta = $urutanTingkat[$a->kelas->tingkat ?? ''] ?? 99;
            $tb = $urutanTingkat[$b->kelas->tingkat ?? ''] ?? 99;
            if ($ta !== $tb) {
                return $ta <=> $tb;
            }

            $nomorA = (int) (explode('.', $a->kelas->nama_kelas ?? '')[1] ?? 0);
            $nomorB = (int) (explode('.', $b->kelas->nama_kelas ?? '')[1] ?? 0);
            if ($nomorA !== $nomorB) {
                return $nomorA <=> $nomorB;
            }

            return strcasecmp($a->nama, $b->nama) ?: strcasecmp($a->nis, $b->nis);
        })->values();
    }

    /**
     * Endpoint AJAX pencarian siswa (mengembalikan baris tabel + jumlah).
     */
    public function cariSiswa(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $filterKelasId = $request->query('kelas_id');
        $siswas = $this->siswaTerfilter($q, $filterKelasId);

        return response()->json([
            'total' => $siswas->count(),
            'html' => view('admin.partials.siswa-rows', [
                'siswas' => $siswas,
                'kelass' => Kelas::orderBy('nama_kelas')->get(),
                'td' => '',
                'btnDel' => 'btn-danger-ghost',
                'confirmHapus' => "return confirm('Yakin ingin menghapus data ini?')",
            ])->render(),
        ]);
    }

    /**
     * Query user dengan filter pencarian username/nama/peran/NIS/kelas siswa.
     */
    private function usersTerfilter(string $q)
    {
        $query = User::with(['siswa.kelas']);
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('username', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%")
                    ->orWhere('role', 'like', "%{$q}%")
                    ->orWhereHas('siswa', function ($s) use ($q) {
                        $s->where('nis', 'like', "%{$q}%")
                            ->orWhereHas('kelas', fn ($k) => $k->where('nama_kelas', 'like', "%{$q}%"));
                    });
            });
        }

        return $query->orderBy('role')->orderBy('name')->get();
    }

    /**
     * Endpoint AJAX pencarian user (mengembalikan baris tabel + jumlah).
     */
    public function cariUser(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $users = $this->usersTerfilter($q);

        return response()->json([
            'total' => $users->count(),
            'html' => view('admin.partials.user-rows', [
                'users' => $users,
                'td' => '',
            ])->render(),
        ]);
    }

    public function storeSiswa(Request $request)
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:30', 'unique:siswa,nis', 'unique:users,username'],
            'nama' => ['required', 'string', 'max:100'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'jenis_kelamin' => ['required', 'in:L,P'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'username' => $data['nis'],
                'name' => $data['nama'],
                'email' => strtolower($data['nis']) . '@siswa.smatgm.sch.id',
                'password' => Hash::make('123456'),
                'role' => 'siswa',
            ]);
            Siswa::create([
                'user_id' => $user->id,
                'kelas_id' => $data['kelas_id'],
                'nis' => $data['nis'],
                'nama' => $data['nama'],
                'jenis_kelamin' => $data['jenis_kelamin'],
            ]);
        });

        return back()->with('success', "Data siswa berhasil ditambahkan (username: {$data['nis']}, password default: 123456).");
    }

    public function destroySiswa(Siswa $siswa)
    {
        $siswa->user()->delete();
        return back()->with('success', 'Data siswa berhasil dihapus.');
    }

    public function updateSiswa(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nis' => [
                'required', 'string', 'max:30',
                Rule::unique('siswa', 'nis')->ignore($siswa->id),
                Rule::unique('users', 'username')->ignore($siswa->user_id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'jenis_kelamin' => ['required', 'in:L,P'],
        ]);

        DB::transaction(function () use ($data, $siswa) {
            $user = $siswa->user;
            $usernameIkutNis = $user && $user->username === $siswa->nis;
            $siswa->update($data);
            if ($user) {
                $user->update(array_merge(
                    ['name' => $data['nama']],
                    $usernameIkutNis ? ['username' => $data['nis']] : [],
                ));
            }
        });

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    // ==================== KELAS & WALI KELAS ====================
    public function storeKelas(Request $request)
    {
        $data = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:20', 'unique:kelas,nama_kelas'],
            'tingkat' => ['required', 'in:X,XI,XII'],
            'wali_kelas_id' => ['nullable', 'exists:guru,id', Rule::unique('kelas', 'wali_kelas_id')],
        ], [
            'wali_kelas_id.unique' => 'Guru tersebut sudah menjadi wali kelas di kelas lain. Satu guru hanya boleh memegang satu kelas perwalian.',
        ]);

        Kelas::create($data);
        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function updateWaliKelas(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'wali_kelas_id' => ['nullable', 'exists:guru,id', Rule::unique('kelas', 'wali_kelas_id')->ignore($kelas->id)],
        ], [
            'wali_kelas_id.unique' => 'Guru tersebut sudah menjadi wali kelas di kelas lain. Satu guru hanya boleh memegang satu kelas perwalian.',
        ]);

        $kelas->update($data);
        return back()->with('success', "Wali kelas {$kelas->nama_kelas} diperbarui.");
    }

    public function updateKelas(Request $request, Kelas $kelas)
    {
        $data = $request->validate([
            'nama_kelas' => ['required', 'string', 'max:20', 'unique:kelas,nama_kelas,' . $kelas->id],
            'tingkat' => ['required', 'in:X,XI,XII'],
            'wali_kelas_id' => ['nullable', 'exists:guru,id', Rule::unique('kelas', 'wali_kelas_id')->ignore($kelas->id)],
        ], [
            'wali_kelas_id.unique' => 'Guru tersebut sudah menjadi wali kelas di kelas lain. Satu guru hanya boleh memegang satu kelas perwalian.',
        ]);

        $kelas->update($data);
        return back()->with('success', "Kelas {$kelas->nama_kelas} diperbarui.");
    }

    public function destroyKelas(Kelas $kelas)
    {
        $kelas->delete();
        return back()->with('success', 'Kelas dihapus.');
    }

    // ==================== MAPEL ====================
    public function storeMapel(Request $request)
    {
        $data = $request->validate([
            'nama_mapel' => ['required', 'string', 'max:100', 'unique:mapel,nama_mapel'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $data['aktif_elearning'] = Mapel::isElearningMapel($data['nama_mapel']);
        Mapel::create($data);
        return back()->with('success', 'Mata pelajaran berhasil ditambahkan.' . ($data['aktif_elearning'] ? '' : ' (di luar 5 mapel fokus e-learning, tidak aktif di e-learning)'));
    }

    public function updateMapel(Request $request, Mapel $mapel)
    {
        $data = $request->validate([
            'nama_mapel' => ['required', 'string', 'max:100', 'unique:mapel,nama_mapel,' . $mapel->id],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
        ]);
        $data['aktif_elearning'] = Mapel::isElearningMapel($data['nama_mapel']);

        // Mapel yang sudah dipakai pengajaran harus tetap menjadi salah satu
        // dari 5 mapel fokus agar data pengajaran tidak hilang dari e-learning.
        if ($mapel->pengajaran()->exists() && !$data['aktif_elearning']) {
            return back()->withErrors([
                'nama_mapel' => 'Mata pelajaran ini sudah dipakai pada pembagian mengajar. Nama harus tetap salah satu dari 5 mapel fokus e-learning.',
            ])->withInput();
        }

        $mapel->update($data);
        return back()->with('success', "Mata pelajaran {$mapel->nama_mapel} diperbarui.");
    }

    public function destroyMapel(Mapel $mapel)
    {
        if ($mapel->pengajaran()->exists()) {
            return back()->with('error', "Mata pelajaran {$mapel->nama_mapel} tidak dapat dihapus karena masih dipakai pada pembagian mengajar.");
        }

        $nama = $mapel->nama_mapel;
        $mapel->delete();

        return back()->with('success', "Mata pelajaran {$nama} dihapus.");
    }

    // ==================== PENGAJARAN (GURU-MAPEL-KELAS) ====================
    public function storePengajaran(Request $request)
    {
        $data = $request->validate([
            'guru_id' => ['required', 'exists:guru,id'],
            'mapel_id' => ['required', 'exists:mapel,id'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'tahun_ajaran_id' => ['nullable', 'exists:tahun_ajaran,id'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $mapel = Mapel::findOrFail($data['mapel_id']);
        if (!$mapel->aktif_elearning) {
            return back()->withErrors(['mapel_id' => 'Mata pelajaran ini di luar 5 mapel fokus e-learning (Bahasa Indonesia, Bahasa Inggris, Matematika, Kimia, Informatika).'])
                ->withInput();
        }

        // Mapel harus sesuai daftar pengajaran guru terpilih (bila guru sudah
        // memiliki daftar mapel; guru tanpa daftar bebas dipilihkan mapel aktifnya).
        $mapelDiampuGuru = Pengajaran::where('guru_id', $data['guru_id'])
            ->pluck('mapel_id')
            ->unique();
        if ($mapelDiampuGuru->isNotEmpty() && !$mapelDiampuGuru->contains((int) $data['mapel_id'])) {
            return back()->withErrors(['mapel_id' => 'Guru ini tidak mengampu mata pelajaran tersebut. Pilih guru, lalu mapel akan mengikuti daftar pengajaran guru.'])
                ->withInput();
        }

        if (empty($data['tahun_ajaran_id'])) {
            $data['tahun_ajaran_id'] = \App\Models\TahunAjaran::where('is_active', true)->value('id');
        }

        Pengajaran::updateOrCreate(
            [
                'guru_id' => $data['guru_id'],
                'mapel_id' => $data['mapel_id'],
                'kelas_id' => $data['kelas_id'],
                'tahun_ajaran_id' => $data['tahun_ajaran_id'],
            ],
            ['kkm' => $data['kkm']]
        );

        return back()->with('success', 'Pembagian mengajar berhasil disimpan.');
    }

    public function destroyPengajaran(Pengajaran $pengajaran)
    {
        $pengajaran->delete();
        return back()->with('success', 'Data pengajaran dihapus.');
    }

    // ==================== RESET PASSWORD ====================
    public function resetPassword(User $user)
    {
        $user->update(['password' => Hash::make('123456')]);
        return back()->with('success', "Password {$user->name} direset menjadi 123456.");
    }

    // ==================== PENGATURAN (PROFIL SENDIRI) ====================
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $user->update($data);

        return redirect()->route('admin.dashboard', ['tab' => 'pengaturan'])
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Auth::user()->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('admin.dashboard', ['tab' => 'pengaturan'])
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
