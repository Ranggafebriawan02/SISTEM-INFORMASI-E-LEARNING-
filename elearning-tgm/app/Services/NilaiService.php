<?php

namespace App\Services;

use App\Models\HasilKuis;
use App\Models\Nilai;
use App\Models\PengumpulanTugas;
use App\Models\Remedial;
use Illuminate\Support\Facades\DB;

/**
 * Menghitung nilai akhir terpadu per siswa per pengajaran.
 *
 * Komponen (hanya yang sudah ada / tidak null yang dihitung):
 *  - rata-rata nilai tugas online (pengumpulan_tugas.nilai)
 *  - rata-rata skor kuis (hasil_kuis.skor)
 *  - nilai_tugas_luring, nilai_uts, nilai_uas (input manual guru)
 *
 * nilai_akhir = rata-rata komponen yang tersedia.
 * Jika ada nilai remedial berstatus "selesai" yang lebih tinggi,
 * nilai remedial tertinggi itulah yang menjadi nilai akhir.
 */
class NilaiService
{
    public static function rataTugas(int $pengajaranId, int $siswaId): ?float
    {
        $avg = PengumpulanTugas::where('siswa_id', $siswaId)
            ->whereNotNull('nilai')
            ->whereHas('tugas', fn ($q) => $q->where('pengajaran_id', $pengajaranId))
            ->avg('nilai');

        return $avg === null ? null : round((float) $avg, 2);
    }

    public static function rataKuis(int $pengajaranId, int $siswaId): ?float
    {
        $avg = HasilKuis::where('siswa_id', $siswaId)
            ->whereHas('kuis', fn ($q) => $q->where('pengajaran_id', $pengajaranId))
            ->avg('skor');

        return $avg === null ? null : round((float) $avg, 2);
    }

    public static function remedialTerbaikDariNilai(Nilai $nilai): ?float
    {
        $max = Remedial::where('nilai_id', $nilai->id)
            ->where('status', 'selesai')
            ->whereNotNull('nilai_remedial')
            ->max('nilai_remedial');

        return $max === null ? null : round((float) $max, 2);
    }

    /**
     * Peta komponen per siswa untuk satu pengajaran (dipakai tampilan rekap & ekspor).
     *
     * @return array{rata_tugas: array<int, float>, rata_kuis: array<int, float>, remedial: array<int, float>}
     */
    public static function komponenUntukPengajaran(int $pengajaranId): array
    {
        $rataTugas = PengumpulanTugas::whereNotNull('nilai')
            ->whereHas('tugas', fn ($q) => $q->where('pengajaran_id', $pengajaranId))
            ->select('siswa_id', DB::raw('AVG(nilai) as rata'))
            ->groupBy('siswa_id')
            ->pluck('rata', 'siswa_id')
            ->map(fn ($v) => round((float) $v, 2))
            ->toArray();

        $rataKuis = HasilKuis::whereHas('kuis', fn ($q) => $q->where('pengajaran_id', $pengajaranId))
            ->select('siswa_id', DB::raw('AVG(skor) as rata'))
            ->groupBy('siswa_id')
            ->pluck('rata', 'siswa_id')
            ->map(fn ($v) => round((float) $v, 2))
            ->toArray();

        $remedial = DB::table('remedial')
            ->join('nilai', 'nilai.id', '=', 'remedial.nilai_id')
            ->where('nilai.pengajaran_id', $pengajaranId)
            ->where('remedial.status', 'selesai')
            ->whereNotNull('remedial.nilai_remedial')
            ->select('nilai.siswa_id as siswa_id', DB::raw('MAX(remedial.nilai_remedial) as terbaik'))
            ->groupBy('nilai.siswa_id')
            ->pluck('terbaik', 'siswa_id')
            ->map(fn ($v) => round((float) $v, 2))
            ->toArray();

        return ['rata_tugas' => $rataTugas, 'rata_kuis' => $rataKuis, 'remedial' => $remedial];
    }

    /**
     * Peta komponen untuk satu siswa pada beberapa pengajaran (dipakai dashboard siswa).
     *
     * @return array<int, array{rata_tugas: ?float, rata_kuis: ?float, remedial: ?float}> kunci = pengajaran_id
     */
    public static function komponenUntukSiswa(int $siswaId, array $pengajaranIds): array
    {
        $hasil = [];
        foreach ($pengajaranIds as $pengajaranId) {
            $pengajaranId = (int) $pengajaranId;
            $hasil[$pengajaranId] = [
                'rata_tugas' => self::rataTugas($pengajaranId, $siswaId),
                'rata_kuis' => self::rataKuis($pengajaranId, $siswaId),
                'remedial' => null,
            ];
        }

        if ($pengajaranIds !== []) {
            $remedial = DB::table('remedial')
                ->join('nilai', 'nilai.id', '=', 'remedial.nilai_id')
                ->where('nilai.siswa_id', $siswaId)
                ->whereIn('nilai.pengajaran_id', $pengajaranIds)
                ->where('remedial.status', 'selesai')
                ->whereNotNull('remedial.nilai_remedial')
                ->select('nilai.pengajaran_id as pid', DB::raw('MAX(remedial.nilai_remedial) as terbaik'))
                ->groupBy('nilai.pengajaran_id')
                ->pluck('terbaik', 'pid');

            foreach ($remedial as $pid => $terbaik) {
                $hasil[(int) $pid]['remedial'] = round((float) $terbaik, 2);
            }
        }

        return $hasil;
    }

    /**
     * Hitung ulang nilai_akhir untuk satu siswa pada satu pengajaran.
     * Membuat/memutakhirkan baris nilai tanpa menimpa komponen manual.
     */
    public static function recalc(int $pengajaranId, int $siswaId): Nilai
    {
        $nilai = Nilai::firstOrCreate(
            ['pengajaran_id' => $pengajaranId, 'siswa_id' => $siswaId],
            ['nilai_akhir' => 0]
        );

        $komponen = self::komponenUntukPengajaran($pengajaranId);

        $tersedia = array_filter([
            $komponen['rata_tugas'][$siswaId] ?? null,
            $komponen['rata_kuis'][$siswaId] ?? null,
            $nilai->nilai_tugas_luring !== null ? (float) $nilai->nilai_tugas_luring : null,
            $nilai->nilai_uts !== null ? (float) $nilai->nilai_uts : null,
            $nilai->nilai_uas !== null ? (float) $nilai->nilai_uas : null,
        ], fn ($v) => $v !== null);

        $akhir = $tersedia === [] ? 0.0 : round(array_sum($tersedia) / count($tersedia), 2);

        $remedialTerbaik = $komponen['remedial'][$siswaId] ?? null;
        if ($remedialTerbaik !== null && $remedialTerbaik > $akhir) {
            $akhir = $remedialTerbaik;
        }

        $nilai->update(['nilai_akhir' => $akhir]);

        return $nilai->refresh();
    }
}
