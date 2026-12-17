<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ElearningController extends Controller
{
    private const TAB_SISWA = ['dashboard', 'materi', 'tugas', 'kuis', 'nilai'];
    private const TAB_GURU  = ['dashboard', 'materi', 'tugas', 'kuis', 'siswa'];

    // ==================== HELPER OTORISASI ====================
    private function pastikanRole(array $roles): void
    {
        abort_unless(in_array(Auth::user()->role ?? '', $roles, true), 403, 'Anda tidak memiliki hak akses untuk aksi ini.');
    }

    private function siswaLogin(): object
    {
        $siswa = DB::table('siswa')->where('id_user', Auth::id())->first();
        abort_if(!$siswa, 403, 'Akun siswa belum terhubung dengan data siswa. Hubungi Admin/Guru TIK.');
        return $siswa;
    }

    private function guruLogin(): object
    {
        $guru = DB::table('guru')->where('id_user', Auth::id())->first();
        abort_if(!$guru, 403, 'Akun guru belum terhubung dengan data guru. Hubungi Admin/Guru TIK.');
        return $guru;
    }

    /** Pastikan pengampu benar-benar milik guru yang sedang login. */
    private function pengampuMilikGuru(int $idPengampu, int $idGuru): object
    {
        $pengampu = DB::table('pengampu_mapel')
            ->where('id_pengampu', $idPengampu)
            ->where('id_guru', $idGuru)
            ->first();

        abort_if(!$pengampu, 403, 'Anda bukan pengampu mata pelajaran/kelas ini.');

        return $pengampu;
    }

    /** Pastikan pengampu memang diajarkan pada kelas siswa yang sedang login. */
    private function pengampuUntukSiswa(int $idPengampu, object $siswa): bool
    {
        return DB::table('pengampu_mapel')
            ->where('id_pengampu', $idPengampu)
            ->where('id_kelas', $siswa->id_kelas)
            ->exists();
    }

    // ==================== HALAMAN UTAMA ====================
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return view('elearning', ['user' => null]);
        }

        $tahunAjaranList = DB::table('tahun_ajaran')->orderByDesc('tahun_ajaran')->orderBy('semester')->get();
        $aktifTa = $tahunAjaranList->firstWhere('is_active', true) ?? $tahunAjaranList->first();
        $selectedTaId = (int) $request->query('id_tahun_ajaran', $aktifTa->id_tahun_ajaran ?? 0);
        $selectedTa = $tahunAjaranList->firstWhere('id_tahun_ajaran', $selectedTaId) ?? $aktifTa;
        $selectedTaId = (int) ($selectedTa->id_tahun_ajaran ?? 0);

        $tab = (string) $request->query('tab', 'dashboard');

        $data = [
            'user' => $user,
            'tab' => $tab,
            'tahunAjaranList' => $tahunAjaranList,
            'aktifTa' => $aktifTa,
            'selectedTa' => $selectedTa,
        ];

        if ($user->role === 'siswa') {
            $tab = in_array($tab, self::TAB_SISWA, true) ? $tab : 'dashboard';

            $siswa = DB::table('siswa')
                ->join('kelas', 'siswa.id_kelas', '=', 'kelas.id_kelas')
                ->where('siswa.id_user', $user->id)
                ->select('siswa.*', 'kelas.nama_kelas')
                ->first();
            abort_if(!$siswa, 403, 'Akun siswa belum terhubung dengan data siswa. Hubungi Admin/Guru TIK.');

            $mapels = DB::table('pengampu_mapel')
                ->join('mata_pelajaran', 'pengampu_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->join('guru', 'pengampu_mapel.id_guru', '=', 'guru.id_guru')
                ->where('pengampu_mapel.id_kelas', $siswa->id_kelas)
                ->where('pengampu_mapel.id_tahun_ajaran', $selectedTaId)
                ->select('pengampu_mapel.*', 'mata_pelajaran.nama_mapel', 'guru.nama_guru', 'guru.kode_guru')
                ->orderBy('mata_pelajaran.nama_mapel')
                ->get();

            $pengampuIds = $mapels->pluck('id_pengampu');

            // Filter opsional per mata pelajaran (dari kartu di Beranda)
            $filterPengampu = null;
            $filterId = (int) $request->query('id_pengampu', 0);
            if ($filterId > 0) {
                $filterPengampu = $mapels->firstWhere('id_pengampu', $filterId);
            }

            $materiQuery = DB::table('materi')
                ->join('pengampu_mapel', 'materi.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
                ->join('mata_pelajaran', 'pengampu_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->leftJoin('progres_materi', function ($join) use ($siswa) {
                    $join->on('materi.id_materi', '=', 'progres_materi.id_materi')
                        ->where('progres_materi.id_siswa', '=', $siswa->id_siswa);
                })
                ->whereIn('materi.id_pengampu', $pengampuIds)
                ->select('materi.*', 'mata_pelajaran.nama_mapel', 'progres_materi.status_baca', 'progres_materi.waktu_baca')
                ->orderByDesc('materi.id_materi');
            if ($filterPengampu) {
                $materiQuery->where('materi.id_pengampu', $filterPengampu->id_pengampu);
            }
            $materis = $materiQuery->get();

            $tugasQuery = DB::table('tugas')
                ->join('pengampu_mapel', 'tugas.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
                ->join('mata_pelajaran', 'pengampu_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->leftJoin('pengumpulan_tugas', function ($join) use ($siswa) {
                    $join->on('tugas.id_tugas', '=', 'pengumpulan_tugas.id_tugas')
                        ->where('pengumpulan_tugas.id_siswa', '=', $siswa->id_siswa);
                })
                ->whereIn('tugas.id_pengampu', $pengampuIds)
                ->select(
                    'tugas.*',
                    'mata_pelajaran.nama_mapel',
                    'pengumpulan_tugas.id_pengumpulan',
                    'pengumpulan_tugas.file_jawaban',
                    'pengumpulan_tugas.nilai',
                    'pengumpulan_tugas.tanggal_kumpul',
                    'pengumpulan_tugas.status as status_kumpul'
                )
                ->orderByDesc('tugas.id_tugas');
            if ($filterPengampu) {
                $tugasQuery->where('tugas.id_pengampu', $filterPengampu->id_pengampu);
            }
            $tugasList = $tugasQuery->get();

            // Lampirkan daftar soal tugas (menghindari N+1 query)
            $tugasIds = $tugasList->pluck('id_tugas');
            $soalTugasGroup = $tugasIds->isEmpty()
                ? collect()
                : DB::table('soal_tugas')->whereIn('id_tugas', $tugasIds)->orderBy('id_soal_tugas')->get()->groupBy('id_tugas');
            foreach ($tugasList as $t) {
                $t->soal = $soalTugasGroup->get($t->id_tugas, collect());
            }

            $kuisQuery = DB::table('kuis')
                ->join('pengampu_mapel', 'kuis.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
                ->join('mata_pelajaran', 'pengampu_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->leftJoin('hasil_kuis', function ($join) use ($siswa) {
                    $join->on('kuis.id_kuis', '=', 'hasil_kuis.id_kuis')
                        ->where('hasil_kuis.id_siswa', '=', $siswa->id_siswa);
                })
                ->whereIn('kuis.id_pengampu', $pengampuIds)
                ->select('kuis.*', 'mata_pelajaran.nama_mapel', 'hasil_kuis.id_hasil', 'hasil_kuis.skor_otomatis', 'hasil_kuis.tanggal_selesai')
                ->orderByDesc('kuis.id_kuis');
            if ($filterPengampu) {
                $kuisQuery->where('kuis.id_pengampu', $filterPengampu->id_pengampu);
            }
            $kuisList = $kuisQuery->get();

            // Ambil semua soal sekaligus (menghindari N+1 query)
            $kuisIds = $kuisList->pluck('id_kuis');
            $soalGroup = $kuisIds->isEmpty()
                ? collect()
                : DB::table('soal_kuis')->whereIn('id_kuis', $kuisIds)->orderBy('id_soal')->get()->groupBy('id_kuis');
            foreach ($kuisList as $k) {
                $k->soal = $soalGroup->get($k->id_kuis, collect());
            }

            $rekapList = DB::table('rekap_nilai')
                ->join('pengampu_mapel', 'rekap_nilai.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
                ->join('mata_pelajaran', 'pengampu_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where('rekap_nilai.id_siswa', $siswa->id_siswa)
                ->where('pengampu_mapel.id_tahun_ajaran', $selectedTaId)
                ->select('rekap_nilai.*', 'mata_pelajaran.nama_mapel', 'pengampu_mapel.kkm')
                ->orderBy('mata_pelajaran.nama_mapel')
                ->get();

            $remedials = DB::table('remedial')
                ->join('rekap_nilai', 'remedial.id_rekap', '=', 'rekap_nilai.id_rekap')
                ->join('pengampu_mapel', 'rekap_nilai.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
                ->join('mata_pelajaran', 'pengampu_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->where('rekap_nilai.id_siswa', $siswa->id_siswa)
                ->where('pengampu_mapel.id_tahun_ajaran', $selectedTaId)
                ->select('remedial.*', 'mata_pelajaran.nama_mapel', 'rekap_nilai.nilai_akhir', 'pengampu_mapel.kkm')
                ->orderByDesc('remedial.id_remedial')
                ->get();

            $data += compact('siswa', 'mapels', 'materis', 'tugasList', 'kuisList', 'rekapList', 'remedials', 'filterPengampu');
        } elseif ($user->role === 'guru') {
            $tab = in_array($tab, self::TAB_GURU, true) ? $tab : 'dashboard';

            $guru = DB::table('guru')->where('id_user', $user->id)->first();
            abort_if(!$guru, 403, 'Akun guru belum terhubung dengan data guru. Hubungi Admin/Guru TIK.');

            $pengampuList = DB::table('pengampu_mapel')
                ->join('mata_pelajaran', 'pengampu_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->join('kelas', 'pengampu_mapel.id_kelas', '=', 'kelas.id_kelas')
                ->where('pengampu_mapel.id_guru', $guru->id_guru)
                ->where('pengampu_mapel.id_tahun_ajaran', $selectedTaId)
                ->select('pengampu_mapel.*', 'mata_pelajaran.nama_mapel', 'kelas.nama_kelas')
                ->orderBy('kelas.nama_kelas')
                ->orderBy('mata_pelajaran.nama_mapel')
                ->get();

            $selectedPengampuId = (int) $request->query('id_pengampu', 0);
            $pengampu = $selectedPengampuId > 0
                ? $pengampuList->firstWhere('id_pengampu', $selectedPengampuId)
                : null;
            $pengampu = $pengampu ?? $pengampuList->first();

            $materis = collect();
            $tugasList = collect();
            $pengumpulanList = collect();
            $kuisList = collect();
            $rekap = collect();
            $remedialList = collect();
            $siswaKelas = collect();
            $totalSiswaKelas = 0;

            if ($pengampu) {
                $totalSiswaKelas = DB::table('siswa')->where('id_kelas', $pengampu->id_kelas)->count();

                // Pastikan semua siswa kelas punya baris rekap (termasuk yang belum punya nilai)
                $this->pastikanRekapLengkap($pengampu);

                $materis = DB::table('materi')
                    ->where('id_pengampu', $pengampu->id_pengampu)
                    ->select('materi.*')
                    ->selectSub(function ($q) {
                        $q->from('progres_materi')
                            ->selectRaw('count(*)')
                            ->whereColumn('progres_materi.id_materi', 'materi.id_materi')
                            ->where('progres_materi.status_baca', 'sudah');
                    }, 'jumlah_dibaca')
                    ->orderByDesc('id_materi')
                    ->get();

                $tugasList = DB::table('tugas')
                    ->where('id_pengampu', $pengampu->id_pengampu)
                    ->select('tugas.*')
                    ->selectSub(function ($q) {
                        $q->from('pengumpulan_tugas')
                            ->selectRaw('count(*)')
                            ->whereColumn('pengumpulan_tugas.id_tugas', 'tugas.id_tugas');
                    }, 'jumlah_kumpul')
                    ->orderByDesc('id_tugas')
                    ->get();

                // Lampirkan daftar soal tugas (menghindari N+1 query)
                $tugasIds = $tugasList->pluck('id_tugas');
                $soalTugasGroup = $tugasIds->isEmpty()
                    ? collect()
                    : DB::table('soal_tugas')->whereIn('id_tugas', $tugasIds)->orderBy('id_soal_tugas')->get()->groupBy('id_tugas');
                foreach ($tugasList as $t) {
                    $t->soal = $soalTugasGroup->get($t->id_tugas, collect());
                }

                $pengumpulanList = DB::table('pengumpulan_tugas')
                    ->join('tugas', 'pengumpulan_tugas.id_tugas', '=', 'tugas.id_tugas')
                    ->join('siswa', 'pengumpulan_tugas.id_siswa', '=', 'siswa.id_siswa')
                    ->where('tugas.id_pengampu', $pengampu->id_pengampu)
                    ->select('pengumpulan_tugas.*', 'tugas.judul as judul_tugas', 'tugas.deadline', 'siswa.nis', 'siswa.nama_siswa')
                    ->orderByDesc('pengumpulan_tugas.id_pengumpulan')
                    ->get();

                $kuisList = DB::table('kuis')->where('id_pengampu', $pengampu->id_pengampu)->orderByDesc('id_kuis')->get();
                foreach ($kuisList as $k) {
                    $k->jumlah_soal = DB::table('soal_kuis')->where('id_kuis', $k->id_kuis)->count();
                    $k->hasil = DB::table('hasil_kuis')
                        ->join('siswa', 'hasil_kuis.id_siswa', '=', 'siswa.id_siswa')
                        ->where('hasil_kuis.id_kuis', $k->id_kuis)
                        ->select('hasil_kuis.*', 'siswa.nis', 'siswa.nama_siswa')
                        ->orderByDesc('hasil_kuis.skor_otomatis')
                        ->get();
                }

                $rekap = DB::table('rekap_nilai')
                    ->join('siswa', 'rekap_nilai.id_siswa', '=', 'siswa.id_siswa')
                    ->where('rekap_nilai.id_pengampu', $pengampu->id_pengampu)
                    ->select('rekap_nilai.*', 'siswa.nis', 'siswa.nama_siswa')
                    ->orderBy('siswa.nama_siswa')
                    ->get();

                $remedialList = DB::table('remedial')
                    ->join('rekap_nilai', 'remedial.id_rekap', '=', 'rekap_nilai.id_rekap')
                    ->join('siswa', 'rekap_nilai.id_siswa', '=', 'siswa.id_siswa')
                    ->where('rekap_nilai.id_pengampu', $pengampu->id_pengampu)
                    ->select('remedial.*', 'siswa.nis', 'siswa.nama_siswa', 'rekap_nilai.nilai_akhir')
                    ->orderByDesc('remedial.id_remedial')
                    ->get();

                // Daftar seluruh siswa di kelas yang diampu beserta rekap nilainya
                $siswaKelas = DB::table('siswa')
                    ->leftJoin('rekap_nilai', function ($join) use ($pengampu) {
                        $join->on('siswa.id_siswa', '=', 'rekap_nilai.id_siswa')
                            ->where('rekap_nilai.id_pengampu', '=', $pengampu->id_pengampu);
                    })
                    ->where('siswa.id_kelas', $pengampu->id_kelas)
                    ->select(
                        'siswa.*',
                        'rekap_nilai.id_rekap',
                        'rekap_nilai.rata_tugas',
                        'rekap_nilai.rata_kuis',
                        'rekap_nilai.nilai_akhir',
                        'rekap_nilai.status_tuntas'
                    )
                    ->orderBy('siswa.nama_siswa')
                    ->get();
            }

            $data += compact('guru', 'pengampuList', 'pengampu', 'totalSiswaKelas', 'materis', 'tugasList', 'pengumpulanList', 'kuisList', 'rekap', 'remedialList', 'siswaKelas');
        } elseif ($user->role === 'admin') {
            $data['totalGuru'] = DB::table('guru')->count();
            $data['totalSiswa'] = DB::table('siswa')->count();
            $data['totalMapel'] = DB::table('mata_pelajaran')->count();
            $data['totalKelas'] = DB::table('kelas')->count();

            $data['gurus'] = DB::table('guru')->orderBy('kode_guru')->get();
            $data['kelass'] = DB::table('kelas')
                ->leftJoin('guru', 'kelas.id_wali_kelas', '=', 'guru.id_guru')
                ->select('kelas.*', 'guru.nama_guru as wali_kelas')
                ->orderBy('kelas.nama_kelas')
                ->get();
            $data['siswas'] = DB::table('siswa')
                ->join('kelas', 'siswa.id_kelas', '=', 'kelas.id_kelas')
                ->select('siswa.*', 'kelas.nama_kelas')
                ->orderBy('siswa.nis')
                ->get();
            $data['mapels'] = DB::table('mata_pelajaran')->orderBy('nama_mapel')->get();
            $data['pengampus'] = DB::table('pengampu_mapel')
                ->join('guru', 'pengampu_mapel.id_guru', '=', 'guru.id_guru')
                ->join('mata_pelajaran', 'pengampu_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
                ->join('kelas', 'pengampu_mapel.id_kelas', '=', 'kelas.id_kelas')
                ->join('tahun_ajaran', 'pengampu_mapel.id_tahun_ajaran', '=', 'tahun_ajaran.id_tahun_ajaran')
                ->select(
                    'pengampu_mapel.*',
                    'guru.nama_guru',
                    'guru.kode_guru',
                    'mata_pelajaran.nama_mapel',
                    'kelas.nama_kelas',
                    'tahun_ajaran.tahun_ajaran',
                    'tahun_ajaran.semester'
                )
                ->orderByDesc('tahun_ajaran.tahun_ajaran')
                ->orderBy('kelas.nama_kelas')
                ->get();
        }

        return view('elearning', $data);
    }

    // ==================== AUTENTIKASI ====================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $throttleKey = Str::lower($credentials['username']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'login' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);
            throw ValidationException::withMessages([
                'login' => 'Username atau password salah.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    // ==================== HELPER REKAP OTOMATIS ====================
    private function hitungUlangRekap(int $idSiswa, int $idPengampu): void
    {
        $pengampu = DB::table('pengampu_mapel')->where('id_pengampu', $idPengampu)->first();
        if (!$pengampu) {
            return;
        }

        $rataTugas = DB::table('pengumpulan_tugas')
            ->join('tugas', 'pengumpulan_tugas.id_tugas', '=', 'tugas.id_tugas')
            ->where('tugas.id_pengampu', $idPengampu)
            ->where('pengumpulan_tugas.id_siswa', $idSiswa)
            ->whereNotNull('pengumpulan_tugas.nilai')
            ->avg('pengumpulan_tugas.nilai');

        $rataKuis = DB::table('hasil_kuis')
            ->join('kuis', 'hasil_kuis.id_kuis', '=', 'kuis.id_kuis')
            ->where('kuis.id_pengampu', $idPengampu)
            ->where('hasil_kuis.id_siswa', $idSiswa)
            ->avg('hasil_kuis.skor_otomatis');

        $adaTugas = $rataTugas !== null;
        $adaKuis = $rataKuis !== null;

        if ($adaTugas && $adaKuis) {
            $nilaiAkhir = round(((float) $rataTugas + (float) $rataKuis) / 2, 2);
        } elseif ($adaTugas) {
            $nilaiAkhir = round((float) $rataTugas, 2);
        } elseif ($adaKuis) {
            $nilaiAkhir = round((float) $rataKuis, 2);
        } else {
            $nilaiAkhir = 0;
        }

        // Nilai remedial selesai yang lebih tinggi menggantikan nilai akhir
        $existingRekap = DB::table('rekap_nilai')
            ->where('id_siswa', $idSiswa)
            ->where('id_pengampu', $idPengampu)
            ->first();

        if ($existingRekap) {
            $nilaiRem = DB::table('remedial')
                ->where('id_rekap', $existingRekap->id_rekap)
                ->where('status', 'selesai')
                ->whereNotNull('nilai_remedial')
                ->max('nilai_remedial');
            if ($nilaiRem !== null && (float) $nilaiRem > $nilaiAkhir) {
                $nilaiAkhir = (float) $nilaiRem;
            }
        }

        $status = $nilaiAkhir >= $pengampu->kkm ? 'tuntas' : 'wajib_remedial';

        $payload = [
            'rata_tugas' => round((float) ($rataTugas ?? 0), 2),
            'rata_kuis' => round((float) ($rataKuis ?? 0), 2),
            'nilai_akhir' => round($nilaiAkhir, 2),
            'status_tuntas' => $status,
            'updated_at' => now(),
        ];

        if ($existingRekap) {
            DB::table('rekap_nilai')->where('id_rekap', $existingRekap->id_rekap)->update($payload);
        } else {
            DB::table('rekap_nilai')->insert($payload + [
                'id_siswa' => $idSiswa,
                'id_pengampu' => $idPengampu,
                'created_at' => now(),
            ]);
        }
    }

    private function pastikanRekapLengkap(object $pengampu): void
    {
        $sudahAda = DB::table('rekap_nilai')
            ->where('id_pengampu', $pengampu->id_pengampu)
            ->pluck('id_siswa')
            ->all();

        $query = DB::table('siswa')->where('id_kelas', $pengampu->id_kelas);
        if (!empty($sudahAda)) {
            $query->whereNotIn('id_siswa', $sudahAda);
        }

        foreach ($query->pluck('id_siswa') as $idSiswa) {
            $this->hitungUlangRekap((int) $idSiswa, (int) $pengampu->id_pengampu);
        }
    }

    private function hitungUlangSemuaSiswaPengampu(int $idPengampu): void
    {
        $pengampu = DB::table('pengampu_mapel')->where('id_pengampu', $idPengampu)->first();
        if (!$pengampu) {
            return;
        }

        $siswaIds = DB::table('rekap_nilai')->where('id_pengampu', $idPengampu)->pluck('id_siswa')
            ->merge(DB::table('siswa')->where('id_kelas', $pengampu->id_kelas)->pluck('id_siswa'))
            ->unique();

        foreach ($siswaIds as $idSiswa) {
            $this->hitungUlangRekap((int) $idSiswa, $idPengampu);
        }
    }

    // ==================== AKSI SISWA ====================
    public function tandaiBacaMateri(Request $request)
    {
        $this->pastikanRole(['siswa']);
        $request->validate(['id_materi' => 'required|integer']);

        $siswa = $this->siswaLogin();
        $materi = DB::table('materi')->where('id_materi', $request->id_materi)->first();
        abort_if(!$materi, 404, 'Materi tidak ditemukan.');
        abort_unless($this->pengampuUntukSiswa((int) $materi->id_pengampu, $siswa), 403, 'Materi ini bukan untuk kelas Anda.');

        $exists = DB::table('progres_materi')
            ->where('id_materi', $materi->id_materi)
            ->where('id_siswa', $siswa->id_siswa)
            ->exists();

        if ($exists) {
            DB::table('progres_materi')
                ->where('id_materi', $materi->id_materi)
                ->where('id_siswa', $siswa->id_siswa)
                ->update(['status_baca' => 'sudah', 'waktu_baca' => now(), 'updated_at' => now()]);
        } else {
            DB::table('progres_materi')->insert([
                'id_materi' => $materi->id_materi,
                'id_siswa' => $siswa->id_siswa,
                'status_baca' => 'sudah',
                'waktu_baca' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Materi ditandai sudah dibaca (tercatat di progres literasi).');
    }

    public function kumpulTugas(Request $request)
    {
        $this->pastikanRole(['siswa']);
        $request->validate([
            'id_tugas' => 'required|integer',
            'file_jawaban' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,zip|max:5120',
        ]);

        $siswa = $this->siswaLogin();
        $tugas = DB::table('tugas')->where('id_tugas', $request->id_tugas)->first();
        abort_if(!$tugas, 404, 'Tugas tidak ditemukan.');
        abort_unless($this->pengampuUntukSiswa((int) $tugas->id_pengampu, $siswa), 403, 'Tugas ini bukan untuk kelas Anda.');

        $existing = DB::table('pengumpulan_tugas')
            ->where('id_tugas', $tugas->id_tugas)
            ->where('id_siswa', $siswa->id_siswa)
            ->first();

        if ($existing && $existing->nilai !== null) {
            return back()->withErrors(['tugas' => 'Tugas ini sudah dinilai guru sehingga tidak dapat diunggah ulang.']);
        }

        $path = $request->file('file_jawaban')->store('tugas_siswa', 'public');

        if ($existing && $existing->file_jawaban) {
            Storage::disk('public')->delete($existing->file_jawaban);
        }

        $status = now()->greaterThan(Carbon::parse($tugas->deadline)) ? 'terlambat' : 'terkumpul';

        if ($existing) {
            DB::table('pengumpulan_tugas')->where('id_pengumpulan', $existing->id_pengumpulan)->update([
                'file_jawaban' => $path,
                'nilai' => null,
                'status' => $status,
                'tanggal_kumpul' => now(),
                'updated_at' => now(),
            ]);
        } else {
            DB::table('pengumpulan_tugas')->insert([
                'id_tugas' => $tugas->id_tugas,
                'id_siswa' => $siswa->id_siswa,
                'file_jawaban' => $path,
                'nilai' => null,
                'status' => $status,
                'tanggal_kumpul' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Tugas berhasil diunggah ke sistem.');
    }

    public function submitKuis(Request $request)
    {
        $this->pastikanRole(['siswa']);
        $request->validate([
            'id_kuis' => 'required|integer',
            'jawaban' => 'nullable|array',
        ]);

        $siswa = $this->siswaLogin();
        $kuis = DB::table('kuis')->where('id_kuis', $request->id_kuis)->first();
        abort_if(!$kuis, 404, 'Kuis tidak ditemukan.');
        abort_unless($this->pengampuUntukSiswa((int) $kuis->id_pengampu, $siswa), 403, 'Kuis ini bukan untuk kelas Anda.');

        $sudahMengerjakan = DB::table('hasil_kuis')
            ->where('id_kuis', $kuis->id_kuis)
            ->where('id_siswa', $siswa->id_siswa)
            ->exists();

        if ($sudahMengerjakan) {
            return back()->withErrors(['kuis' => 'Kuis ini sudah pernah Anda kerjakan dan tidak dapat diulang.']);
        }

        $soals = DB::table('soal_kuis')->where('id_kuis', $kuis->id_kuis)->get();
        if ($soals->isEmpty()) {
            return back()->withErrors(['kuis' => 'Kuis ini belum memiliki soal.']);
        }

        $benar = 0;
        $jawabanUser = $request->input('jawaban', []);
        foreach ($soals as $s) {
            if (($jawabanUser[$s->id_soal] ?? null) === $s->kunci_jawaban) {
                $benar++;
            }
        }

        $skor = round(($benar / $soals->count()) * 100, 2);

        DB::transaction(function () use ($kuis, $siswa, $skor) {
            DB::table('hasil_kuis')->insert([
                'id_kuis' => $kuis->id_kuis,
                'id_siswa' => $siswa->id_siswa,
                'skor_otomatis' => $skor,
                'tanggal_selesai' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->hitungUlangRekap((int) $siswa->id_siswa, (int) $kuis->id_pengampu);
        });

        return back()->with('success', "Kuis selesai! Skor otomatis Anda: {$skor} ({$benar}/{$soals->count()} benar).");
    }

    public function kumpulRemedial(Request $request)
    {
        $this->pastikanRole(['siswa']);
        $request->validate([
            'id_remedial' => 'required|integer',
            'file_jawaban' => 'required|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png,zip|max:5120',
        ]);

        $siswa = $this->siswaLogin();
        $remedial = DB::table('remedial')
            ->join('rekap_nilai', 'remedial.id_rekap', '=', 'rekap_nilai.id_rekap')
            ->where('remedial.id_remedial', $request->id_remedial)
            ->select('remedial.*', 'rekap_nilai.id_siswa')
            ->first();

        abort_if(!$remedial, 404, 'Tugas remedial tidak ditemukan.');
        abort_unless((int) $remedial->id_siswa === (int) $siswa->id_siswa, 403, 'Tugas remedial ini bukan milik Anda.');

        if ($remedial->status === 'selesai' || $remedial->nilai_remedial !== null) {
            return back()->withErrors(['remedial' => 'Tugas remedial ini sudah dinilai dan tidak dapat diunggah ulang.']);
        }

        $path = $request->file('file_jawaban')->store('remedial_siswa', 'public');
        if ($remedial->file_jawaban) {
            Storage::disk('public')->delete($remedial->file_jawaban);
        }

        DB::table('remedial')->where('id_remedial', $remedial->id_remedial)->update([
            'file_jawaban' => $path,
            'status' => 'dikumpulkan',
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Tugas remedial berhasil dikirim.');
    }

    // ==================== AKSI GURU ====================
    public function tambahMateri(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate([
            'id_pengampu' => 'required|integer',
            'judul' => 'required|string|max:150',
            'file_atau_teks' => 'nullable|required_without:file_materi|string',
            'file_materi' => 'nullable|required_without:file_atau_teks|file|mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,jpg,jpeg,png|max:10240',
        ]);

        $pengampu = $this->pengampuMilikGuru((int) $request->id_pengampu, (int) $guru->id_guru);

        $filePath = null;
        if ($request->hasFile('file_materi')) {
            $filePath = $request->file('file_materi')->store('materi', 'public');
        }

        DB::table('materi')->insert([
            'id_pengampu' => $pengampu->id_pengampu,
            'judul' => $request->judul,
            'file_atau_teks' => (string) ($request->input('file_atau_teks') ?? ''),
            'file_path' => $filePath,
            'tanggal_upload' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Materi baru berhasil diterbitkan untuk siswa.');
    }

    public function hapusMateri(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate(['id_materi' => 'required|integer']);

        $materi = DB::table('materi')
            ->join('pengampu_mapel', 'materi.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
            ->where('materi.id_materi', $request->id_materi)
            ->select('materi.*', 'pengampu_mapel.id_guru')
            ->first();

        abort_if(!$materi, 404, 'Materi tidak ditemukan.');
        abort_unless((int) $materi->id_guru === (int) $guru->id_guru, 403, 'Materi ini bukan milik Anda.');

        if ($materi->file_path) {
            Storage::disk('public')->delete($materi->file_path);
        }
        DB::table('materi')->where('id_materi', $materi->id_materi)->delete();

        return back()->with('success', 'Materi berhasil dihapus.');
    }

    public function tambahTugas(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate([
            'id_pengampu' => 'required|integer',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'deadline' => 'required|date|after:now',
        ]);

        $pengampu = $this->pengampuMilikGuru((int) $request->id_pengampu, (int) $guru->id_guru);

        DB::table('tugas')->insert([
            'id_pengampu' => $pengampu->id_pengampu,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline' => Carbon::parse($request->deadline),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Tugas baru berhasil dibuat.');
    }

    public function hapusTugas(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate(['id_tugas' => 'required|integer']);

        $tugas = DB::table('tugas')
            ->join('pengampu_mapel', 'tugas.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
            ->where('tugas.id_tugas', $request->id_tugas)
            ->select('tugas.*', 'pengampu_mapel.id_guru')
            ->first();

        abort_if(!$tugas, 404, 'Tugas tidak ditemukan.');
        abort_unless((int) $tugas->id_guru === (int) $guru->id_guru, 403, 'Tugas ini bukan milik Anda.');

        $files = DB::table('pengumpulan_tugas')->where('id_tugas', $tugas->id_tugas)->pluck('file_jawaban');
        DB::table('tugas')->where('id_tugas', $tugas->id_tugas)->delete();
        foreach ($files as $file) {
            if ($file && Storage::disk('public')->exists($file)) {
                Storage::disk('public')->delete($file);
            }
        }

        $this->hitungUlangSemuaSiswaPengampu((int) $tugas->id_pengampu);

        return back()->with('success', 'Tugas beserta pengumpulannya berhasil dihapus dan rekap nilai diperbarui.');
    }

    public function tambahSoalTugas(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate([
            'id_tugas' => 'required|integer',
            'pertanyaan' => 'required|string',
        ]);

        $tugas = DB::table('tugas')
            ->join('pengampu_mapel', 'tugas.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
            ->where('tugas.id_tugas', $request->id_tugas)
            ->select('tugas.*', 'pengampu_mapel.id_guru')
            ->first();

        abort_if(!$tugas, 404, 'Tugas tidak ditemukan.');
        abort_unless((int) $tugas->id_guru === (int) $guru->id_guru, 403, 'Tugas ini bukan milik mata pelajaran yang Anda ampu.');

        DB::table('soal_tugas')->insert([
            'id_tugas' => $tugas->id_tugas,
            'pertanyaan' => $request->pertanyaan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Soal tugas berhasil ditambahkan.');
    }

    public function hapusSoalTugas(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate(['id_soal_tugas' => 'required|integer']);

        $soal = DB::table('soal_tugas')
            ->join('tugas', 'soal_tugas.id_tugas', '=', 'tugas.id_tugas')
            ->join('pengampu_mapel', 'tugas.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
            ->where('soal_tugas.id_soal_tugas', $request->id_soal_tugas)
            ->select('soal_tugas.*', 'pengampu_mapel.id_guru')
            ->first();

        abort_if(!$soal, 404, 'Soal tugas tidak ditemukan.');
        abort_unless((int) $soal->id_guru === (int) $guru->id_guru, 403, 'Soal tugas ini bukan milik mata pelajaran yang Anda ampu.');

        DB::table('soal_tugas')->where('id_soal_tugas', $soal->id_soal_tugas)->delete();

        return back()->with('success', 'Soal tugas berhasil dihapus.');
    }

    public function nilaiTugas(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate([
            'id_pengumpulan' => 'required|integer',
            'nilai' => 'required|numeric|min:0|max:100',
        ]);

        $pengumpulan = DB::table('pengumpulan_tugas')
            ->join('tugas', 'pengumpulan_tugas.id_tugas', '=', 'tugas.id_tugas')
            ->join('pengampu_mapel', 'tugas.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
            ->where('pengumpulan_tugas.id_pengumpulan', $request->id_pengumpulan)
            ->select('pengumpulan_tugas.*', 'tugas.id_pengampu', 'pengampu_mapel.id_guru')
            ->first();

        abort_if(!$pengumpulan, 404, 'Pengumpulan tugas tidak ditemukan.');
        abort_unless((int) $pengumpulan->id_guru === (int) $guru->id_guru, 403, 'Pengumpulan tugas ini bukan untuk mata pelajaran yang Anda ampu.');

        DB::table('pengumpulan_tugas')
            ->where('id_pengumpulan', $pengumpulan->id_pengumpulan)
            ->update(['nilai' => $request->nilai, 'status' => 'dinilai', 'updated_at' => now()]);

        $this->hitungUlangRekap((int) $pengumpulan->id_siswa, (int) $pengumpulan->id_pengampu);

        return back()->with('success', 'Nilai tugas disimpan dan rekap nilai otomatis diperbarui.');
    }

    public function tambahKuis(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate([
            'id_pengampu' => 'required|integer',
            'id_kuis' => 'nullable|integer',
            'judul' => 'nullable|required_without:id_kuis|string|max:150',
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string|max:255',
            'opsi_b' => 'required|string|max:255',
            'opsi_c' => 'required|string|max:255',
            'opsi_d' => 'required|string|max:255',
            'kunci_jawaban' => 'required|in:A,B,C,D',
        ]);

        $pengampu = $this->pengampuMilikGuru((int) $request->id_pengampu, (int) $guru->id_guru);

        if ($request->filled('id_kuis')) {
            $kuis = DB::table('kuis')
                ->where('id_kuis', $request->id_kuis)
                ->where('id_pengampu', $pengampu->id_pengampu)
                ->first();
            abort_if(!$kuis, 403, 'Kuis ini bukan milik mata pelajaran yang Anda ampu.');
            $kuisId = $kuis->id_kuis;
            $pesan = 'Soal baru berhasil ditambahkan ke kuis.';
        } else {
            $kuisId = DB::table('kuis')->insertGetId([
                'id_pengampu' => $pengampu->id_pengampu,
                'judul' => $request->judul,
                'tanggal' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $pesan = 'Kuis dan soal awal berhasil dibuat.';
        }

        DB::table('soal_kuis')->insert([
            'id_kuis' => $kuisId,
            'pertanyaan' => $request->pertanyaan,
            'opsi_a' => $request->opsi_a,
            'opsi_b' => $request->opsi_b,
            'opsi_c' => $request->opsi_c,
            'opsi_d' => $request->opsi_d,
            'kunci_jawaban' => $request->kunci_jawaban,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', $pesan);
    }

    public function hapusKuis(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate(['id_kuis' => 'required|integer']);

        $kuis = DB::table('kuis')
            ->join('pengampu_mapel', 'kuis.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
            ->where('kuis.id_kuis', $request->id_kuis)
            ->select('kuis.*', 'pengampu_mapel.id_guru')
            ->first();

        abort_if(!$kuis, 404, 'Kuis tidak ditemukan.');
        abort_unless((int) $kuis->id_guru === (int) $guru->id_guru, 403, 'Kuis ini bukan milik Anda.');

        DB::table('kuis')->where('id_kuis', $kuis->id_kuis)->delete();
        $this->hitungUlangSemuaSiswaPengampu((int) $kuis->id_pengampu);

        return back()->with('success', 'Kuis beserta soal dan hasilnya berhasil dihapus dan rekap nilai diperbarui.');
    }

    public function updateKkm(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate([
            'id_pengampu' => 'required|integer',
            'kkm' => 'required|integer|min:0|max:100',
        ]);

        $pengampu = $this->pengampuMilikGuru((int) $request->id_pengampu, (int) $guru->id_guru);
        $kkm = (int) $request->kkm;

        DB::table('pengampu_mapel')
            ->where('id_pengampu', $pengampu->id_pengampu)
            ->update(['kkm' => $kkm, 'updated_at' => now()]);

        $rekaps = DB::table('rekap_nilai')->where('id_pengampu', $pengampu->id_pengampu)->get();
        foreach ($rekaps as $r) {
            $status = $r->nilai_akhir >= $kkm ? 'tuntas' : 'wajib_remedial';
            DB::table('rekap_nilai')
                ->where('id_rekap', $r->id_rekap)
                ->update(['status_tuntas' => $status, 'updated_at' => now()]);
        }

        return back()->with('success', "KKM diperbarui menjadi {$kkm}. Status ketuntasan seluruh siswa telah dihitung ulang.");
    }

    public function beriRemedial(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate([
            'id_rekap' => 'required|integer',
            'tugas_remedial' => 'required|string',
        ]);

        $rekap = DB::table('rekap_nilai')
            ->join('pengampu_mapel', 'rekap_nilai.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
            ->where('rekap_nilai.id_rekap', $request->id_rekap)
            ->select('rekap_nilai.*', 'pengampu_mapel.id_guru')
            ->first();

        abort_if(!$rekap, 404, 'Data rekap siswa tidak ditemukan.');
        abort_unless((int) $rekap->id_guru === (int) $guru->id_guru, 403, 'Siswa ini bukan peserta mata pelajaran yang Anda ampu.');

        if ($rekap->status_tuntas !== 'wajib_remedial') {
            return back()->withErrors(['remedial' => 'Siswa ini sudah tuntas sehingga tidak perlu diberi remedial.']);
        }

        $masihAktif = DB::table('remedial')
            ->where('id_rekap', $rekap->id_rekap)
            ->whereIn('status', ['ditugaskan', 'dikumpulkan'])
            ->exists();
        if ($masihAktif) {
            return back()->withErrors(['remedial' => 'Masih ada tugas remedial yang belum selesai untuk siswa ini.']);
        }

        DB::table('remedial')->insert([
            'id_rekap' => $rekap->id_rekap,
            'tugas_remedial' => $request->tugas_remedial,
            'status' => 'ditugaskan',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Tugas remedial berhasil dikirim ke siswa.');
    }

    public function nilaiRemedial(Request $request)
    {
        $this->pastikanRole(['guru']);
        $guru = $this->guruLogin();
        $request->validate([
            'id_remedial' => 'required|integer',
            'nilai_remedial' => 'required|numeric|min:0|max:100',
        ]);

        $remedial = DB::table('remedial')
            ->join('rekap_nilai', 'remedial.id_rekap', '=', 'rekap_nilai.id_rekap')
            ->join('pengampu_mapel', 'rekap_nilai.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
            ->where('remedial.id_remedial', $request->id_remedial)
            ->select('remedial.*', 'rekap_nilai.id_siswa', 'rekap_nilai.id_pengampu', 'pengampu_mapel.id_guru')
            ->first();

        abort_if(!$remedial, 404, 'Data remedial tidak ditemukan.');
        abort_unless((int) $remedial->id_guru === (int) $guru->id_guru, 403, 'Remedial ini bukan untuk mata pelajaran yang Anda ampu.');

        if (!in_array($remedial->status, ['dikumpulkan', 'selesai'], true)) {
            return back()->withErrors(['remedial' => 'Siswa belum mengumpulkan tugas remedial.']);
        }

        DB::transaction(function () use ($remedial, $request) {
            DB::table('remedial')->where('id_remedial', $remedial->id_remedial)->update([
                'nilai_remedial' => $request->nilai_remedial,
                'status' => 'selesai',
                'updated_at' => now(),
            ]);

            $this->hitungUlangRekap((int) $remedial->id_siswa, (int) $remedial->id_pengampu);
        });

        return back()->with('success', 'Nilai remedial disimpan dan rekap nilai akhir diperbarui.');
    }

    public function eksporNilai(Request $request)
    {
        $this->pastikanRole(['guru', 'admin']);

        $idPengampu = (int) $request->query('id_pengampu');
        $pengampu = DB::table('pengampu_mapel')
            ->join('mata_pelajaran', 'pengampu_mapel.id_mapel', '=', 'mata_pelajaran.id_mapel')
            ->join('kelas', 'pengampu_mapel.id_kelas', '=', 'kelas.id_kelas')
            ->where('pengampu_mapel.id_pengampu', $idPengampu)
            ->select('pengampu_mapel.*', 'mata_pelajaran.nama_mapel', 'kelas.nama_kelas')
            ->firstOrFail();

        if (Auth::user()->role === 'guru') {
            $guru = $this->guruLogin();
            abort_unless((int) $pengampu->id_guru === (int) $guru->id_guru, 403, 'Anda tidak berhak mengekspor nilai mata pelajaran ini.');
        }

        $this->pastikanRekapLengkap($pengampu);

        $rows = DB::table('rekap_nilai')
            ->join('siswa', 'rekap_nilai.id_siswa', '=', 'siswa.id_siswa')
            ->where('rekap_nilai.id_pengampu', $idPengampu)
            ->select('siswa.nis', 'siswa.nama_siswa', 'rekap_nilai.rata_tugas', 'rekap_nilai.rata_kuis', 'rekap_nilai.nilai_akhir', 'rekap_nilai.status_tuntas')
            ->orderBy('siswa.nama_siswa')
            ->get();

        $filename = 'Rekap_Nilai_' . Str::slug($pengampu->nama_mapel, '_') . '_' . Str::slug($pengampu->nama_kelas, '_') . '.csv';

        return response()->streamDownload(function () use ($rows, $pengampu) {
            $out = fopen('php://output', 'w');
            // BOM agar karakter UTF-8 (mis. tanda baca) tampil benar di Excel
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['NIS', 'Nama Siswa', 'Rata Tugas', 'Rata Kuis', 'Nilai Akhir', 'KKM (' . $pengampu->kkm . ')', 'Status']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->nis, $r->nama_siswa, $r->rata_tugas, $r->rata_kuis, $r->nilai_akhir, $pengampu->kkm, strtoupper($r->status_tuntas)]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    // ==================== UNDUH LAMPIRAN (TERPROTEKSI) ====================
    public function unduhFile(string $tipe, int $id)
    {
        $user = Auth::user();
        $name = 'Berkas';
        $path = null;

        if ($tipe === 'materi') {
            $row = DB::table('materi')->where('id_materi', $id)->first();
            abort_if(!$row, 404, 'Materi tidak ditemukan.');
            abort_if(empty($row->file_path), 404, 'Materi ini tidak memiliki lampiran file.');

            if ($user->role === 'siswa') {
                $siswa = $this->siswaLogin();
                abort_unless($this->pengampuUntukSiswa((int) $row->id_pengampu, $siswa), 403, 'Materi ini bukan untuk kelas Anda.');
            } elseif ($user->role === 'guru') {
                $guru = $this->guruLogin();
                $this->pengampuMilikGuru((int) $row->id_pengampu, (int) $guru->id_guru);
            } elseif ($user->role !== 'admin') {
                abort(403);
            }

            $path = $row->file_path;
            $name = $row->judul;
        } elseif ($tipe === 'tugas') {
            $row = DB::table('pengumpulan_tugas')
                ->join('tugas', 'pengumpulan_tugas.id_tugas', '=', 'tugas.id_tugas')
                ->join('pengampu_mapel', 'tugas.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
                ->where('pengumpulan_tugas.id_pengumpulan', $id)
                ->select('pengumpulan_tugas.*', 'tugas.judul', 'pengampu_mapel.id_guru')
                ->first();
            abort_if(!$row, 404, 'Pengumpulan tugas tidak ditemukan.');

            if ($user->role === 'siswa') {
                $siswa = $this->siswaLogin();
                abort_unless((int) $row->id_siswa === (int) $siswa->id_siswa, 403, 'File ini bukan milik Anda.');
            } elseif ($user->role === 'guru') {
                $guru = $this->guruLogin();
                abort_unless((int) $row->id_guru === (int) $guru->id_guru, 403, 'File ini bukan dari mata pelajaran yang Anda ampu.');
            } elseif ($user->role !== 'admin') {
                abort(403);
            }

            abort_if(empty($row->file_jawaban), 404, 'File jawaban tidak tersedia.');
            $path = $row->file_jawaban;
            $name = 'Jawaban_' . $row->judul;
        } elseif ($tipe === 'remedial') {
            $row = DB::table('remedial')
                ->join('rekap_nilai', 'remedial.id_rekap', '=', 'rekap_nilai.id_rekap')
                ->join('pengampu_mapel', 'rekap_nilai.id_pengampu', '=', 'pengampu_mapel.id_pengampu')
                ->join('siswa', 'rekap_nilai.id_siswa', '=', 'siswa.id_siswa')
                ->where('remedial.id_remedial', $id)
                ->select('remedial.*', 'rekap_nilai.id_siswa', 'pengampu_mapel.id_guru', 'siswa.nama_siswa')
                ->first();
            abort_if(!$row, 404, 'Data remedial tidak ditemukan.');

            if ($user->role === 'siswa') {
                $siswa = $this->siswaLogin();
                abort_unless((int) $row->id_siswa === (int) $siswa->id_siswa, 403, 'File ini bukan milik Anda.');
            } elseif ($user->role === 'guru') {
                $guru = $this->guruLogin();
                abort_unless((int) $row->id_guru === (int) $guru->id_guru, 403, 'File ini bukan dari mata pelajaran yang Anda ampu.');
            } elseif ($user->role !== 'admin') {
                abort(403);
            }

            abort_if(empty($row->file_jawaban), 404, 'File remedial tidak tersedia.');
            $path = $row->file_jawaban;
            $name = 'Remedial_' . $row->nama_siswa;
        } else {
            abort(404);
        }

        abort_unless(Storage::disk('public')->exists($path), 404, 'File tidak ditemukan di penyimpanan server.');

        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $downloadName = Str::slug($name) . ($ext ? '.'.$ext : '');

        return Storage::disk('public')->download($path, $downloadName);
    }

    // ==================== AKSI ADMIN / GURU TIK ====================
    public function adminTambahSiswa(Request $request)
    {
        $this->pastikanRole(['admin']);
        $request->validate([
            'nis' => 'required|string|max:20|unique:siswa,nis|unique:users,username',
            'nama_siswa' => 'required|string|max:100',
            'id_kelas' => 'required|integer|exists:kelas,id_kelas',
        ]);

        DB::transaction(function () use ($request) {
            $uId = DB::table('users')->insertGetId([
                'username' => $request->nis,
                'name' => $request->nama_siswa,
                'email' => $request->nis . '@siswa.smatgm.sch.id',
                'password' => Hash::make('123456'),
                'role' => 'siswa',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('siswa')->insert([
                'id_user' => $uId,
                'id_kelas' => $request->id_kelas,
                'nis' => $request->nis,
                'nama_siswa' => $request->nama_siswa,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', "Siswa {$request->nama_siswa} berhasil ditambahkan (username: {$request->nis}, password default: 123456).");
    }

    public function adminTambahGuru(Request $request)
    {
        $this->pastikanRole(['admin']);
        $request->validate([
            'kode_guru' => 'required|string|max:10|unique:guru,kode_guru|unique:users,username',
            'nama_guru' => 'required|string|max:100',
            'tugas_tambahan' => 'nullable|string|max:100',
        ]);

        DB::transaction(function () use ($request) {
            $uId = DB::table('users')->insertGetId([
                'username' => $request->kode_guru,
                'name' => $request->nama_guru,
                'email' => strtolower($request->kode_guru) . '@smatgm.sch.id',
                'password' => Hash::make('123456'),
                'role' => 'guru',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('guru')->insert([
                'id_user' => $uId,
                'kode_guru' => $request->kode_guru,
                'nama_guru' => $request->nama_guru,
                'tugas_tambahan' => $request->tugas_tambahan,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', "Guru {$request->nama_guru} berhasil ditambahkan (username: {$request->kode_guru}, password default: 123456).");
    }

    public function adminTambahKelas(Request $request)
    {
        $this->pastikanRole(['admin']);
        $request->validate([
            'nama_kelas' => 'required|string|max:20|unique:kelas,nama_kelas',
            'id_wali_kelas' => 'nullable|integer|exists:guru,id_guru',
        ]);

        DB::table('kelas')->insert([
            'nama_kelas' => $request->nama_kelas,
            'id_wali_kelas' => $request->id_wali_kelas ?: null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Kelas {$request->nama_kelas} berhasil ditambahkan.");
    }

    public function adminTambahMapel(Request $request)
    {
        $this->pastikanRole(['admin']);
        $request->validate([
            'nama_mapel' => 'required|string|max:100|unique:mata_pelajaran,nama_mapel',
            'kkm_default' => 'required|integer|min:0|max:100',
        ]);

        DB::table('mata_pelajaran')->insert([
            'nama_mapel' => $request->nama_mapel,
            'kkm_default' => $request->kkm_default,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', "Mata pelajaran {$request->nama_mapel} berhasil ditambahkan.");
    }

    public function adminTambahPengampu(Request $request)
    {
        $this->pastikanRole(['admin']);
        $request->validate([
            'id_guru' => 'required|integer|exists:guru,id_guru',
            'id_mapel' => 'required|integer|exists:mata_pelajaran,id_mapel',
            'id_kelas' => 'required|integer|exists:kelas,id_kelas',
            'id_tahun_ajaran' => 'required|integer|exists:tahun_ajaran,id_tahun_ajaran',
            'kkm' => 'required|integer|min:0|max:100',
        ]);

        $kunci = [
            'id_guru' => $request->id_guru,
            'id_mapel' => $request->id_mapel,
            'id_kelas' => $request->id_kelas,
            'id_tahun_ajaran' => $request->id_tahun_ajaran,
        ];

        $existing = DB::table('pengampu_mapel')->where($kunci)->first();
        if ($existing) {
            DB::table('pengampu_mapel')->where('id_pengampu', $existing->id_pengampu)->update([
                'kkm' => $request->kkm,
                'updated_at' => now(),
            ]);
            $rekaps = DB::table('rekap_nilai')->where('id_pengampu', $existing->id_pengampu)->get();
            foreach ($rekaps as $r) {
                DB::table('rekap_nilai')->where('id_rekap', $r->id_rekap)->update([
                    'status_tuntas' => $r->nilai_akhir >= $request->kkm ? 'tuntas' : 'wajib_remedial',
                    'updated_at' => now(),
                ]);
            }
        } else {
            DB::table('pengampu_mapel')->insert($kunci + [
                'kkm' => $request->kkm,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', 'Mapping pengampu mapel berhasil disimpan.');
    }

    public function adminTambahTahunAjaran(Request $request)
    {
        $this->pastikanRole(['admin']);
        $request->validate([
            'tahun_ajaran' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap',
        ]);

        $existing = DB::table('tahun_ajaran')
            ->where('tahun_ajaran', $request->tahun_ajaran)
            ->where('semester', $request->semester)
            ->first();

        if ($existing) {
            DB::table('tahun_ajaran')->where('id_tahun_ajaran', $existing->id_tahun_ajaran)->update(['updated_at' => now()]);
        } else {
            $belumAdaAktif = !DB::table('tahun_ajaran')->where('is_active', true)->exists();
            DB::table('tahun_ajaran')->insert([
                'tahun_ajaran' => $request->tahun_ajaran,
                'semester' => $request->semester,
                'is_active' => $belumAdaAktif,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return back()->with('success', "Periode {$request->tahun_ajaran} Semester {$request->semester} berhasil disimpan.");
    }

    public function adminAktifkanTahunAjaran(Request $request)
    {
        $this->pastikanRole(['admin']);
        $request->validate(['id_tahun_ajaran' => 'required|integer|exists:tahun_ajaran,id_tahun_ajaran']);

        DB::transaction(function () use ($request) {
            DB::table('tahun_ajaran')->update(['is_active' => false, 'updated_at' => now()]);
            DB::table('tahun_ajaran')->where('id_tahun_ajaran', $request->id_tahun_ajaran)->update(['is_active' => true, 'updated_at' => now()]);
        });

        return back()->with('success', 'Tahun ajaran & semester aktif berhasil diubah.');
    }
}
