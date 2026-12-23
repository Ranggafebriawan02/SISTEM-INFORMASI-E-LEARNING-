<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\BankSoal;
use App\Models\Guru;
use App\Models\HasilKuis;
use App\Models\Kelas;
use App\Models\Kuis;
use App\Models\Materi;
use App\Models\Nilai;
use App\Models\Pengajaran;
use App\Models\PengumpulanTugas;
use App\Models\Pertemuan;
use App\Models\Remedial;
use App\Models\Siswa;
use App\Models\SoalKuis;
use App\Models\Tugas;
use App\Services\NilaiService;
use App\Support\XlsxWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    private function currentGuru(): Guru
    {
        return Guru::where('user_id', Auth::id())->firstOrFail();
    }

    private function assertMapelAktif(Pengajaran $pengajaran): void
    {
        abort_if(!$pengajaran->mapel || !$pengajaran->mapel->aktif_elearning, 403, 'Mata pelajaran ini di luar 5 mapel fokus e-learning.');
    }

    public function dashboard(Request $request)
    {
        $guru = $this->currentGuru();
        $tabRequest = $request->query('tab', 'dashboard');

        // Tab utama untuk navbar layout + sub-tab untuk konten:
        // materi/tugas/bank_soal/kuis di bawah "Kelas", absensi di bawah
        // "Data Siswa", rekap di bawah "Nilai".
        $tabMap = [
            'dashboard' => 'dashboard',
            'kelas' => 'kelas',
            'materi' => 'kelas',
            'tugas' => 'kelas',
            'bank_soal' => 'kelas',
            'kuis' => 'kelas',
            'siswa' => 'siswa',
            'absensi' => 'siswa',
            'nilai' => 'nilai',
            'rekap' => 'nilai',
            'wali-kelas' => 'wali-kelas',
            'wali_kelas' => 'wali-kelas',
            'remedial' => 'remedial',
            'pengaturan' => 'pengaturan',
        ];
        $tab = $tabMap[$tabRequest] ?? 'dashboard';
        $subtab = match ($tabRequest) {
            'dashboard' => 'dashboard',
            'kelas' => 'kursus',
            'materi' => 'materi',
            'tugas' => 'tugas',
            'bank_soal' => 'bank_soal',
            'kuis' => 'kuis',
            'siswa', 'absensi' => 'absensi',
            'nilai', 'rekap' => 'rekap',
            'wali-kelas', 'wali_kelas' => 'wali_kelas',
            'remedial' => 'remedial',
            'pengaturan' => 'profil',
            default => 'dashboard',
        };

        $pengajaranList = Pengajaran::with(['mapel', 'kelas', 'tahunAjaran'])
            ->where('guru_id', $guru->id)
            ->whereHas('mapel', fn ($q) => $q->where('aktif_elearning', true))
            ->get();

        $kelasOptionsGuru = $pengajaranList->map->kelas->filter()->unique('id')->values();

        $requestedPengajaranId = $request->query('pengajaran_id');
        $requestedKelasId = $request->query('kelas_id');

        $selectedPengajaranByRequest = $requestedPengajaranId
            ? $pengajaranList->firstWhere('id', (int) $requestedPengajaranId)
            : null;

        $selectedKelasId = $requestedKelasId
            ?? $selectedPengajaranByRequest?->kelas_id
            ?? $kelasOptionsGuru->first()?->id;

        $pengajaranOptions = $pengajaranList
            ->when($selectedKelasId, fn($q) => $q->where('kelas_id', (int) $selectedKelasId))
            ->filter(fn($p) => $p->kelas_id !== null)
            ->values();

        if ($pengajaranOptions->isEmpty()) {
            // belum ada pengajaran yang ditetapkan ke kelas (hanya guru-mapel)
            $pengajaranOptions = collect();
        }

        // Jika pengajaran_id dari request tidak cocok dengan kelas terpilih
        // (mis. guru pindah kelas), pertahankan mapel yang sama di kelas baru
        // bila guru memang mengajar mapel tersebut di kelas itu.
        $mapelPengajaranLama = $selectedPengajaranByRequest?->mapel_id;
        $pengajaran = $pengajaranOptions->firstWhere('id', (int) $requestedPengajaranId)
            ?? ($mapelPengajaranLama ? $pengajaranOptions->firstWhere('mapel_id', (int) $mapelPengajaranLama) : null)
            ?? $pengajaranOptions->first();

        $materis = collect();
        $tugasList = collect();
        $bankSoalList = collect();
        $kuisList = collect();
        $mapelOptions = collect();
        $selectedMapelId = null;
        $selectedKuis = null;
        $bankSoalForKuis = collect();
        $rekapRows = collect();
        $siswaRekapPage = null;
        $waliKelas = null;
        $waliSiswaPage = null;
        $rekapWali = collect();
        $siswaKelas = collect();
        $pertemuans = collect();
        $kursusPertemuan = collect();
        $tugasTanpaPertemuan = collect();
        $kuisTanpaPertemuan = collect();
        $selectedTugas = null;
        $subKelas = in_array($request->query('sub'), ['kursus', 'pengumpulan'], true)
            ? $request->query('sub')
            : 'kursus';
        $absensiMap = collect();
        $rekapAbsensi = collect();
        $tanggalAbsensi = (string) $request->query('tanggal', now()->toDateString());
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalAbsensi) || strtotime($tanggalAbsensi) === false) {
            $tanggalAbsensi = now()->toDateString();
        }
        $pertemuanQuery = $request->query('pertemuan');
        $pertemuanAbsensi = (is_numeric($pertemuanQuery) && (int) $pertemuanQuery >= 1 && (int) $pertemuanQuery <= 100)
            ? (int) $pertemuanQuery
            : null;
        if ($pertemuanAbsensi === null && $pengajaran && $subtab === 'absensi') {
            // Default ke pertemuan berikutnya agar guru tinggal mengisi;
            // nomor pertemuan tetap bisa diubah manual di form.
            $pertemuanTerakhir = (int) (Absensi::where('pengajaran_id', $pengajaran->id)->max('pertemuan') ?? 0);
            $pertemuanAbsensi = min($pertemuanTerakhir + 1, 100);
        }

        // Konten kelas hanya dimuat untuk tab yang memakainya, agar halaman
        // lain (rekap, absensi, wali kelas, profil) tidak membayar query-nya.
        if ($pengajaran && in_array($subtab, ['kursus', 'materi', 'tugas', 'kuis'], true)) {
            $materis = Materi::where('pengajaran_id', $pengajaran->id)
                ->orderBy('pertemuan')
                ->orderByDesc('id')
                ->get();

            $tugasList = Tugas::with(['pengumpulan.siswa'])
                ->where('pengajaran_id', $pengajaran->id)
                ->orderByDesc('id')
                ->get();

            $kuisList = Kuis::withCount(['soalKuis', 'hasilKuis' => fn ($q) => $q->whereNotNull('selesai_pada')])
                ->where('pengajaran_id', $pengajaran->id)
                ->orderByDesc('id')
                ->get();
        }

        // Daftar pertemuan (topik) untuk halaman Kelas: gabungan pertemuan yang
        // tersimpan + nomor yang sudah dipakai materi/tugas/kuis/absensi.
        if ($pengajaran && $subtab === 'kursus') {
            $pertemuans = Pertemuan::where('pengajaran_id', $pengajaran->id)
                ->orderBy('nomor')
                ->get();
            $judulPerNomor = $pertemuans->pluck('judul', 'nomor');

            $nomorPertemuan = collect()
                ->merge($pertemuans->pluck('nomor'))
                ->merge($materis->pluck('pertemuan'))
                ->merge($tugasList->pluck('pertemuan'))
                ->merge($kuisList->pluck('pertemuan'))
                ->filter(fn ($n) => $n !== null && (int) $n > 0)
                ->map(fn ($n) => (int) $n)
                ->unique()
                ->sort()
                ->values();

            $kursusPertemuan = $nomorPertemuan->map(fn ($nomor) => (object) [
                'nomor' => $nomor,
                'judul' => $judulPerNomor[$nomor] ?? null,
                'record' => $pertemuans->firstWhere('nomor', $nomor),
                'materi' => $materis->where('pertemuan', $nomor)->values(),
                'tugas' => $tugasList->where('pertemuan', $nomor)->values(),
                'kuis' => $kuisList->where('pertemuan', $nomor)->values(),
            ]);

            $tugasTanpaPertemuan = $tugasList->filter(fn ($t) => !$t->pertemuan)->values();
            $kuisTanpaPertemuan = $kuisList->filter(fn ($k) => !$k->pertemuan)->values();

            $tugasId = $request->query('tugas_id');
            if ($tugasId) {
                $selectedTugas = $tugasList->firstWhere('id', (int) $tugasId);
            }
        }

        $mapelOptions = $pengajaranList->map->mapel->unique('id')->values();
        $selectedMapelId = $request->query('mapel_id', $mapelOptions->first()?->id);
        if ($selectedMapelId && !$mapelOptions->firstWhere('id', (int) $selectedMapelId)) {
            $selectedMapelId = $mapelOptions->first()?->id;
        }

        if ($selectedMapelId) {
            $bankSoalList = BankSoal::where('guru_id', $guru->id)
                ->where('mapel_id', $selectedMapelId)
                ->orderByDesc('id')
                ->get();
        }

        $kuisId = $request->query('kuis_id');
        if ($kuisId && $pengajaran) {
            $selectedKuis = Kuis::with([
                'soalKuis.bankSoal',
                'hasilKuis' => fn ($q) => $q->whereNotNull('selesai_pada')->with('siswa'),
            ])
                ->where('id', $kuisId)
                ->where('pengajaran_id', $pengajaran->id)
                ->first();

            if ($selectedKuis) {
                $usedBankSoalIds = $selectedKuis->soalKuis->pluck('bank_soal_id');
                $bankSoalForKuis = BankSoal::where('guru_id', $guru->id)
                    ->where('mapel_id', $pengajaran->mapel_id)
                    ->whereNotIn('id', $usedBankSoalIds)
                    ->orderByDesc('id')
                    ->get();
            }
        }

        // Rekap nilai untuk pengajaran terpilih
        if ($pengajaran && in_array($subtab, ['rekap', 'remedial'])) {
            $siswaRekapQuery = Siswa::where('kelas_id', $pengajaran->kelas_id)
                ->orderBy('nama')
                ->select(['id', 'nis', 'nama']);

            // Tabel rekap dipaginasi; halaman remedial tetap memakai semua siswa
            // agar siswa yang perlu remedial di halaman lain tidak terlewat.
            $siswaRekapPage = $subtab === 'rekap'
                ? $siswaRekapQuery->paginate(25)->withQueryString()
                : null;
            $siswaRekap = $siswaRekapPage ? collect($siswaRekapPage->items()) : $siswaRekapQuery->get();

            $nilaiMap = Nilai::with('remedials')
                ->where('pengajaran_id', $pengajaran->id)
                ->get()
                ->keyBy('siswa_id');
            $komponen = NilaiService::komponenUntukPengajaran((int) $pengajaran->id);
            $rekapRows = $siswaRekap->map(function ($s) use ($nilaiMap, $pengajaran, $komponen) {
                $nilai = $nilaiMap->get($s->id);
                $nilaiTugas = $komponen['nilai_tugas'][$s->id] ?? null;
                $lengkap = NilaiService::komponenLengkap(
                    $nilaiTugas,
                    $komponen['rata_kuis'][$s->id] ?? null,
                    $nilai && $nilai->nilai_uts !== null ? (float) $nilai->nilai_uts : null,
                    $nilai && $nilai->nilai_uas !== null ? (float) $nilai->nilai_uas : null,
                );
                return (object) [
                    'siswa' => $s,
                    'nilai' => $nilai,
                    'nilai_tugas' => $nilaiTugas,
                    'rata_tugas' => $komponen['rata_tugas'][$s->id] ?? null,
                    'rata_kuis' => $komponen['rata_kuis'][$s->id] ?? null,
                    'remedial_terbaik' => $komponen['remedial'][$s->id] ?? null,
                    'lengkap' => $lengkap,
                    'kkm' => $pengajaran->kkm,
                    'tuntas' => $lengkap && $nilai ? $nilai->nilai_akhir >= $pengajaran->kkm : false,
                ];
            });
        }

        // Daftar siswa kelas dipakai banyak tampilan (absensi, tugas, rekap, dll).
        if ($pengajaran && $pengajaran->kelas_id) {
            $siswaKelas = Siswa::where('kelas_id', $pengajaran->kelas_id)
                ->orderBy('nama')
                ->get(['id', 'nis', 'nama', 'jenis_kelamin']);
        }

        // Data absensi hanya diperlukan di tab absensi.
        if ($subtab === 'absensi' && $pengajaran && $pengajaran->kelas_id) {
            // Rentang tanggal (bukan whereDate) agar index tetap terpakai;
            // batas atas eksklusif supaya cocok untuk kolom DATE (MySQL)
            // maupun datetime (SQLite).
            $tanggalAbsensiAkhir = \Carbon\Carbon::parse($tanggalAbsensi)->addDay()->toDateString();
            $absensiMap = Absensi::where('pengajaran_id', $pengajaran->id)
                ->where('tanggal', '>=', $tanggalAbsensi)
                ->where('tanggal', '<', $tanggalAbsensiAkhir)
                ->when($pertemuanAbsensi, fn ($q) => $q->where('pertemuan', $pertemuanAbsensi))
                ->get()
                ->keyBy('siswa_id');

            // Rekap jumlah H/S/I/A seluruh pertemuan yang sudah tercatat.
            $rekapAbsensi = Absensi::where('pengajaran_id', $pengajaran->id)
                ->selectRaw('siswa_id, status, COUNT(*) as jumlah')
                ->groupBy('siswa_id', 'status')
                ->get()
                ->groupBy('siswa_id')
                ->map(fn ($rows) => $rows->pluck('jumlah', 'status'));
        }

        // Wali kelas
        $waliKelas = Kelas::where('wali_kelas_id', $guru->id)->first();
        if ($waliKelas && $subtab === 'wali_kelas') {
            $pengajaranKelas = Pengajaran::with(['mapel', 'guru'])
                ->where('kelas_id', $waliKelas->id)
                ->whereHas('mapel', fn ($q) => $q->where('aktif_elearning', true))
                ->get();
            $nilaiKelas = Nilai::whereIn('pengajaran_id', $pengajaranKelas->pluck('id'))
                ->get()
                ->keyBy(fn ($n) => $n->pengajaran_id . ':' . $n->siswa_id);
            // Hitung komponen sekali untuk semua pengajaran di kelas ini.
            $komponenWali = NilaiService::komponenUntukPengajaranBanyak($pengajaranKelas->pluck('id')->all());
            $waliSiswaPage = $waliKelas->siswa()
                ->orderBy('nama')
                ->select(['id', 'nis', 'nama'])
                ->paginate(20)
                ->withQueryString();
            $rekapWali = collect($waliSiswaPage->items())->map(function ($s) use ($pengajaranKelas, $nilaiKelas, $komponenWali) {
                $items = $pengajaranKelas->map(function ($p) use ($s, $nilaiKelas, $komponenWali) {
                    $n = $nilaiKelas->get($p->id . ':' . $s->id);
                    $lengkap = NilaiService::komponenLengkap(
                        $komponenWali[$p->id]['nilai_tugas'][$s->id] ?? null,
                        $komponenWali[$p->id]['rata_kuis'][$s->id] ?? null,
                        $n && $n->nilai_uts !== null ? (float) $n->nilai_uts : null,
                        $n && $n->nilai_uas !== null ? (float) $n->nilai_uas : null,
                    );
                    return (object) [
                        'mapel' => $p->mapel->nama_mapel,
                        'kkm' => $p->kkm,
                        'nilai_akhir' => $lengkap ? $n?->nilai_akhir : null,
                        'tuntas' => $lengkap && $n ? $n->nilai_akhir >= $p->kkm : null,
                    ];
                });
                $ada = $items->filter(fn ($i) => $i->nilai_akhir !== null);
                $rata = $ada->count() ? round($ada->avg('nilai_akhir'), 2) : null;
                return (object) ['siswa' => $s, 'items' => $items, 'rata' => $rata];
            });
        }

        $kelasOptions = $kelasOptionsGuru;

        // Statistik & aktivitas terbaru untuk tab Dashboard, hanya untuk pengajaran
        // terpilih (kelas + mapel yang sedang dipilih), agar pindah kelas langsung
        // menampilkan data kelas tersebut saja.
        $stats = [
            'tugas_diberikan' => 0,
            'tugas_dikumpulkan' => 0,
            'tugas_belum_diperiksa' => 0,
            'kuis_total' => 0,
            'materi_total' => 0,
        ];
        $tugasTerbaru = collect();
        $kuisTerbaru = collect();
        $pengumpulanTerbaru = collect();
        if ($subtab === 'dashboard' && $pengajaran) {
            $pengajaranIds = collect([$pengajaran->id]);
            $stats['tugas_diberikan'] = Tugas::whereIn('pengajaran_id', $pengajaranIds)->count();
            $stats['tugas_dikumpulkan'] = PengumpulanTugas::whereHas('tugas', fn ($q) => $q->whereIn('pengajaran_id', $pengajaranIds))->count();
            $stats['tugas_belum_diperiksa'] = PengumpulanTugas::whereHas('tugas', fn ($q) => $q->whereIn('pengajaran_id', $pengajaranIds))->whereNull('nilai')->count();
            $stats['kuis_total'] = Kuis::whereIn('pengajaran_id', $pengajaranIds)->count();
            $stats['materi_total'] = Materi::whereIn('pengajaran_id', $pengajaranIds)->count();

            $tugasTerbaru = Tugas::with('pengajaran.mapel')->whereIn('pengajaran_id', $pengajaranIds)->latest()->take(5)->get();
            $kuisTerbaru = Kuis::with('pengajaran.mapel')->whereIn('pengajaran_id', $pengajaranIds)->latest()->take(5)->get();
            $pengumpulanTerbaru = PengumpulanTugas::with(['tugas.pengajaran.mapel', 'siswa'])
                ->whereHas('tugas', fn ($q) => $q->whereIn('pengajaran_id', $pengajaranIds))
                ->latest('dikumpulkan_pada')
                ->take(5)
                ->get();
        }

        return view('guru.dashboard', compact(
            'guru', 'tab', 'subtab', 'stats', 'tugasTerbaru', 'kuisTerbaru', 'pengumpulanTerbaru',
            'pengajaranList', 'pengajaran', 'materis', 'tugasList',
            'bankSoalList', 'kuisList', 'mapelOptions', 'selectedMapelId', 'selectedKuis', 'bankSoalForKuis',
            'rekapRows', 'siswaRekapPage', 'waliKelas', 'waliSiswaPage', 'rekapWali', 'kelasOptions',
            'kelasOptionsGuru', 'selectedKelasId', 'pengajaranOptions',
            'siswaKelas', 'absensiMap', 'rekapAbsensi', 'tanggalAbsensi', 'pertemuanAbsensi',
            'pertemuans', 'kursusPertemuan', 'tugasTanpaPertemuan', 'kuisTanpaPertemuan',
            'selectedTugas', 'subKelas'
        ));
    }

    public function storeMateri(Request $request)
    {
        $guru = $this->currentGuru();
        $data = $request->validate([
            'pengajaran_id' => ['required', 'exists:pengajaran,id'],
            'pertemuan' => ['required', 'integer', 'min:1'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png', 'max:5120'],
            'tautan' => ['nullable', 'url', 'max:255'],
        ]);

        $pengajaran = Pengajaran::where('id', $data['pengajaran_id'])->where('guru_id', $guru->id)->firstOrFail();
        $this->assertMapelAktif($pengajaran);
        $filePath = $request->hasFile('file') ? $request->file('file')->store('materi', 'public') : null;

        Materi::create([
            'pengajaran_id' => $pengajaran->id,
            'pertemuan' => $data['pertemuan'],
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'file_path' => $filePath,
            'tautan' => $data['tautan'] ?? null,
        ]);

        Pertemuan::firstOrCreate([
            'pengajaran_id' => $pengajaran->id,
            'nomor' => (int) $data['pertemuan'],
        ]);

        return back()->with('success', 'Materi berhasil diunggah.');
    }

    public function updateMateri(Request $request, Materi $materi)
    {
        $guru = $this->currentGuru();
        abort_if($materi->pengajaran->guru_id !== $guru->id, 403);
        $this->assertMapelAktif($materi->pengajaran);

        $data = $request->validate([
            'pertemuan' => ['required', 'integer', 'min:1', 'max:100'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png', 'max:5120'],
            'tautan' => ['nullable', 'url', 'max:255'],
        ]);

        if ($request->hasFile('file')) {
            if ($materi->file_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($materi->file_path);
            }
            $data['file_path'] = $request->file('file')->store('materi', 'public');
        }

        $materi->update([
            'pertemuan' => $data['pertemuan'],
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'tautan' => $data['tautan'] ?? null,
            'file_path' => $data['file_path'] ?? $materi->file_path,
        ]);

        Pertemuan::firstOrCreate([
            'pengajaran_id' => $materi->pengajaran_id,
            'nomor' => (int) $data['pertemuan'],
        ]);

        return back()->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroyMateri(Materi $materi)
    {
        $guru = $this->currentGuru();
        abort_if($materi->pengajaran->guru_id !== $guru->id, 403);
        if ($materi->file_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($materi->file_path);
        }
        $materi->delete();
        return back()->with('success', 'Materi berhasil dihapus.');
    }

    public function storeTugas(Request $request)
    {
        $guru = $this->currentGuru();
        $data = $request->validate([
            'pengajaran_id' => ['required', 'exists:pengajaran,id'],
            'pertemuan' => ['nullable', 'integer', 'min:1', 'max:100'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'batas_waktu' => ['required', 'date'],
        ]);

        $pengajaran = Pengajaran::where('id', $data['pengajaran_id'])->where('guru_id', $guru->id)->firstOrFail();
        $this->assertMapelAktif($pengajaran);
        $lampiranPath = $request->hasFile('lampiran') ? $request->file('lampiran')->store('tugas_lampiran', 'public') : null;

        Tugas::create([
            'pengajaran_id' => $pengajaran->id,
            'pertemuan' => $data['pertemuan'] ?? null,
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'lampiran' => $lampiranPath,
            'batas_waktu' => $data['batas_waktu'],
        ]);

        if (!empty($data['pertemuan'])) {
            Pertemuan::firstOrCreate([
                'pengajaran_id' => $pengajaran->id,
                'nomor' => (int) $data['pertemuan'],
            ]);
        }

        return back()->with('success', 'Tugas berhasil dibuat.');
    }

    public function updateTugas(Request $request, Tugas $tugas)
    {
        $guru = $this->currentGuru();
        abort_if($tugas->pengajaran->guru_id !== $guru->id, 403);
        $this->assertMapelAktif($tugas->pengajaran);

        $data = $request->validate([
            'pertemuan' => ['nullable', 'integer', 'min:1', 'max:100'],
            'judul' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'lampiran' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
            'batas_waktu' => ['required', 'date'],
        ]);

        if ($request->hasFile('lampiran')) {
            if ($tugas->lampiran) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($tugas->lampiran);
            }
            $data['lampiran'] = $request->file('lampiran')->store('tugas_lampiran', 'public');
        }

        $tugas->update([
            'pertemuan' => $data['pertemuan'] ?? null,
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'batas_waktu' => $data['batas_waktu'],
            'lampiran' => $data['lampiran'] ?? $tugas->lampiran,
        ]);

        if (!empty($data['pertemuan'])) {
            Pertemuan::firstOrCreate([
                'pengajaran_id' => $tugas->pengajaran_id,
                'nomor' => (int) $data['pertemuan'],
            ]);
        }

        return back()->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroyTugas(Tugas $tugas)
    {
        $guru = $this->currentGuru();
        abort_if($tugas->pengajaran->guru_id !== $guru->id, 403);
        if ($tugas->lampiran) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($tugas->lampiran);
        }
        $tugas->delete();
        return back()->with('success', 'Tugas berhasil dihapus.');
    }

    public function storePertemuan(Request $request)
    {
        $guru = $this->currentGuru();
        $data = $request->validate([
            'pengajaran_id' => ['required', 'exists:pengajaran,id'],
            'nomor' => ['required', 'integer', 'min:1', 'max:100'],
            'judul' => ['nullable', 'string', 'max:150'],
        ]);

        $pengajaran = Pengajaran::where('id', $data['pengajaran_id'])
            ->where('guru_id', $guru->id)
            ->firstOrFail();
        $this->assertMapelAktif($pengajaran);

        $pertemuan = Pertemuan::firstOrNew([
            'pengajaran_id' => $pengajaran->id,
            'nomor' => (int) $data['nomor'],
        ]);

        if (isset($data['judul']) && $data['judul'] !== '') {
            $pertemuan->judul = $data['judul'];
        }
        $pertemuan->save();

        return back()->with('success', 'Pertemuan ' . $pertemuan->nomor . ' disimpan.');
    }

    public function updatePertemuan(Request $request, Pertemuan $pertemuan)
    {
        $guru = $this->currentGuru();
        abort_if($pertemuan->pengajaran->guru_id !== $guru->id, 403);

        $data = $request->validate([
            'judul' => ['nullable', 'string', 'max:150'],
        ]);

        $pertemuan->update(['judul' => $data['judul'] ?? null]);

        return back()->with('success', 'Topik pertemuan diperbarui.');
    }

    public function destroyPertemuan(Pertemuan $pertemuan)
    {
        $guru = $this->currentGuru();
        abort_if($pertemuan->pengajaran->guru_id !== $guru->id, 403);

        $masihBerisi = Materi::where('pengajaran_id', $pertemuan->pengajaran_id)
            ->where('pertemuan', $pertemuan->nomor)
            ->exists()
            || Tugas::where('pengajaran_id', $pertemuan->pengajaran_id)
                ->where('pertemuan', $pertemuan->nomor)
                ->exists()
            || Kuis::where('pengajaran_id', $pertemuan->pengajaran_id)
                ->where('pertemuan', $pertemuan->nomor)
                ->exists();

        if ($masihBerisi) {
            return back()->withErrors([
                'pertemuan' => 'Pertemuan ' . $pertemuan->nomor . ' masih memiliki materi, tugas, atau kuis. Pindahkan atau hapus isinya lebih dulu.',
            ]);
        }

        $pertemuan->delete();

        return back()->with('success', 'Pertemuan ' . $pertemuan->nomor . ' dihapus.');
    }

    public function nilaiPengumpulan(Request $request, PengumpulanTugas $pengumpulan)
    {
        $guru = $this->currentGuru();
        abort_if($pengumpulan->tugas->pengajaran->guru_id !== $guru->id, 403);
        $data = $request->validate([
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
            'komentar' => ['nullable', 'string', 'max:500'],
        ]);
        $pengumpulan->update(['nilai' => $data['nilai'], 'komentar' => $data['komentar'] ?? null]);
        NilaiService::recalc((int) $pengumpulan->tugas->pengajaran_id, (int) $pengumpulan->siswa_id);
        return back()->with('success', 'Nilai dan komentar pengumpulan tugas disimpan.');
    }

    public function storeBankSoal(Request $request)
    {
        $guru = $this->currentGuru();
        $data = $request->validate([
            'mapel_id' => ['required', 'exists:mapel,id'],
            'jenis' => ['required', 'in:pilihan_ganda,isian_singkat'],
            'pertanyaan' => ['required', 'string'],
            'opsi_a' => ['nullable', 'string', 'max:255'],
            'opsi_b' => ['nullable', 'string', 'max:255'],
            'opsi_c' => ['nullable', 'string', 'max:255'],
            'opsi_d' => ['nullable', 'string', 'max:255'],
            'kunci_jawaban' => ['required', 'string', 'max:255'],
        ]);

        $mengajarMapel = Pengajaran::where('guru_id', $guru->id)->where('mapel_id', $data['mapel_id'])->exists();
        abort_unless($mengajarMapel, 403, 'Anda tidak mengampu mapel ini.');
        $mapel = \App\Models\Mapel::findOrFail($data['mapel_id']);
        abort_if(!$mapel->aktif_elearning, 403, 'Mata pelajaran ini di luar 5 mapel fokus e-learning.');

        if ($data['jenis'] === 'pilihan_ganda') {
            $request->validate([
                'opsi_a' => ['required', 'string', 'max:255'],
                'opsi_b' => ['required', 'string', 'max:255'],
                'opsi_c' => ['required', 'string', 'max:255'],
                'opsi_d' => ['required', 'string', 'max:255'],
                'kunci_jawaban' => ['required', 'in:A,B,C,D,a,b,c,d'],
            ]);
            $data['kunci_jawaban'] = strtoupper($data['kunci_jawaban']);
        }

        BankSoal::create([
            'guru_id' => $guru->id,
            'mapel_id' => $data['mapel_id'],
            'jenis' => $data['jenis'],
            'pertanyaan' => $data['pertanyaan'],
            'opsi_a' => $data['opsi_a'] ?? null,
            'opsi_b' => $data['opsi_b'] ?? null,
            'opsi_c' => $data['opsi_c'] ?? null,
            'opsi_d' => $data['opsi_d'] ?? null,
            'kunci_jawaban' => $data['kunci_jawaban'],
        ]);

        return redirect()->route('guru.dashboard', ['tab' => 'bank_soal', 'mapel_id' => $data['mapel_id']])
            ->with('success', 'Soal berhasil ditambahkan ke bank soal.');
    }

    public function destroyBankSoal(BankSoal $bankSoal)
    {
        $guru = $this->currentGuru();
        abort_if($bankSoal->guru_id !== $guru->id, 403);
        $mapelId = $bankSoal->mapel_id;
        $bankSoal->delete();
        return redirect()->route('guru.dashboard', ['tab' => 'bank_soal', 'mapel_id' => $mapelId])
            ->with('success', 'Soal berhasil dihapus dari bank soal.');
    }

    public function storeKuis(Request $request)
    {
        $guru = $this->currentGuru();
        $data = $request->validate([
            'pengajaran_id' => ['required', 'exists:pengajaran,id'],
            'pertemuan' => ['nullable', 'integer', 'min:1', 'max:100'],
            'judul' => ['required', 'string', 'max:150'],
            'durasi_menit' => ['required', 'integer', 'min:1', 'max:300'],
            'jadwal_mulai' => ['required', 'date'],
            'jadwal_selesai' => ['required', 'date', 'after:jadwal_mulai'],
        ]);
        $pengajaran = Pengajaran::where('id', $data['pengajaran_id'])->where('guru_id', $guru->id)->firstOrFail();
        $this->assertMapelAktif($pengajaran);
        Kuis::create([
            'pengajaran_id' => $pengajaran->id,
            'pertemuan' => $data['pertemuan'] ?? null,
            'judul' => $data['judul'],
            'durasi_menit' => $data['durasi_menit'],
            'jadwal_mulai' => $data['jadwal_mulai'],
            'jadwal_selesai' => $data['jadwal_selesai'],
        ]);

        if (!empty($data['pertemuan'])) {
            Pertemuan::firstOrCreate([
                'pengajaran_id' => $pengajaran->id,
                'nomor' => (int) $data['pertemuan'],
            ]);
        }

        return back()->with('success', 'Kuis berhasil dibuat. Tambahkan soal dari bank soal.');
    }

    public function updateKuis(Request $request, Kuis $kuis)
    {
        $guru = $this->currentGuru();
        abort_if($kuis->pengajaran->guru_id !== $guru->id, 403);
        $this->assertMapelAktif($kuis->pengajaran);

        $data = $request->validate([
            'pertemuan' => ['nullable', 'integer', 'min:1', 'max:100'],
            'judul' => ['required', 'string', 'max:150'],
            'durasi_menit' => ['required', 'integer', 'min:1', 'max:300'],
            'jadwal_mulai' => ['required', 'date'],
            'jadwal_selesai' => ['required', 'date', 'after:jadwal_mulai'],
        ]);

        $kuis->update([
            'pertemuan' => $data['pertemuan'] ?? null,
            'judul' => $data['judul'],
            'durasi_menit' => $data['durasi_menit'],
            'jadwal_mulai' => $data['jadwal_mulai'],
            'jadwal_selesai' => $data['jadwal_selesai'],
        ]);

        if (!empty($data['pertemuan'])) {
            Pertemuan::firstOrCreate([
                'pengajaran_id' => $kuis->pengajaran_id,
                'nomor' => (int) $data['pertemuan'],
            ]);
        }

        return back()->with('success', 'Kuis berhasil diperbarui.');
    }

    public function destroyKuis(Kuis $kuis)
    {
        $guru = $this->currentGuru();
        abort_if($kuis->pengajaran->guru_id !== $guru->id, 403);
        $kuis->delete();
        return back()->with('success', 'Kuis berhasil dihapus.');
    }

    public function storeSoalKuis(Request $request, Kuis $kuis)
    {
        $guru = $this->currentGuru();
        abort_if($kuis->pengajaran->guru_id !== $guru->id, 403);
        $data = $request->validate([
            'bank_soal_id' => ['required', 'exists:bank_soal,id'],
            'bobot' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
        $bankSoal = BankSoal::where('id', $data['bank_soal_id'])->where('guru_id', $guru->id)->where('mapel_id', $kuis->pengajaran->mapel_id)->firstOrFail();
        $exists = SoalKuis::where('kuis_id', $kuis->id)->where('bank_soal_id', $bankSoal->id)->exists();
        if ($exists) {
            return back()->withErrors(['bank_soal_id' => 'Soal ini sudah ditambahkan ke kuis.']);
        }
        SoalKuis::create(['kuis_id' => $kuis->id, 'bank_soal_id' => $bankSoal->id, 'bobot' => $data['bobot']]);
        return redirect()->route('guru.dashboard', ['tab' => 'kuis', 'pengajaran_id' => $kuis->pengajaran_id, 'kuis_id' => $kuis->id])
            ->with('success', 'Soal berhasil ditambahkan ke kuis.');
    }

    public function destroySoalKuis(SoalKuis $soalKuis)
    {
        $guru = $this->currentGuru();
        abort_if($soalKuis->kuis->pengajaran->guru_id !== $guru->id, 403);
        $kuis = $soalKuis->kuis;
        $soalKuis->delete();
        return redirect()->route('guru.dashboard', ['tab' => 'kuis', 'pengajaran_id' => $kuis->pengajaran_id, 'kuis_id' => $kuis->id])
            ->with('success', 'Soal dihapus dari kuis.');
    }

    public function storeNilai(Request $request)
    {
        $guru = $this->currentGuru();
        $data = $request->validate([
            'pengajaran_id' => ['required', 'exists:pengajaran,id'],
            'siswa_id' => ['required', 'exists:siswa,id'],
            'nilai_tugas_luring' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai_uts' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'nilai_uas' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        $pengajaran = Pengajaran::where('id', $data['pengajaran_id'])->where('guru_id', $guru->id)->firstOrFail();
        $this->assertMapelAktif($pengajaran);
        $siswa = Siswa::where('id', $data['siswa_id'])->where('kelas_id', $pengajaran->kelas_id)->firstOrFail();

        Nilai::updateOrCreate(
            ['pengajaran_id' => $pengajaran->id, 'siswa_id' => $siswa->id],
            [
                'nilai_tugas_luring' => $data['nilai_tugas_luring'] ?? null,
                'nilai_uts' => $data['nilai_uts'] ?? null,
                'nilai_uas' => $data['nilai_uas'] ?? null,
            ]
        );

        // Nilai akhir terpadu: rata-rata komponen yang tersedia
        // (tugas online, kuis, luring, UTS, UAS); remedial terbaik menggantikan bila lebih tinggi.
        NilaiService::recalc((int) $pengajaran->id, (int) $siswa->id);

        return redirect()->route('guru.dashboard', ['tab' => 'rekap', 'pengajaran_id' => $pengajaran->id])
            ->with('success', 'Nilai siswa berhasil disimpan.');
    }

    public function exportRekap(Request $request)
    {
        $guru = $this->currentGuru();
        $pengajaran = Pengajaran::with(['mapel', 'kelas'])->where('id', $request->query('pengajaran_id'))->where('guru_id', $guru->id)->firstOrFail();
        $this->assertMapelAktif($pengajaran);
        $siswaKelas = Siswa::where('kelas_id', $pengajaran->kelas_id)->orderBy('nama')->get(['id', 'nis', 'nama']);
        $nilaiMap = Nilai::where('pengajaran_id', $pengajaran->id)->get()->keyBy('siswa_id');
        $komponen = NilaiService::komponenUntukPengajaran((int) $pengajaran->id);

        $rows = [['NIS', 'Nama', 'Nilai Tugas', 'Ulangan Harian', 'Tugas Luring', 'UTS', 'UAS', 'Remedial Terbaik', 'Nilai Akhir', 'KKM', 'Status']];
        foreach ($siswaKelas as $s) {
            $n = $nilaiMap->get($s->id);
            $adaKomponen = $n !== null
                || isset($komponen['rata_tugas'][$s->id])
                || isset($komponen['rata_kuis'][$s->id]);
            $lengkap = NilaiService::komponenLengkap(
                $komponen['nilai_tugas'][$s->id] ?? null,
                $komponen['rata_kuis'][$s->id] ?? null,
                $n && $n->nilai_uts !== null ? (float) $n->nilai_uts : null,
                $n && $n->nilai_uas !== null ? (float) $n->nilai_uas : null,
            );
            $akhir = $lengkap && $n ? (float) $n->nilai_akhir : null;
            $status = !$adaKomponen ? 'Belum ada nilai' : (!$lengkap ? 'Belum lengkap' : ($akhir >= $pengajaran->kkm ? 'Tuntas' : 'Remedial'));
            $rows[] = [
                (string) $s->nis,
                $s->nama,
                $komponen['nilai_tugas'][$s->id] ?? null,
                $komponen['rata_kuis'][$s->id] ?? null,
                $n?->nilai_tugas_luring !== null && $n !== null ? (float) $n->nilai_tugas_luring : null,
                $n?->nilai_uts !== null && $n !== null ? (float) $n->nilai_uts : null,
                $n?->nilai_uas !== null && $n !== null ? (float) $n->nilai_uas : null,
                $komponen['remedial'][$s->id] ?? null,
                $akhir,
                (int) $pengajaran->kkm,
                $status,
            ];
        }

        $filename = 'rekap_nilai_' . str_replace(' ', '_', $pengajaran->mapel->nama_mapel) . '_' . str_replace([' ', '.'], '_', $pengajaran->kelas->nama_kelas) . '.xlsx';

        return response(XlsxWriter::write($rows), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function exportRekapWali(Request $request)
    {
        $guru = $this->currentGuru();
        $waliKelas = Kelas::where('wali_kelas_id', $guru->id)->firstOrFail();
        $pengajaranKelas = Pengajaran::with(['mapel'])
            ->where('kelas_id', $waliKelas->id)
            ->whereHas('mapel', fn ($q) => $q->where('aktif_elearning', true))
            ->get();
        $nilaiKelas = Nilai::whereIn('pengajaran_id', $pengajaranKelas->pluck('id'))
            ->get()
            ->keyBy(fn ($n) => $n->pengajaran_id . ':' . $n->siswa_id);
        $siswaKelas = Siswa::where('kelas_id', $waliKelas->id)->orderBy('nama')->get(['id', 'nis', 'nama']);

        // Sama seperti tampilan wali kelas: nilai akhir hanya dihitung bila
        // keempat komponen terisi; sel dibiarkan kosong bila belum lengkap.
        $komponenWali = NilaiService::komponenUntukPengajaranBanyak($pengajaranKelas->pluck('id')->all());

        $header = ['NIS', 'Nama'];
        foreach ($pengajaranKelas as $p) {
            $header[] = $p->mapel->nama_mapel;
        }
        $header[] = 'Rata-rata';
        $rows = [$header];

        foreach ($siswaKelas as $s) {
            $row = [(string) $s->nis, $s->nama];
            $vals = [];
            foreach ($pengajaranKelas as $p) {
                $n = $nilaiKelas->get($p->id . ':' . $s->id);
                $k = $komponenWali[$p->id] ?? ['nilai_tugas' => [], 'rata_kuis' => []];
                $lengkap = NilaiService::komponenLengkap(
                    $k['nilai_tugas'][$s->id] ?? null,
                    $k['rata_kuis'][$s->id] ?? null,
                    $n && $n->nilai_uts !== null ? (float) $n->nilai_uts : null,
                    $n && $n->nilai_uas !== null ? (float) $n->nilai_uas : null,
                );
                $akhir = $lengkap && $n ? (float) $n->nilai_akhir : null;
                $row[] = $akhir;
                if ($akhir !== null) $vals[] = $akhir;
            }
            $row[] = count($vals) ? round(array_sum($vals) / count($vals), 2) : null;
            $rows[] = $row;
        }

        $filename = 'rekap_wali_kelas_' . str_replace([' ', '.'], '_', $waliKelas->nama_kelas) . '.xlsx';

        return response(XlsxWriter::write($rows), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function storeRemedial(Request $request)
    {
        $guru = $this->currentGuru();
        $data = $request->validate([
            'nilai_id' => ['required', 'exists:nilai,id'],
            'tugas_remedial' => ['required', 'string'],
        ]);

        $nilai = Nilai::with('pengajaran')->findOrFail($data['nilai_id']);
        abort_if($nilai->pengajaran->guru_id !== $guru->id, 403);

        Remedial::create([
            'nilai_id' => $nilai->id,
            'tugas_remedial' => $data['tugas_remedial'],
            'status' => 'ditugaskan',
        ]);

        return redirect()->route('guru.dashboard', ['tab' => 'remedial', 'pengajaran_id' => $nilai->pengajaran_id])
            ->with('success', 'Remedial berhasil ditugaskan.');
    }

    public function nilaiRemedial(Request $request, Remedial $remedial)
    {
        $guru = $this->currentGuru();
        abort_if($remedial->nilai->pengajaran->guru_id !== $guru->id, 403);
        $data = $request->validate([
            'nilai_remedial' => ['required', 'numeric', 'min:0', 'max:100'],
            'status' => ['nullable', 'in:ditugaskan,dikumpulkan,selesai'],
        ]);
        // Menginput nilai remedial otomatis menutup remedial (selesai)
        // dan menghitung ulang nilai akhir + rekap.
        $data['status'] = 'selesai';
        $remedial->update($data);
        NilaiService::recalc((int) $remedial->nilai->pengajaran_id, (int) $remedial->nilai->siswa_id);
        return back()->with('success', 'Nilai remedial disimpan; nilai akhir dan rekap diperbarui otomatis.');
    }

    public function storeAbsensi(Request $request)
    {
        $data = $request->validate([
            'pengajaran_id' => ['required', 'exists:pengajaran,id'],
            'tanggal' => ['required', 'date'],
            'pertemuan' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'array'],
            'status.*' => ['required', 'in:H,S,I,A'],
            'keterangan' => ['nullable', 'array'],
            'keterangan.*' => ['nullable', 'string', 'max:150'],
        ]);

        $guru = $this->currentGuru();
        $pengajaran = Pengajaran::where('id', $data['pengajaran_id'])->where('guru_id', $guru->id)->firstOrFail();
        if (!$pengajaran->kelas_id) {
            return back()->with('error', 'Pengajaran belum ditetapkan ke kelas.');
        }

        $pertemuan = (int) $data['pertemuan'];
        $tanggal = \Carbon\Carbon::parse($data['tanggal'])->toDateString();
        $tanggalAkhir = \Carbon\Carbon::parse($tanggal)->addDay()->toDateString();

        DB::transaction(function () use ($data, $pengajaran, $pertemuan, $tanggal, $tanggalAkhir) {
            foreach ($data['status'] as $siswaId => $status) {
                $siswa = Siswa::where('id', $siswaId)->where('kelas_id', $pengajaran->kelas_id)->first();
                if (!$siswa) continue;

                // Cocokkan baris lama berdasarkan tanggal + pertemuan.
                // Memakai rentang tanggal (bukan whereDate) agar index
                // tanggal terpakai dan tetap cocok di SQLite/MySQL.
                $absensi = Absensi::where('pengajaran_id', $pengajaran->id)
                    ->where('siswa_id', $siswa->id)
                    ->where('pertemuan', $pertemuan)
                    ->where('tanggal', '>=', $tanggal)
                    ->where('tanggal', '<', $tanggalAkhir)
                    ->first() ?? new Absensi([
                        'pengajaran_id' => $pengajaran->id,
                        'siswa_id' => $siswa->id,
                        'tanggal' => $tanggal,
                        'pertemuan' => $pertemuan,
                    ]);
                $absensi->fill([
                    'status' => $status,
                    'keterangan' => $data['keterangan'][$siswaId] ?? null,
                ]);
                $absensi->save();
            }
        });

        return redirect()->route('guru.dashboard', [
            'tab' => 'absensi',
            'kelas_id' => $pengajaran->kelas_id,
            'pengajaran_id' => $pengajaran->id,
            'tanggal' => $tanggal,
            'pertemuan' => $pertemuan,
        ])->with('success', 'Absensi berhasil disimpan.');
    }

    // ==================== RAPOR PER SISWA (WALI KELAS) ====================
    public function showRapor(Siswa $siswa)
    {
        $guru = $this->currentGuru();
        $waliKelas = Kelas::where('wali_kelas_id', $guru->id)->first();
        abort_unless($waliKelas && $siswa->kelas_id === $waliKelas->id, 403, 'Anda bukan wali kelas siswa ini.');

        $siswa->load('kelas.waliKelas');
        $pengajaranList = Pengajaran::with(['mapel', 'guru', 'tahunAjaran'])
            ->where('kelas_id', $siswa->kelas_id)
            ->whereHas('mapel', fn ($q) => $q->where('aktif_elearning', true))
            ->get();

        $nilaiMap = Nilai::where('siswa_id', $siswa->id)
            ->whereIn('pengajaran_id', $pengajaranList->pluck('id'))
            ->get()
            ->keyBy('pengajaran_id');

        $komponen = NilaiService::komponenUntukSiswa($siswa->id, $pengajaranList->pluck('id')->all());

        $barisRapor = $pengajaranList->map(function ($p) use ($nilaiMap, $komponen) {
            $n = $nilaiMap->get($p->id);
            $k = $komponen[$p->id] ?? ['nilai_tugas' => null, 'rata_kuis' => null, 'remedial' => null];
            $lengkap = $n ? NilaiService::komponenLengkap(
                $k['nilai_tugas'],
                $k['rata_kuis'],
                $n->nilai_uts !== null ? (float) $n->nilai_uts : null,
                $n->nilai_uas !== null ? (float) $n->nilai_uas : null,
            ) : false;
            $akhir = $lengkap ? (float) $n->nilai_akhir : null;

            return (object) [
                'mapel' => $p->mapel->nama_mapel,
                'guru' => $p->guru->nama,
                'kkm' => $p->kkm,
                'nilai_tugas' => $k['nilai_tugas'],
                'nilai_harian' => $k['rata_kuis'],
                'nilai_uts' => $n?->nilai_uts,
                'nilai_uas' => $n?->nilai_uas,
                'remedial' => $k['remedial'],
                'nilai_akhir' => $akhir,
                'lengkap' => $lengkap,
                'tuntas' => $lengkap ? $akhir >= $p->kkm : null,
            ];
        });

        $ta = $pengajaranList->first()?->tahunAjaran;
        $kembaliUrl = route('guru.dashboard', ['tab' => 'wali_kelas']);

        return view('shared.rapor', compact('siswa', 'barisRapor', 'ta', 'kembaliUrl'));
    }

    // ==================== PENGATURAN (PROFIL SENDIRI) ====================
    public function updateProfil(Request $request)
    {
        $guru = $this->currentGuru();
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'nip' => ['nullable', 'string', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ]);

        $user->update(['name' => $data['name'], 'email' => $data['email']]);
        $guru->update([
            'nama' => $data['name'],
            'nip' => $data['nip'] ?? null,
            'no_hp' => $data['no_hp'] ?? null,
        ]);

        return redirect()->route('guru.dashboard', ['tab' => 'pengaturan'])
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Auth::user()->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('guru.dashboard', ['tab' => 'pengaturan'])
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
