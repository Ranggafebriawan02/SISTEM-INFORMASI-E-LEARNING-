{{-- Halaman: Ringkasan --}}
@php
    $tahunAktif = $tahunAjarans->firstWhere('is_active', true);
    $kelasTanpaWali = $kelass->whereNull('wali_kelas_id')->count();
    $guruTanpaPengajaran = $gurus->whereNotIn('id', $pengajarans->pluck('guru_id')->unique())->count();
    $siswaPerKelas = $siswaPerKelas ?? collect();
    $siswaTerbanyak = $siswaPerKelas->max('siswa_count') ?: 1;
@endphp

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      @foreach([
          ['Total Guru',      $totalGuru,  'text-indigo-700'],
          ['Total Siswa',     $totalSiswa, 'text-indigo-600'],
          ['Total Kelas',     $totalKelas, 'text-violet-600'],
          ['Mata Pelajaran',  $totalMapel, 'text-sky-600'],
      ] as [$judul, $jumlah, $warna])
        <div class="{{ $card }} p-5">
          <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $judul }}</p>
          <p class="text-3xl font-bold {{ $warna }} mt-2">{{ $jumlah }}</p>
        </div>
      @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      {{-- Tahun Ajaran Aktif --}}
      <div class="{{ $card }} p-5">
        <h3 class="font-bold text-slate-800">Tahun Ajaran Aktif</h3>
        @if($tahunAktif)
          <div class="flex items-center gap-2 mt-4">
            <p class="text-2xl font-bold text-slate-900">{{ $tahunAktif->tahun }}</p>
            <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-1 rounded-lg font-semibold">Aktif</span>
          </div>
          <p class="text-sm text-slate-500 mt-1">Semester {{ $tahunAktif->semester }}</p>
          <div class="flex items-center justify-between text-sm border-t border-slate-100 mt-4 pt-3">
            <span class="text-slate-500">Pembagian mengajar</span>
            <span class="font-semibold text-slate-900">{{ $pengajarans->count() }}</span>
          </div>
        @else
          <p class="text-sm text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2.5 mt-4">
            Belum ada tahun ajaran yang diaktifkan.
          </p>
        @endif
        <a href="{{ route('admin.dashboard', ['tab' => 'tahun']) }}"
           class="inline-block text-sm font-semibold text-indigo-600 hover:text-indigo-800 mt-4">
          Kelola Tahun Ajaran &rarr;
        </a>
      </div>

      {{-- Kelengkapan Data --}}
      <div class="{{ $card }} p-5 lg:col-span-2">
        <h3 class="font-bold text-slate-800">Kelengkapan Data</h3>
        <ul class="space-y-4 mt-4">
          <li class="flex items-start justify-between gap-3">
            <span>
              <span class="block text-sm font-medium text-slate-700">Wali kelas</span>
              <span class="block text-xs text-slate-500 mt-0.5">
                {{ $kelasTanpaWali === 0 ? 'Semua kelas sudah memiliki wali kelas' : $kelasTanpaWali.' kelas belum memiliki wali kelas' }}
              </span>
            </span>
            <span class="shrink-0 text-xs font-semibold px-2 py-1 rounded-lg {{ $kelasTanpaWali === 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
              {{ $kelasTanpaWali === 0 ? 'Lengkap' : 'Perlu diatur' }}
            </span>
          </li>
          <li class="flex items-start justify-between gap-3">
            <span>
              <span class="block text-sm font-medium text-slate-700">Pembagian mengajar guru</span>
              <span class="block text-xs text-slate-500 mt-0.5">
                {{ $guruTanpaPengajaran === 0 ? 'Semua guru sudah mendapat pengajaran' : $guruTanpaPengajaran.' guru belum mendapat pengajaran' }}
              </span>
            </span>
            <span class="shrink-0 text-xs font-semibold px-2 py-1 rounded-lg {{ $guruTanpaPengajaran === 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
              {{ $guruTanpaPengajaran === 0 ? 'Lengkap' : 'Perlu diatur' }}
            </span>
          </li>
        </ul>
        <div class="border-t border-slate-100 mt-4 pt-3 flex flex-wrap gap-x-6 gap-y-1.5">
          <a href="{{ route('admin.dashboard', ['tab' => 'kelas']) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
            Atur Kelas &amp; Wali Kelas &rarr;
          </a>
          <a href="{{ route('admin.dashboard', ['tab' => 'pengajaran']) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
            Atur Pembagian Mengajar &rarr;
          </a>
        </div>
      </div>
    </div>

    {{-- Siswa per Kelas --}}
    <div class="{{ $card }} p-5 overflow-x-auto">
      <h3 class="font-bold text-slate-800">Siswa per Kelas</h3>
      <table>
        <thead>
          <tr><th>Kelas</th><th>Wali Kelas</th><th>Jumlah Siswa</th><th>Sebaran</th></tr>
        </thead>
        <tbody>
          @forelse($siswaPerKelas as $k)
            <tr>
              <td class="font-semibold text-slate-900 whitespace-nowrap">{{ $k->nama_kelas }}</td>
              <td>{{ $k->waliKelas->nama ?? '-' }}</td>
              <td class="whitespace-nowrap">{{ $k->siswa_count }} siswa</td>
              <td>
                <div class="h-2 w-28 max-w-full bg-slate-100 rounded-full overflow-hidden">
                  <div class="h-full bg-indigo-500 rounded-full" style="width: {{ round($k->siswa_count / $siswaTerbanyak * 100) }}%"></div>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-slate-500">Belum ada data kelas.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="{{ $card }} p-5">
      <h3 class="font-bold text-slate-800">Pintasan</h3>
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3 mt-4">
        @foreach($menus as $key => [$icon, $label])
          @continue($key === 'ringkasan')
          <a href="{{ route('admin.dashboard', ['tab' => $key]) }}"
             class="flex items-center justify-between min-h-[48px] px-4 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:border-indigo-500 hover:bg-indigo-50 hover:text-indigo-700">
            {{ $label }}<span aria-hidden="true">&rarr;</span>
          </a>
        @endforeach
      </div>
    </div>
