{{-- Halaman: Dashboard guru — ringkas tanpa kartu --}}
@php
    $angkaRingkas = [
        ['Tugas diberikan', (int) $stats['tugas_diberikan'], false],
        ['Dikumpulkan', (int) $stats['tugas_dikumpulkan'], false],
        ['Belum diperiksa', (int) $stats['tugas_belum_diperiksa'], (int) $stats['tugas_belum_diperiksa'] > 0],
        ['Kuis dibuat', (int) $stats['kuis_total'], false],
    ];
@endphp

<div class="border-y border-stone-200 py-4">
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-x-4 gap-y-5">
    @foreach($angkaRingkas as [$labelAngka, $nilaiAngka, $sorotBrand])
      <div>
        <p class="text-xs font-medium text-stone-500">{{ $labelAngka }}</p>
        <p class="mt-1 text-2xl font-bold tabular-nums {{ $sorotBrand ? 'text-brand-700' : 'text-stone-900' }}">{{ $nilaiAngka }}</p>
      </div>
    @endforeach
  </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-x-8 gap-y-8 mt-8">
  <section class="lg:col-span-2 min-w-0">
    <h2 class="text-sm font-semibold text-stone-900">Pengumpulan terbaru</h2>
    <div class="mt-3 overflow-x-auto">
      <table class="w-full text-sm min-w-[520px]">
        <thead>
          <tr class="border-b border-stone-200">
            <th>Siswa</th>
            <th>Tugas</th>
            <th>Waktu</th>
            <th>Nilai</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pengumpulanTerbaru as $pg)
            <tr class="border-b border-stone-100">
              <td class="font-medium text-stone-900">{{ $pg->siswa->nama ?? '-' }}</td>
              <td class="text-stone-700">{{ $pg->tugas->judul ?? '-' }}</td>
              <td class="text-stone-500 whitespace-nowrap">
                {{ $pg->dikumpulkan_pada ? \Carbon\Carbon::parse($pg->dikumpulkan_pada)->format('d M Y H:i') : '-' }}
              </td>
              <td class="tabular-nums">
                @if($pg->nilai !== null)
                  <span class="font-semibold text-success-700">{{ $pg->nilai }}</span>
                @else
                  <span class="text-stone-400">&mdash;</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center text-stone-500 py-6">Belum ada pengumpulan tugas dari siswa.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <div class="space-y-8">
    <section>
      <h2 class="text-sm font-semibold text-stone-900">Tugas terbaru</h2>
      <ul class="mt-2 divide-y divide-stone-100">
        @forelse($tugasTerbaru as $t)
          <li>
            <a href="{{ route('guru.dashboard', ['tab' => 'tugas', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $t->pengajaran_id]) }}"
               class="group block py-2.5">
              <span class="block text-sm font-medium text-stone-800 group-hover:text-brand-700">{{ $t->judul }}</span>
              <span class="block text-xs text-stone-500 mt-0.5">Batas {{ \Carbon\Carbon::parse($t->batas_waktu)->format('d M Y H:i') }}</span>
            </a>
          </li>
        @empty
          <li class="py-3 text-sm text-stone-500">Belum ada tugas.</li>
        @endforelse
      </ul>
    </section>

    <section>
      <h2 class="text-sm font-semibold text-stone-900">Kuis terbaru</h2>
      <ul class="mt-2 divide-y divide-stone-100">
        @forelse($kuisTerbaru as $k)
          <li>
            <a href="{{ route('guru.dashboard', ['tab' => 'kuis', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $k->pengajaran_id]) }}"
               class="group block py-2.5">
              <span class="block text-sm font-medium text-stone-800 group-hover:text-brand-700">{{ $k->judul }}</span>
              <span class="block text-xs text-stone-500 mt-0.5">Mulai {{ \Carbon\Carbon::parse($k->jadwal_mulai)->format('d M Y H:i') }}</span>
            </a>
          </li>
        @empty
          <li class="py-3 text-sm text-stone-500">Belum ada kuis.</li>
        @endforelse
      </ul>
    </section>
  </div>
</div>
