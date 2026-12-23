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
     * Peta komponen untuk banyak pengajaran sekaligus.
     *
     * Empat query agregat untuk seluruh pengajaran (dibandingkan empat query
     * per pengajaran pada versi lama), sehingga halaman wali kelas tetap
     * ringan meskipun satu kelas punya banyak mata pelajaran.
     *
     * @param  array<int, int>  $pengajaranIds
     * @return array<int, array{rata_tugas: array<int, float>, rata_kuis: array<int, float>, remedial: array<int, float>, nilai_tugas: array<int, float>}>
     */
    public static function komponenUntukPengajaranBanyak(array $pengajaranIds): array
    {
        $ids = array_values(array_unique(array_map('intval', $pengajaranIds)));

        $hasil = [];
        foreach ($ids as $id) {
            $hasil[$id] = ['rata_tugas' => [], 'rata_kuis' => [], 'remedial' => [], 'nilai_tugas' => []];
        }
        if ($ids === []) {
            return $hasil;
        }

        $rataTugas = DB::table('pengumpulan_tugas as pt')
            ->join('tugas as t', 't.id', '=', 'pt.tugas_id')
            ->whereIn('t.pengajaran_id', $ids)
            ->whereNotNull('pt.nilai')
            ->select('t.pengajaran_id as pid', 'pt.siswa_id as sid', DB::raw('AVG(pt.nilai) as rata'))
            ->groupBy('t.pengajaran_id', 'pt.siswa_id')
            ->get();

        $rataKuis = DB::table('hasil_kuis as hk')
            ->join('kuis as k', 'k.id', '=', 'hk.kuis_id')
            ->whereIn('k.pengajaran_id', $ids)
            ->whereNotNull('hk.selesai_pada')
            ->select('k.pengajaran_id as pid', 'hk.siswa_id as sid', DB::raw('AVG(hk.skor) as rata'))
            ->groupBy('k.pengajaran_id', 'hk.siswa_id')
            ->get();

        $remedial = DB::table('remedial as r')
            ->join('nilai as n', 'n.id', '=', 'r.nilai_id')
            ->whereIn('n.pengajaran_id', $ids)
            ->where('r.status', 'selesai')
            ->whereNotNull('r.nilai_remedial')
            ->select('n.pengajaran_id as pid', 'n.siswa_id as sid', DB::raw('MAX(r.nilai_remedial) as terbaik'))
            ->groupBy('n.pengajaran_id', 'n.siswa_id')
            ->get();

        $luring = [];
        Nilai::whereIn('pengajaran_id', $ids)
            ->whereNotNull('nilai_tugas_luring')
            ->get(['pengajaran_id', 'siswa_id', 'nilai_tugas_luring'])
            ->each(function ($n) use (&$luring) {
                $luring[(int) $n->pengajaran_id][(int) $n->siswa_id] = round((float) $n->nilai_tugas_luring, 2);
            });

        foreach ($rataTugas as $row) {
            $hasil[(int) $row->pid]['rata_tugas'][(int) $row->sid] = round((float) $row->rata, 2);
        }
        foreach ($rataKuis as $row) {
            $hasil[(int) $row->pid]['rata_kuis'][(int) $row->sid] = round((float) $row->rata, 2);
        }
        foreach ($remedial as $row) {
            $hasil[(int) $row->pid]['remedial'][(int) $row->sid] = round((float) $row->terbaik, 2);
        }

        foreach ($hasil as $pid => &$komponen) {
            $luringPengajaran = $luring[$pid] ?? [];
            $siswaIds = array_unique(array_merge(array_keys($komponen['rata_tugas']), array_keys($luringPengajaran)));

            foreach ($siswaIds as $sid) {
                $komponen['nilai_tugas'][$sid] = self::gabungNilaiTugas(
                    $komponen['rata_tugas'][$sid] ?? null,
                    $luringPengajaran[$sid] ?? null
                );
            }
        }
        unset($komponen);

        return $hasil;
    }

    /**
     * Peta komponen per siswa untuk satu pengajaran (dipakai tampilan rekap & ekspor).
     *
     * @return array{rata_tugas: array<int, float>, rata_kuis: array<int, float>, remedial: array<int, float>, nilai_tugas: array<int, float>}
     */
    public static function komponenUntukPengajaran(int $pengajaranId): array
    {
        return self::komponenUntukPengajaranBanyak([$pengajaranId])[$pengajaranId];
    }

    /**
     * Peta komponen untuk satu siswa pada beberapa pengajaran (dipakai dashboard siswa).
     *
     * @return array<int, array{rata_tugas: ?float, rata_kuis: ?float, remedial: ?float}> kunci = pengajaran_id
     */
    public static function komponenUntukSiswa(int $siswaId, array $pengajaranIds): array
    {
        $hasil = [];
        foreach (self::komponenUntukPengajaranBanyak($pengajaranIds) as $pengajaranId => $komponen) {
            $hasil[$pengajaranId] = [
                'rata_tugas' => $komponen['rata_tugas'][$siswaId] ?? null,
                'rata_kuis' => $komponen['rata_kuis'][$siswaId] ?? null,
                'nilai_tugas' => $komponen['nilai_tugas'][$siswaId] ?? null,
                'remedial' => $komponen['remedial'][$siswaId] ?? null,
            ];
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
