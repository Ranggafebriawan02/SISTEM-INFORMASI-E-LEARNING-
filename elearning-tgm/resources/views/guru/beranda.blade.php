{{-- Halaman: Dashboard --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      @foreach([
          ['Tugas Diberikan', $stats['tugas_diberikan']],
          ['Tugas Dikumpulkan', $stats['tugas_dikumpulkan']],
          ['Belum Diperiksa', $stats['tugas_belum_diperiksa']],
          ['Kuis Dibuat', $stats['kuis_total']],
      ] as [$judulStat, $jumlahStat])
        <div class="card p-5">
          <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $judulStat }}</p>
          <p class="text-3xl font-bold text-slate-900 mt-2 tabular-nums">{{ $jumlahStat }}</p>
        </div>
      @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
      <div class="card p-5 lg:col-span-2 space-y-3">
        <h3 class="text-base font-bold text-slate-900">Aktivitas Pengumpulan Terbaru</h3>
        @forelse($pengumpulanTerbaru as $pg)
          <div class="flex flex-wrap items-center justify-between gap-2 p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
            <div class="min-w-0">
              <p class="font-semibold text-slate-900 truncate">{{ $pg->siswa->nama ?? '-' }} — {{ $pg->tugas->judul ?? '-' }}</p>
              <p class="text-xs text-slate-500">{{ $pg->tugas->pengajaran->mapel->nama_mapel ?? '-' }} • {{ $pg->dikumpulkan_pada ? \Carbon\Carbon::parse($pg->dikumpulkan_pada)->format('d M Y H:i') : '-' }}</p>
            </div>
            @if($pg->nilai !== null)
              <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700">Nilai {{ $pg->nilai }}</span>
            @else
              <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700">Belum Dinilai</span>
            @endif
          </div>
        @empty
          <p class="text-sm text-slate-500 text-center py-4">Belum ada pengumpulan tugas dari siswa.</p>
        @endforelse
      </div>

      <div class="space-y-4">
        <div class="card p-5 space-y-3">
          <h3 class="text-base font-bold text-slate-900">Tugas Terbaru</h3>
          @forelse($tugasTerbaru as $t)
            <a href="{{ route('guru.dashboard', ['tab' => 'tugas', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $t->pengajaran_id]) }}" class="block -mx-2 px-2 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-indigo-700 transition">
              {{ $t->judul }}
              <span class="block text-xs font-normal text-slate-500">{{ $t->pengajaran->mapel->nama_mapel ?? '-' }} • Batas {{ \Carbon\Carbon::parse($t->batas_waktu)->format('d M Y H:i') }}</span>
            </a>
          @empty
            <p class="text-sm text-slate-500">Belum ada tugas.</p>
          @endforelse
        </div>

        <div class="card p-5 space-y-3">
          <h3 class="text-base font-bold text-slate-900">Kuis Terbaru</h3>
          @forelse($kuisTerbaru as $k)
            <a href="{{ route('guru.dashboard', ['tab' => 'kuis', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $k->pengajaran_id]) }}" class="block -mx-2 px-2 py-2 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50 hover:text-indigo-700 transition">
              {{ $k->judul }}
              <span class="block text-xs font-normal text-slate-500">{{ $k->pengajaran->mapel->nama_mapel ?? '-' }} • {{ \Carbon\Carbon::parse($k->jadwal_mulai)->format('d M Y H:i') }}</span>
            </a>
          @empty
            <p class="text-sm text-slate-500">Belum ada kuis.</p>
          @endforelse
        </div>
      </div>
    </div>

