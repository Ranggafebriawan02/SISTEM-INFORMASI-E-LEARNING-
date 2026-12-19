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
use App\Models\Pengumuman;
use App\Models\Remedial;
use App\Models\Siswa;
use App\Models\SoalKuis;
use App\Models\Tugas;
use App\Services\NilaiService;
use App\Support\XlsxWriter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $tab = $request->query('tab', 'materi');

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

        $pengajaran = $pengajaranOptions->firstWhere('id', (int) $requestedPengajaranId)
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
        $waliKelas = null;
        $rekapWali = collect();
        $pengumumans = collect();
        $siswaKelas = collect();
        $absensiMap = collect();
        $tanggalAbsensi = $request->query('tanggal', now()->toDateString());
        $pertemuanAbsensi = $request->query('pertemuan');

        if ($pengajaran) {
            $materis = Materi::where('pengajaran_id', $pengajaran->id)
                ->orderBy('pertemuan')
                ->orderByDesc('id')
                ->get();

            $tugasList = Tugas::with(['pengumpulan.siswa'])
                ->where('pengajaran_id', $pengajaran->id)
                ->orderByDesc('id')
                ->get();

            $kuisList = Kuis::withCount(['soalKuis', 'hasilKuis'])
                ->where('pengajaran_id', $pengajaran->id)
                ->orderByDesc('id')
                ->get();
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
            $selectedKuis = Kuis::with(['soalKuis.bankSoal', 'hasilKuis.siswa'])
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
        if ($pengajaran && in_array($tab, ['rekap', 'remedial'])) {
            $siswaKelas = Siswa::where('kelas_id', $pengajaran->kelas_id)->orderBy('nama')->get();
            $nilaiMap = Nilai::with('remedials')
                ->where('pengajaran_id', $pengajaran->id)
                ->get()
                ->keyBy('siswa_id');
            $komponen = NilaiService::komponenUntukPengajaran((int) $pengajaran->id);
            $rekapRows = $siswaKelas->map(function ($s) use ($nilaiMap, $pengajaran, $komponen) {
                $nilai = $nilaiMap->get($s->id);
                return (object) [
                    'siswa' => $s,
                    'nilai' => $nilai,
                    'rata_tugas' => $komponen['rata_tugas'][$s->id] ?? null,
                    'rata_kuis' => $komponen['rata_kuis'][$s->id] ?? null,
                    'remedial_terbaik' => $komponen['remedial'][$s->id] ?? null,
                    'kkm' => $pengajaran->kkm,
                    'tuntas' => $nilai ? $nilai->nilai_akhir >= $pengajaran->kkm : false,
                ];
            });
        }

        // Absensi / data siswa
        if ($pengajaran && $pengajaran->kelas_id) {
            $siswaKelas = Siswa::where('kelas_id', $pengajaran->kelas_id)->orderBy('nama')->get();
            $absensiMap = Absensi::where('pengajaran_id', $pengajaran->id)
                ->whereDate('tanggal', $tanggalAbsensi)
                ->get()
                ->keyBy('siswa_id');
        }

        // Wali kelas
        $waliKelas = Kelas::with('siswa')->where('wali_kelas_id', $guru->id)->first();
        if ($waliKelas && $tab === 'wali_kelas') {
            $pengajaranKelas = Pengajaran::with(['mapel', 'guru'])
                ->where('kelas_id', $waliKelas->id)
                ->whereHas('mapel', fn ($q) => $q->where('aktif_elearning', true))
                ->get();
            $nilaiKelas = Nilai::whereIn('pengajaran_id', $pengajaranKelas->pluck('id'))->get();
            $rekapWali = $waliKelas->siswa->sortBy('nama')->values()->map(function ($s) use ($pengajaranKelas, $nilaiKelas) {
                $items = $pengajaranKelas->map(function ($p) use ($s, $nilaiKelas) {
                    $n = $nilaiKelas->first(fn ($x) => $x->pengajaran_id == $p->id && $x->siswa_id == $s->id);
                    return (object) [
                        'mapel' => $p->mapel->nama_mapel,
                        'kkm' => $p->kkm,
                        'nilai_akhir' => $n?->nilai_akhir,
                        'tuntas' => $n ? $n->nilai_akhir >= $p->kkm : null,
                    ];
                });
                $ada = $items->filter(fn ($i) => $i->nilai_akhir !== null);
                $rata = $ada->count() ? round($ada->avg('nilai_akhir'), 2) : null;
                return (object) ['siswa' => $s, 'items' => $items, 'rata' => $rata];
            });
        }

        if ($tab === 'pengumuman') {
            $pengumumans = Pengumuman::with(['user', 'kelas'])
                ->where(function ($q) use ($guru) {
                    $q->whereNull('kelas_id')
                      ->orWhereIn('kelas_id', $guru->pengajaran()->pluck('kelas_id'));
                })
                ->latest()->get();
        }

        $kelasOptions = $kelasOptionsGuru; // untuk form pengumuman

        return view('guru.dashboard', compact(
            'guru', 'tab', 'pengajaranList', 'pengajaran', 'materis', 'tugasList',
            'bankSoalList', 'kuisList', 'mapelOptions', 'selectedMapelId', 'selectedKuis', 'bankSoalForKuis',
            'rekapRows', 'waliKelas', 'rekapWali', 'pengumumans', 'kelasOptions',
            'kelasOptionsGuru', 'selectedKelasId', 'pengajaranOptions',
            'siswaKelas', 'absensiMap', 'tanggalAbsensi', 'pertemuanAbsensi'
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

        return back()->with('success', 'Materi berhasil diunggah.');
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
            'judul' => $data['judul'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'lampiran' => $lampiranPath,
            'batas_waktu' => $data['batas_waktu'],
        ]);

        return back()->with('success', 'Tugas berhasil dibuat.');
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
            'judul' => ['required', 'string', 'max:150'],
            'durasi_menit' => ['required', 'integer', 'min:1', 'max:300'],
            'jadwal_mulai' => ['required', 'date'],
            'jadwal_selesai' => ['required', 'date', 'after:jadwal_mulai'],
        ]);
        $pengajaran = Pengajaran::where('id', $data['pengajaran_id'])->where('guru_id', $guru->id)->firstOrFail();
        $this->assertMapelAktif($pengajaran);
        Kuis::create([
            'pengajaran_id' => $pengajaran->id,
            'judul' => $data['judul'],
            'durasi_menit' => $data['durasi_menit'],
            'jadwal_mulai' => $data['jadwal_mulai'],
            'jadwal_selesai' => $data['jadwal_selesai'],
        ]);
        return redirect()->route('guru.dashboard', ['tab' => 'kuis', 'pengajaran_id' => $pengajaran->id])
            ->with('success', 'Kuis berhasil dibuat. Tambahkan soal dari bank soal.');
    }

    public function destroyKuis(Kuis $kuis)
    {
        $guru = $this->currentGuru();
        abort_if($kuis->pengajaran->guru_id !== $guru->id, 403);
        $pengajaranId = $kuis->pengajaran_id;
        $kuis->delete();
        return redirect()->route('guru.dashboard', ['tab' => 'kuis', 'pengajaran_id' => $pengajaranId])
            ->with('success', 'Kuis berhasil dihapus.');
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
        $siswaKelas = Siswa::where('kelas_id', $pengajaran->kelas_id)->orderBy('nama')->get();
        $nilaiMap = Nilai::where('pengajaran_id', $pengajaran->id)->get()->keyBy('siswa_id');
        $komponen = NilaiService::komponenUntukPengajaran((int) $pengajaran->id);

        $rows = [['NIS', 'Nama', 'Rata-rata Tugas Online', 'Rata-rata Kuis', 'Tugas/Luring', 'UTS', 'UAS', 'Remedial Terbaik', 'Nilai Akhir', 'KKM', 'Status']];
        foreach ($siswaKelas as $s) {
            $n = $nilaiMap->get($s->id);
            $adaKomponen = $n !== null
                || isset($komponen['rata_tugas'][$s->id])
                || isset($komponen['rata_kuis'][$s->id]);
            $akhir = $adaKomponen ? (float) ($n?->nilai_akhir ?? 0) : null;
            $status = $akhir === null ? 'Belum ada nilai' : ($akhir >= $pengajaran->kkm ? 'Tuntas' : 'Remedial');
            $rows[] = [
                (string) $s->nis,
                $s->nama,
                $komponen['rata_tugas'][$s->id] ?? null,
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
        $nilaiKelas = Nilai::whereIn('pengajaran_id', $pengajaranKelas->pluck('id'))->get();
        $siswaKelas = Siswa::where('kelas_id', $waliKelas->id)->orderBy('nama')->get();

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
                $n = $nilaiKelas->first(fn ($x) => $x->pengajaran_id == $p->id && $x->siswa_id == $s->id);
                $row[] = $n ? (float) $n->nilai_akhir : null;
                if ($n) $vals[] = (float) $n->nilai_akhir;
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
            'pertemuan' => ['nullable', 'integer', 'min:1', 'max:100'],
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

        foreach ($data['status'] as $siswaId => $status) {
            $siswa = Siswa::where('id', $siswaId)->where('kelas_id', $pengajaran->kelas_id)->first();
            if (!$siswa) continue;
            Absensi::updateOrCreate(
                [
                    'pengajaran_id' => $pengajaran->id,
                    'siswa_id' => $siswa->id,
                    'tanggal' => $data['tanggal'],
                ],
                [
                    'pertemuan' => $data['pertemuan'] ?? null,
                    'status' => $status,
                    'keterangan' => $data['keterangan'][$siswaId] ?? null,
                ]
            );
        }

        return redirect()->route('guru.dashboard', [
            'tab' => 'absensi',
            'kelas_id' => $pengajaran->kelas_id,
            'pengajaran_id' => $pengajaran->id,
            'tanggal' => $data['tanggal'],
            'pertemuan' => $data['pertemuan'] ?? null,
        ])->with('success', 'Absensi berhasil disimpan.');
    }

    public function storePengumuman(Request $request)
    {
        $guru = $this->currentGuru();
        $data = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
        ]);

        // guru hanya boleh umum atau kelas yang dia ajar
        if (!empty($data['kelas_id'])) {
            $ok = $guru->pengajaran()->where('kelas_id', $data['kelas_id'])->exists();
            abort_unless($ok, 403);
        }

        Pengumuman::create([
            'user_id' => Auth::id(),
            'kelas_id' => $data['kelas_id'] ?? null,
            'judul' => $data['judul'],
            'isi' => $data['isi'],
        ]);

        return redirect()->route('guru.dashboard', ['tab' => 'pengumuman', 'pengajaran_id' => $request->query('pengajaran_id')])
            ->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function destroyPengumuman(Pengumuman $pengumuman)
    {
        $guru = $this->currentGuru();
        abort_if($pengumuman->user_id !== Auth::id(), 403);
        $pengumuman->delete();
        return redirect()->route('guru.dashboard', ['tab' => 'pengumuman'])->with('success', 'Pengumuman dihapus.');
    }
}
