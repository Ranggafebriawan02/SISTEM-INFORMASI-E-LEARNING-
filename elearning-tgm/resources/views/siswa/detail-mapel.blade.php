{{-- Halaman: Detail Mata Pelajaran --}}
        @php
            $tgP = $tugasList->filter(fn ($x) => $x->pengajaran->id == $pilih->id);
            $ksP = $kuisList->filter(fn ($x) => $x->pengajaran->id == $pilih->id);
            $mtP = $materis->filter(fn ($x) => $x->pengajaran->id == $pilih->id)->sortBy('pertemuan')->groupBy('pertemuan');
            $pr  = $progres[$pilih->id];

            $semuaTugasSelesai = $tgP->count() > 0 && $tgP->every(fn ($x) => $x->pengumpulan->first());
            $semuaKuisSelesai  = $ksP->count() > 0 && $ksP->every(fn ($x) => $x->hasilKuis->first());

            $nilaiMapel    = $nilaiList->first(fn ($n) => ($n->pengajaran_id ?? $n->pengajaran->id ?? null) == $pilih->id);
            $remedialMapel = $remedials->filter(fn ($r) => ($r->nilai->pengajaran_id ?? $r->nilai->pengajaran->id ?? null) == $pilih->id);
        @endphp

        @if($subTab === 'nilai')
            @include('siswa.nilai-remedial')
        @else
            @include('siswa.kursus')
        @endif