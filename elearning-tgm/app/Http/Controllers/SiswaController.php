<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\Kuis;
use App\Models\Materi;
use App\Models\Nilai;
use App\Models\Pengajaran;
use App\Models\PengumpulanTugas;
use App\Models\Remedial;
use App\Models\Siswa;
use App\Models\Tugas;
use App\Services\NilaiService;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class SiswaController extends Controller
{
    private function currentSiswa(): Siswa
    {
        return Siswa::with('kelas')->where('user_id', Auth::id())->firstOrFail();
    }

    private function assertMapelAktif(Pengajaran $pengajaran): void
    {
        abort_if(!$pengajaran->mapel || !$pengajaran->mapel->aktif_elearning, 403, 'Mata pelajaran ini di luar 5 mapel fokus e-learning.');
    }

    /** Simpan berkas siswa terorganisir: {prefix}/{kelas}/{mapel}/{nis}/nama berkas. */
    private function simpanBerkasSiswa(UploadedFile $file, string $prefix, Siswa $siswa, Pengajaran $pengajaran): string
    {
        $segmen = fn ($s) => trim((string) preg_replace('/[^A-Za-z0-9._-]+/', '_', (string) $s), '_-.') ?: '_';
        $dir = $prefix . '/' . $segmen($siswa->kelas?->nama_kelas ?? 'Kelas') . '/' . $segmen($pengajaran->mapel?->nama_mapel ?? 'Mapel') . '/' . $segmen($siswa->nis);
        $namaAsli = $segmen(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'berkas';
        $namaBaru = now()->format('YmdHis') . '_' . Str::random(8) . '_' . $namaAsli . '.' . strtolower($file->getClientOriginalExtension());

        return $file->storeAs($dir, $namaBaru, 'public');
    }

    public function dashboard(Request $request)
    {
        $siswa = $this->currentSiswa();
        $tab = $request->query('tab', 'dashboard');

        $pengajaranList = Pengajaran::with(['mapel', 'guru', 'tahunAjaran'])
            ->where('kelas_id', $siswa->kelas_id)
            ->whereHas('mapel', fn ($q) => $q->where('aktif_elearning', true))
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

        $remedials = Remedial::with(['nilai.pengajaran.mapel'])
            ->whereHas('nilai', fn ($q) => $q->where('siswa_id', $siswa->id))
            ->latest()->get();

        $nilaiList = Nilai::with(['pengajaran.mapel'])
            ->where('siswa_id', $siswa->id)
            ->whereIn('pengajaran_id', $pengajaranIds)
            ->get();

        $komponenSiswa = NilaiService::komponenUntukSiswa($siswa->id, $pengajaranIds->all());
        foreach ($nilaiList as $n) {
            $k = $komponenSiswa[$n->pengajaran_id] ?? ['rata_tugas' => null, 'rata_kuis' => null, 'nilai_tugas' => null, 'remedial' => null];
            $n->rata_tugas = $k['rata_tugas'];
            $n->rata_kuis = $k['rata_kuis'];
            $n->nilai_tugas = $k['nilai_tugas'] ?? null;
            $n->lengkap = NilaiService::komponenLengkap(
                $n->nilai_tugas,
                $k['rata_kuis'] ?? null,
                $n->nilai_uts !== null ? (float) $n->nilai_uts : null,
                $n->nilai_uas !== null ? (float) $n->nilai_uas : null,
            );
            $n->remedial_terbaik = $k['remedial'];
        }

        return view('siswa.dashboard', compact(
            'siswa', 'tab', 'pengajaranList', 'materis', 'tugasList', 'kuisList', 'remedials', 'nilaiList'
        ));
    }

    public function showRapor()
    {
        $siswa = $this->currentSiswa();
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
        $kembaliUrl = route('siswa.dashboard', ['tab' => 'dashboard']);

        return view('shared.rapor', compact('siswa', 'barisRapor', 'ta', 'kembaliUrl'));
    }

    public function kumpulTugas(Request $request, Tugas $tugas)
    {
        $siswa = $this->currentSiswa();
        abort_if($tugas->pengajaran->kelas_id !== $siswa->kelas_id, 403);
        $this->assertMapelAktif($tugas->pengajaran);

        $request->validate([
            'file_jawaban' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ], [
            'file_jawaban.max' => 'Ukuran file maksimal 5MB.',
            'file_jawaban.mimes' => 'Format file harus PDF, DOC, DOCX, JPG, atau PNG.',
        ]);

        $path = $this->simpanBerkasSiswa($request->file('file_jawaban'), 'pengumpulan_tugas', $siswa, $tugas->pengajaran);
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

    public function hapusPengumpulan(Tugas $tugas)
    {
        $siswa = $this->currentSiswa();
        abort_if($tugas->pengajaran->kelas_id !== $siswa->kelas_id, 403);

        $pengumpulan = PengumpulanTugas::where('tugas_id', $tugas->id)
            ->where('siswa_id', $siswa->id)
            ->first();

        if ($pengumpulan) {
            if ($pengumpulan->file_path) {
                Storage::disk('public')->delete($pengumpulan->file_path);
            }
            $pengumpulan->delete();
        }

        return back()->with('success', 'Pengajuan tugas dihapus. Anda dapat mengumpulkan kembali selama tugas masih tersedia.');
    }

    public function showKuis(Kuis $kuis)
    {
        $siswa = $this->currentSiswa();
        $tab = 'mapel'; // menu navbar yang aktif pada halaman kuis
        $kuis->load(['pengajaran.mapel', 'pengajaran.kelas', 'soalKuis.bankSoal']);

        abort_if($kuis->pengajaran->kelas_id !== $siswa->kelas_id, 403);
        $this->assertMapelAktif($kuis->pengajaran);

        $hasil = HasilKuis::where('kuis_id', $kuis->id)->where('siswa_id', $siswa->id)->first();
        $now = now();

        if ($hasil) {
            return view('siswa.kuis', compact('siswa', 'kuis', 'hasil', 'now', 'tab'));
        }

        if ($now->lt($kuis->jadwal_mulai)) {
            return redirect()->route('siswa.dashboard', ['tab' => 'mapel'])->withErrors(['kuis' => 'Kuis belum dimulai.']);
        }
        if ($now->gt($kuis->jadwal_selesai)) {
            return redirect()->route('siswa.dashboard', ['tab' => 'mapel'])->withErrors(['kuis' => 'Waktu kuis sudah berakhir.']);
        }
        if ($kuis->soalKuis->count() === 0) {
            return redirect()->route('siswa.dashboard', ['tab' => 'mapel'])->withErrors(['kuis' => 'Kuis belum memiliki soal.']);
        }

        $deadlineByDuration = $now->copy()->addMinutes($kuis->durasi_menit);
        $deadline = $deadlineByDuration->lt($kuis->jadwal_selesai) ? $deadlineByDuration : $kuis->jadwal_selesai;
        $sisaDetik = max(0, $now->diffInSeconds($deadline, false));

        return view('siswa.kuis', compact('siswa', 'kuis', 'hasil', 'now', 'sisaDetik', 'tab'));
    }

    public function submitKuis(Request $request, Kuis $kuis)
    {
        $siswa = $this->currentSiswa();
        $kuis->load(['pengajaran.mapel', 'soalKuis.bankSoal']);
        abort_if($kuis->pengajaran->kelas_id !== $siswa->kelas_id, 403);
        $this->assertMapelAktif($kuis->pengajaran);

        $now = now();
        if ($now->lt($kuis->jadwal_mulai) || $now->gt($kuis->jadwal_selesai->copy()->addMinutes(2))) {
            return redirect()->route('siswa.dashboard', ['tab' => 'mapel'])->withErrors(['kuis' => 'Kuis tidak dapat dikumpulkan di luar jadwal.']);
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

        NilaiService::recalc($kuis->pengajaran_id, $siswa->id);

        return redirect()->route('siswa.kuis.show', $kuis)->with('success', 'Kuis berhasil dikumpulkan. Skor Anda: ' . number_format($skor, 2));
    }

    public function kumpulRemedial(Request $request, Remedial $remedial)
    {
        $siswa = $this->currentSiswa();
        abort_if($remedial->nilai->siswa_id !== $siswa->id, 403);

        $request->validate([
            'file_jawaban' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:5120'],
        ]);

        $path = $this->simpanBerkasSiswa($request->file('file_jawaban'), 'remedial', $siswa, $remedial->nilai->pengajaran);
        $remedial->update(['file_jawaban' => $path, 'status' => 'dikumpulkan']);

        return back()->with('success', 'Jawaban remedial berhasil dikumpulkan.');
    }

    public function updateProfil(Request $request)
    {
        $siswa = $this->currentSiswa();
        $user = Auth::user();

        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update(['email' => $data['email']]);
        $siswa->update([
            'no_hp' => $data['no_hp'] ?? null,
            'alamat' => $data['alamat'] ?? null,
        ]);

        return redirect()->route('siswa.dashboard', ['tab' => 'pengaturan'])
            ->with('success', 'Informasi akun berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        Auth::user()->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('siswa.dashboard', ['tab' => 'pengaturan'])
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
