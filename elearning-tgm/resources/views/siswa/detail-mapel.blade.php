{{-- Halaman: Detail Mata Pelajaran --}}
        @php
            $tgP = $tugasList->filter(fn ($x) => $x->pengajaran->id == $pilih->id);
            $ksP = $kuisList->filter(fn ($x) => $x->pengajaran->id == $pilih->id);
            $mtP = $materis->filter(fn ($x) => $x->pengajaran->id == $pilih->id)->sortBy('pertemuan')->groupBy('pertemuan');
            $pr  = $progres[$pilih->id];

            // Satu pertemuan = satu accordion berisi materi, tugas, dan kuis.
            $judulPertemuan = ($pertemuanList ?? collect())
                ->where('pengajaran_id', $pilih->id)
                ->pluck('judul', 'nomor');

            $nomorPertemuan = $mtP->keys()
                ->merge($tgP->pluck('pertemuan'))
                ->merge($ksP->pluck('pertemuan'))
                ->filter(fn ($n) => $n !== null && (int) $n > 0)
                ->map(fn ($n) => (int) $n)
                ->unique()
                ->sort()
                ->values();

            // Item lama yang belum ditautkan ke pertemuan tetap ditampilkan di bagian Umum.
            $tgTanpaPertemuan = $tgP->filter(fn ($t) => !$t->pertemuan)->values();
            $ksTanpaPertemuan = $ksP->filter(fn ($k) => !$k->pertemuan)->values();

            $nilaiMapel    = $nilaiList->first(fn ($n) => ($n->pengajaran_id ?? $n->pengajaran->id ?? null) == $pilih->id);
            $remedialMapel = $remedials->filter(fn ($r) => ($r->nilai->pengajaran_id ?? $r->nilai->pengajaran->id ?? null) == $pilih->id);
        @endphp

        @if($subTab === 'nilai')
            @include('siswa.nilai-remedial')
        @else
            @include('siswa.kursus')
        @endif
