{{-- Halaman: Dashboard siswa — ringkas tanpa kartu, fokus pada informasi yang perlu dibaca --}}
@php
    // Materi terbaru: urut id terbaru (controller mengurutkan pertemuan naik).
    $materiTerbaru = $materis->sortByDesc('id')->take(5);

    // Nilai terbaru: hanya pengumpulan yang sudah dinilai, urut pengumpulan terakhir.
    $nilaiTerbaru = $tugasList
        ->filter(fn ($t) => $t->pengumpulan->first()?->nilai !== null)
        ->sortByDesc(fn ($t) => $t->pengumpulan->first()->dikumpulkan_pada ?? $t->updated_at)
        ->take(5);

    $sudahDinilai = $tugasSudah->filter(fn ($t) => $t->pengumpulan->first()->nilai !== null)->count();

    // Kuis terdekat yang belum lewat jadwal selesainya.
    $kuisTerdekatSemua = $kuisList
        ->filter(fn ($k) => $k->jadwal_selesai && $k->jadwal_selesai->isFuture())
        ->sortBy('jadwal_mulai');
    $kuisTerdekat = $kuisTerdekatSemua->take(3);
@endphp

{{-- Ringkasan cepat: satu baris angka penting tanpa kartu --}}
<div class="border-y border-stone-200 py-4">
  <dl class="grid grid-cols-2 sm:grid-cols-4 gap-y-4">
    <div class="flex items-baseline gap-2.5 sm:border-l sm:border-stone-200 sm:pl-5 sm:first:border-l-0 sm:first:pl-0">
      <dd class="text-2xl font-bold tracking-tight tabular-nums {{ $tugasBelum->count() ? 'text-brand-700' : 'text-stone-900' }}">{{ $tugasBelum->count() }}</dd>
      <dt class="text-xs font-medium text-stone-600">Tugas menunggu</dt>
    </div>
    <div class="flex items-baseline gap-2.5 sm:border-l sm:border-stone-200 sm:pl-5">
      <dd class="text-2xl font-bold tracking-tight tabular-nums {{ $kuisTerdekatSemua->count() ? 'text-brand-700' : 'text-stone-900' }}">{{ $kuisTerdekatSemua->count() }}</dd>
      <dt class="text-xs font-medium text-stone-600">Kuis terdekat</dt>
    </div>
    <div class="flex items-baseline gap-2.5 sm:border-l sm:border-stone-200 sm:pl-5">
      <dd class="text-2xl font-bold tracking-tight tabular-nums text-stone-900">{{ $pengajaranList->count() }}</dd>
      <dt class="text-xs font-medium text-stone-600">Mata pelajaran</dt>
    </div>
    <div class="flex items-baseline gap-2.5 sm:border-l sm:border-stone-200 sm:pl-5">
      <dd class="text-2xl font-bold tracking-tight tabular-nums text-stone-900">{{ $materis->count() }}</dd>
      <dt class="text-xs font-medium text-stone-600">Materi tersedia</dt>
    </div>
  </dl>
</div>

