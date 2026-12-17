<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Materi;
use App\Models\Nilai;
use App\Models\Pengajaran;
use App\Models\PengumpulanTugas;
use App\Models\Pengumuman;
use App\Models\Remedial;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    private function currentSiswa(): Siswa
    {
        return Siswa::with('kelas')->where('user_id', Auth::id())->firstOrFail();
    }

    public function dashboard(Request $request)
    {
        $siswa = $this->currentSiswa();
        $tab = $request->query('tab', 'mapel');

        $pengajaranList = Pengajaran::with(['mapel', 'guru', 'tahunAjaran'])
            ->where('kelas_id', $siswa->kelas_id)
            ->get();

        $pengajaranIds = $pengajaranList->pluck('id');

        $materis = Materi::with(['pengajaran.mapel'])
            ->whereIn('pengajaran_id', $pengajaranIds)
            ->orderBy('pertemuan')
            ->orderByDesc('id')
            ->get();

        $tugasList = Tugas::with(['pengajaran.mapel', 'pengumpulan' => fn ($q) => $q->where('siswa_id', $siswa->id)])
            ->whereIn('pengajaran_id', $pengajaranIds)
            ->orderByDesc('id')
            ->get();

        $kuisList = Kuis::with(['pengajaran.mapel', 'hasilKuis' => fn ($q) => $q->where('siswa_id', $siswa->id)])
            ->withCount('soalKuis')
            ->whereIn('pengajaran_id', $pengajaranIds)
            ->orderByDesc('jadwal_mulai')
            ->get();

        $pengumumans = Pengumuman::with(['user', 'kelas'])
            ->where(function ($q) use ($siswa) {
                $q->whereNull('kelas_id')->orWhere('kelas_id', $siswa->kelas_id);
            })
            ->latest()->take(20)->get();

        $remedials = Remedial::with(['nilai.pengajaran.mapel'])
            ->whereHas('nilai', fn ($q) => $q->where('siswa_id', $siswa->id))
            ->latest()->get();

        $nilaiList = Nilai::with(['pengajaran.mapel'])
            ->where('siswa_id', $siswa->id)
            ->whereIn('pengajaran_id', $pengajaranIds)
            ->get();

        return view('siswa.dashboard', compact(
            'siswa', 'tab', 'pengajaranList', 'materis', 'tugasList', 'kuisList', 'pengumumans', 'remedials', 'nilaiList'
        ));
    }

    public function kumpulTugas(Request $request, Tugas $tugas)
    {
        $siswa = $this->currentSiswa();
        abort_if($tugas->pengajaran->kelas_id !== $siswa->kelas_id, 403);

        $request->validate([
            'file_jawaban' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ], [
            'file_jawaban.max' => 'Ukuran file maksimal 5MB.',
            'file_jawaban.mimes' => 'Format file harus PDF, DOC, DOCX, JPG, atau PNG.',
        ]);

        $path = $request->file('file_jawaban')->store('pengumpulan_tugas', 'public');
        $status = now()->greaterThan($tugas->batas_waktu) ? 'terlambat' : 'tepat_waktu';

        PengumpulanTugas::updateOrCreate(
            ['tugas_id' => $tugas->id, 'siswa_id' => $siswa->id],
            [
                'file_path' => $path,
                'status' => $status,
                'dikumpulkan_pada' => now(),
            ]
        );

        return back()->with('success', $status === 'terlambat'
            ? 'Tugas berhasil dikumpulkan (ditandai terlambat).'
            : 'Tugas berhasil dikumpulkan tepat waktu.');
    }

    public function showKuis(Kuis $kuis)
    {
        $siswa = $this->currentSiswa();
        $kuis->load(['pengajaran.mapel', 'pengajaran.kelas', 'soalKuis.bankSoal']);

        abort_if($kuis->pengajaran->kelas_id !== $siswa->kelas_id, 403);

        $hasil = HasilKuis::where('kuis_id', $kuis->id)->where('siswa_id', $siswa->id)->first();
        $now = now();

        if ($hasil) {
            return view('siswa.kuis', compact('siswa', 'kuis', 'hasil', 'now'));
        }

        if ($now->lt($kuis->jadwal_mulai)) {
            return redirect()->route('siswa.dashboard', ['tab' => 'kuis'])->withErrors(['kuis' => 'Kuis belum dimulai.']);
        }
        if ($now->gt($kuis->jadwal_selesai)) {
            return redirect()->route('siswa.dashboard', ['tab' => 'kuis'])->withErrors(['kuis' => 'Waktu kuis sudah berakhir.']);
        }
        if ($kuis->soalKuis->count() === 0) {
            return redirect()->route('siswa.dashboard', ['tab' => 'kuis'])->withErrors(['kuis' => 'Kuis belum memiliki soal.']);
        }

        $deadlineByDuration = $now->copy()->addMinutes($kuis->durasi_menit);
        $deadline = $deadlineByDuration->lt($kuis->jadwal_selesai) ? $deadlineByDuration : $kuis->jadwal_selesai;
        $sisaDetik = max(0, $now->diffInSeconds($deadline, false));

        return view('siswa.kuis', compact('siswa', 'kuis', 'hasil', 'now', 'sisaDetik'));
    }

    public function submitKuis(Request $request, Kuis $kuis)
    {
        $siswa = $this->currentSiswa();
        $kuis->load(['pengajaran', 'soalKuis.bankSoal']);
        abort_if($kuis->pengajaran->kelas_id !== $siswa->kelas_id, 403);

        $now = now();
        if ($now->lt($kuis->jadwal_mulai) || $now->gt($kuis->jadwal_selesai->copy()->addMinutes(2))) {
            return redirect()->route('siswa.dashboard', ['tab' => 'kuis'])->withErrors(['kuis' => 'Kuis tidak dapat dikumpulkan di luar jadwal.']);
        }

        $existing = HasilKuis::where('kuis_id', $kuis->id)->where('siswa_id', $siswa->id)->first();
        if ($existing) {
            return redirect()->route('siswa.kuis.show', $kuis)->with('success', 'Kuis sudah pernah dikerjakan.');
        }

        $jawaban = $request->input('jawaban', []);
        if (!is_array($jawaban)) $jawaban = [];

        $totalBobot = 0;
        $bobotBenar = 0;
        $jawabanTersimpan = [];

        foreach ($kuis->soalKuis as $soal) {
            $totalBobot += (int) $soal->bobot;
            $jawab = $jawaban[$soal->id] ?? null;
            $jawab = is_string($jawab) ? trim($jawab) : $jawab;
            $jawabanTersimpan[$soal->id] = $jawab;

            $kunci = trim((string) $soal->bankSoal->kunci_jawaban);
            $benar = false;
            if ($soal->bankSoal->jenis === 'pilihan_ganda') {
                $benar = strtoupper((string) $jawab) === strtoupper($kunci);
            } else {
                $benar = mb_strtolower((string) $jawab) === mb_strtolower($kunci);
            }
            if ($benar) $bobotBenar += (int) $soal->bobot;
        }

        $skor = $totalBobot > 0 ? round(($bobotBenar / $totalBobot) * 100, 2) : 0;

        HasilKuis::create([
            'kuis_id' => $kuis->id,
            'siswa_id' => $siswa->id,
            'jawaban_json' => $jawabanTersimpan,
            'skor' => $skor,
            'selesai_pada' => now(),
        ]);

        return redirect()->route('siswa.kuis.show', $kuis)->with('success', 'Kuis berhasil dikumpulkan. Skor Anda: ' . number_format($skor, 2));
    }

    public function kumpulRemedial(Request $request, Remedial $remedial)
    {
        $siswa = $this->currentSiswa();
        abort_if($remedial->nilai->siswa_id !== $siswa->id, 403);

        $request->validate([
            'file_jawaban' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ]);

        $path = $request->file('file_jawaban')->store('remedial', 'public');
        $remedial->update(['file_jawaban' => $path, 'status' => 'dikumpulkan']);

        return back()->with('success', 'Jawaban remedial berhasil dikumpulkan.');
    }
}
