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
 * Empat komponen utama:
 *  - Nilai Tugas: gabungan rata-rata tugas online (pengumpulan_tugas.nilai)
 *    dan nilai_tugas_luring (input manual guru), dirata-ratakan bila keduanya ada.
 *  - Nilai Ulangan Harian: rata-rata skor kuis (hasil_kuis.skor).
 *  - Nilai UTS: input manual guru (nilai.nilai_uts).
 *  - Nilai UAS: input manual guru (nilai.nilai_uas).
 *
 * nilai_akhir = jumlah komponen berbobot (self::BOBOT_PERSEN), dan hanya
 * dihitung bila keempat komponen terisi. Bila belum lengkap, nilai_akhir
 * disimpan 0 (artinya belum ada nilai akhir) — satu tugas yang dinilai
 * tidak langsung menjadi nilai akhir.
 * Remedial selesai yang lebih tinggi dari nilai akhir menggantikan nilai
 * akhir, hanya bila komponen sudah lengkap.
 */
class NilaiService
{
    /** Bobot tiap komponen utama (%) untuk nilai akhir semester. */
    public const BOBOT_PERSEN = [
        'tugas' => 25,
        'harian' => 25,
        'uts' => 25,
        'uas' => 25,
    ];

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
            ->whereNotNull('selesai_pada')
            ->whereHas('kuis', fn ($q) => $q->where('pengajaran_id', $pengajaranId))
            ->avg('skor');

        return $avg === null ? null : round((float) $avg, 2);
    }

    /**
     * Gabungan Nilai Tugas: rata-rata tugas online + tugas luring.
     * Bila hanya satu yang terisi, nilai itulah Nilai Tugas.
     */
    public static function gabungNilaiTugas(?float $tugasOnline, ?float $tugasLuring): ?float
    {
        $tersedia = array_filter([$tugasOnline, $tugasLuring], fn ($v) => $v !== null);

        return $tersedia === [] ? null : round(array_sum($tersedia) / count($tersedia), 2);
    }

    /** Keempat komponen utama harus terisi agar nilai akhir semester dapat dihitung. */
    public static function komponenLengkap(?float $nilaiTugas, ?float $nilaiHarian, ?float $nilaiUts, ?float $nilaiUas): bool
    {
        return !in_array(null, [$nilaiTugas, $nilaiHarian, $nilaiUts, $nilaiUas], true);
    }

    /**
     * Nilai akhir semester berbobot dari empat komponen utama.
     * Mengembalikan null bila komponen belum lengkap.
     */
    public static function hitungAkhir(?float $nilaiTugas, ?float $nilaiHarian, ?float $nilaiUts, ?float $nilaiUas): ?float
    {
        if (!self::komponenLengkap($nilaiTugas, $nilaiHarian, $nilaiUts, $nilaiUas)) {
            return null;
        }

        return round(
            $nilaiTugas * self::BOBOT_PERSEN['tugas'] / 100
            + $nilaiHarian * self::BOBOT_PERSEN['harian'] / 100
            + $nilaiUts * self::BOBOT_PERSEN['uts'] / 100
            + $nilaiUas * self::BOBOT_PERSEN['uas'] / 100,
            2
        );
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

        $rataKuis = HasilKuis::whereNotNull('selesai_pada')
            ->whereHas('kuis', fn ($q) => $q->where('pengajaran_id', $pengajaranId))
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

        $luring = Nilai::where('pengajaran_id', $pengajaranId)
            ->whereNotNull('nilai_tugas_luring')
            ->pluck('nilai_tugas_luring', 'siswa_id')
            ->map(fn ($v) => round((float) $v, 2))
            ->toArray();

        $nilaiTugas = [];
        foreach (array_unique(array_merge(array_keys($rataTugas), array_keys($luring))) as $sid) {
            $nilaiTugas[$sid] = self::gabungNilaiTugas($rataTugas[$sid] ?? null, $luring[$sid] ?? null);
        }

        return ['rata_tugas' => $rataTugas, 'rata_kuis' => $rataKuis, 'remedial' => $remedial, 'nilai_tugas' => $nilaiTugas];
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
            $rataTugas = self::rataTugas($pengajaranId, $siswaId);
            $luring = Nilai::where('pengajaran_id', $pengajaranId)->where('siswa_id', $siswaId)->value('nilai_tugas_luring');
            $hasil[$pengajaranId] = [
                'rata_tugas' => $rataTugas,
                'rata_kuis' => self::rataKuis($pengajaranId, $siswaId),
                'nilai_tugas' => self::gabungNilaiTugas($rataTugas, $luring !== null ? (float) $luring : null),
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

        $akhir = self::hitungAkhir(
            $komponen['nilai_tugas'][$siswaId] ?? null,
            $komponen['rata_kuis'][$siswaId] ?? null,
            $nilai->nilai_uts !== null ? (float) $nilai->nilai_uts : null,
            $nilai->nilai_uas !== null ? (float) $nilai->nilai_uas : null,
        );

        $remedialTerbaik = $komponen['remedial'][$siswaId] ?? null;
        if ($akhir !== null && $remedialTerbaik !== null && $remedialTerbaik > $akhir) {
            $akhir = $remedialTerbaik;
        }

        $nilai->update(['nilai_akhir' => $akhir ?? 0]);

        return $nilai->refresh();
    }
}