{{-- Prioritas utama: yang perlu dikerjakan siswa --}}
<div class="mt-9 grid grid-cols-1 lg:grid-cols-3 gap-x-10 gap-y-9">
  <section class="lg:col-span-2 min-w-0">
    <div class="flex items-center justify-between gap-3">
      <h2 class="text-base font-bold tracking-tight text-stone-900">Tugas menunggu dikumpulkan</h2>
      <span class="text-xs font-semibold text-stone-500 tabular-nums">{{ $tugasBelum->count() }} tugas</span>
    </div>

    <ul class="mt-3 divide-y divide-stone-200/80 border-y border-stone-200/80">
      @forelse($tugasBelum->take(5) as $t)
        @php
          $batas = \Carbon\Carbon::parse($t->batas_waktu);
          $lewatBatas = $batas->isPast();
          $mendesak = !$lewatBatas && $batas->lte(now()->addDay());
        @endphp
        <li>
          <a href="{{ route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $t->pengajaran->id]) }}"
             class="group flex items-center justify-between gap-4 py-3.5">
            <span class="min-w-0">
              <span class="block text-sm font-semibold text-stone-900 group-hover:text-brand-700 transition-colors">{{ $t->judul }}</span>
              <span class="mt-0.5 block text-xs text-stone-500">{{ $t->pengajaran->mapel->nama_mapel ?? '-' }}</span>
            </span>
            <span class="shrink-0 text-right">
              <span class="block text-xs font-semibold {{ $lewatBatas ? 'text-brand-700' : ($mendesak ? 'text-amber-700' : 'text-stone-700') }}">
                {{ $lewatBatas ? 'Lewat batas' : ($mendesak ? 'Segera' : 'Batas') }}
              </span>
              <span class="mt-0.5 block text-xs tabular-nums {{ $lewatBatas ? 'text-brand-700' : 'text-stone-500' }}">{{ $fmtWaktu($t->batas_waktu) }}</span>
            </span>
          </a>
        </li>
      @empty
        <li class="flex items-center gap-2.5 py-4 text-sm text-emerald-800">
          <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span>Semua tugas sudah dikumpulkan. Tidak ada yang menunggu.</span>
        </li>
      @endforelse
    </ul>
    @if($tugasBelum->count() > 5)
      <p class="mt-2 text-xs text-stone-500">+{{ $tugasBelum->count() - 5 }} tugas lainnya.</p>
    @endif
  </section>

  <section class="min-w-0">
    <div class="flex items-center justify-between gap-3">
      <h2 class="text-base font-bold tracking-tight text-stone-900">Kuis terdekat</h2>
      <span class="text-xs font-semibold text-stone-500 tabular-nums">{{ $kuisTerdekatSemua->count() }} kuis</span>
    </div>

    <ul class="mt-3 divide-y divide-stone-200/80 border-y border-stone-200/80">
      @forelse($kuisTerdekat as $k)
        @php
          $hasilKuis = $k->hasilKuis->first();
        @endphp
        <li>
          <a href="{{ route('siswa.kuis.show', $k) }}" class="group flex items-center justify-between gap-4 py-3.5">
            <span class="min-w-0">
              <span class="block text-sm font-semibold text-stone-900 group-hover:text-brand-700 transition-colors">{{ $k->judul }}</span>
              <span class="mt-0.5 block text-xs text-stone-500">{{ $k->pengajaran->mapel->nama_mapel ?? '-' }}</span>
            </span>
            <span class="shrink-0 text-right">
              @if($hasilKuis)
                <span class="inline-block rounded-md bg-emerald-50 px-2 py-1 text-[11px] font-semibold text-emerald-700">Sudah dikerjakan</span>
                <span class="mt-1 block text-xs tabular-nums text-stone-500">{{ $fmtWaktu($k->jadwal_selesai) }}</span>
              @else
                <span class="block text-xs font-semibold text-amber-700">Batas</span>
                <span class="mt-0.5 block text-xs tabular-nums text-stone-500">{{ $fmtWaktu($k->jadwal_selesai) }}</span>
              @endif
            </span>
          </a>
        </li>
      @empty
        <li class="py-4 text-sm text-stone-500">Tidak ada jadwal kuis terdekat.</li>
      @endforelse
    </ul>
  </section>
</div>

{{-- Materi & nilai terbaru --}}
<div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-x-10 gap-y-9">
  <section class="lg:col-span-2 min-w-0">
    <h2 class="text-base font-bold tracking-tight text-stone-900">Materi terbaru</h2>
    <ul class="mt-3 divide-y divide-stone-200/80 border-y border-stone-200/80">
      @forelse($materiTerbaru as $m)
        <li>
          <a href="{{ route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $m->pengajaran_id]) }}"
             class="group flex items-center justify-between gap-4 py-3.5">
            <span class="min-w-0">
              <span class="block text-[11px] font-semibold uppercase tracking-wide text-stone-500">
                {{ $m->pertemuan ? 'Pertemuan '.$m->pertemuan : 'Materi' }}
                &middot; {{ $m->pengajaran->mapel->nama_mapel ?? '-' }}
              </span>
              <span class="mt-0.5 block text-sm font-semibold text-stone-900 group-hover:text-brand-700 transition-colors">{{ $m->judul }}</span>
            </span>
            <span class="shrink-0 text-xs font-semibold text-brand-700 group-hover:underline">Buka &rarr;</span>
          </a>
        </li>
      @empty
        <li class="py-4 text-sm text-stone-500">Belum ada materi dari guru.</li>
      @endforelse
    </ul>
  </section>

  <section class="min-w-0">
    <h2 class="text-base font-bold tracking-tight text-stone-900">Nilai terbaru</h2>
    <ul class="mt-3 divide-y divide-stone-200/80 border-y border-stone-200/80">
      @forelse($nilaiTerbaru as $t)
        @php
          $nilai = $t->pengumpulan->first()->nilai;
          $kkm = $t->pengajaran->kkm ?? 75;
          $tuntas = $nilai >= $kkm;
        @endphp
        <li class="flex items-center justify-between gap-4 py-3.5">
          <span class="min-w-0">
            <span class="block text-sm font-semibold text-stone-900">{{ $t->judul }}</span>
            <span class="mt-0.5 block text-xs text-stone-500">{{ $t->pengajaran->mapel->nama_mapel ?? '-' }}</span>
          </span>
          <span class="shrink-0 text-right">
            <span class="block text-lg font-bold leading-none tabular-nums {{ $tuntas ? 'text-emerald-700' : 'text-brand-700' }}">{{ $nilai }}</span>
            <span class="mt-1 block text-[11px] font-semibold {{ $tuntas ? 'text-emerald-700' : 'text-brand-700' }}">{{ $tuntas ? 'Tuntas' : 'Belum tuntas' }}</span>
          </span>
        </li>
      @empty
        <li class="py-4 text-sm text-stone-500">Belum ada nilai tugas.</li>
      @endforelse
    </ul>
    @if($tugasSudah->count())
      <p class="mt-2 text-xs text-stone-500">
        {{ $tugasSudah->count() }} tugas sudah dikumpulkan
        @if($tugasSudah->count() > $sudahDinilai)
          &middot; {{ $tugasSudah->count() - $sudahDinilai }} menunggu dinilai
        @endif
      </p>
    @endif
  </section>
</div>

{{-- Progres per mata pelajaran --}}
<div class="mt-10">
  <div class="flex items-center justify-between gap-3">
    <h2 class="text-base font-bold tracking-tight text-stone-900">Mata Pelajaran Saya</h2>
    <span class="text-xs font-semibold text-stone-500 tabular-nums">{{ $pengajaranList->count() }} mapel</span>
  </div>

  <ul class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-x-10">
    @forelse($pengajaranList as $p)
      @php
        $pr = $progres[$p->id];
        $adaAktivitas = $pr['total'] > 0;
      @endphp
      <li class="border-b border-stone-200/80">
        <a href="{{ route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $p->id]) }}" class="group block py-4">
          <span class="flex items-baseline justify-between gap-3">
            <span class="text-sm font-semibold text-stone-900 group-hover:text-brand-700 transition-colors">{{ $p->mapel->nama_mapel }}</span>
            <span class="shrink-0 text-xs font-semibold tabular-nums {{ $adaAktivitas ? 'text-stone-700' : 'text-stone-400' }}">
              {{ $adaAktivitas ? $pr['persen'].'%' : 'Belum ada aktivitas' }}
            </span>
          </span>
          <span class="mt-2 flex items-center gap-3">
            <span class="h-1.5 flex-1 rounded-full bg-stone-200 overflow-hidden" aria-hidden="true">
              <span class="block h-full rounded-full bg-brand-600" style="width: {{ $pr['persen'] }}%"></span>
            </span>
            @if($adaAktivitas)
              <span class="shrink-0 text-[11px] tabular-nums text-stone-500">{{ $pr['selesai'] }}/{{ $pr['total'] }} selesai</span>
            @endif
          </span>
          <span class="mt-1.5 block text-xs text-stone-500">Guru: {{ $p->guru->nama }}</span>
        </a>
      </li>
    @empty
      <li class="py-4 text-sm text-stone-500">Belum ada mata pelajaran untuk kelas Anda.</li>
    @endforelse
  </ul>
</div>

{{-- Akses rapor --}}
<div class="mt-10 flex flex-wrap items-center justify-between gap-3 border-t border-stone-200 pt-5">
  <div>
    <p class="text-sm font-semibold text-stone-900">Rapor hasil belajar</p>
    <p class="text-xs text-stone-500">Lihat nilai akhir seluruh mata pelajaran.</p>
  </div>
  <a href="{{ route('siswa.rapor.show') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-700 hover:underline">
    Lihat rapor <span aria-hidden="true">&rarr;</span>
  </a>
</div>
