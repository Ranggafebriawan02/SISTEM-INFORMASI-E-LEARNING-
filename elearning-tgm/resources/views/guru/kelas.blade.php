{{-- Halaman: Kelas — kursus per pertemuan (gaya ringkas, tanpa kartu) --}}
<div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4 pb-4">
  <div class="min-w-0">
    <p class="text-lg sm:text-xl font-bold text-stone-900 leading-snug">
      @if($pengajaran)
        Kelas {{ $pengajaran->kelas->nama_kelas ?? '-' }} &middot; {{ $pengajaran->mapel->nama_mapel ?? '-' }}
      @else
        Belum ada kelas &amp; mata pelajaran terpilih
      @endif
    </p>
    <p class="mt-1 text-xs text-stone-500">
      @if($pengajaran)
        {{ $pengajaran->guru->nama }} &middot; KKM {{ $pengajaran->kkm }} &middot; {{ $siswaKelas->count() }} siswa
      @else
        Hubungi Admin untuk pembagian guru-mapel-kelas.
      @endif
    </p>
  </div>

  @if($kelasOptionsGuru->count() > 0)
    <form method="GET" class="flex flex-wrap items-end gap-3 sm:gap-4">
      <input type="hidden" name="tab" value="kelas" />
      <div class="flex items-center gap-2">
        <label class="text-sm font-semibold text-stone-600">Kelas</label>
        <select name="kelas_id" onchange="this.form.submit()" class="text-sm font-semibold min-w-[110px]">
          @foreach($kelasOptionsGuru as $k)
            <option value="{{ $k->id }}" {{ (int) $selectedKelasId === $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
          @endforeach
        </select>
      </div>
      <div class="flex items-center gap-2">
        <label class="text-sm font-semibold text-stone-600">Mapel</label>
        <select name="pengajaran_id" onchange="this.form.submit()" class="text-sm font-semibold min-w-[180px]">
          @foreach($pengajaranOptions as $p)
            <option value="{{ $p->id }}" {{ $pengajaran?->id === $p->id ? 'selected' : '' }}>{{ $p->mapel->nama_mapel }}</option>
          @endforeach
        </select>
      </div>
    </form>
  @endif
</div>

@if($pengajaran)
  <div class="flex gap-2 overflow-x-auto no-scrollbar border-b border-stone-200 pb-3">
    <a href="{{ route('guru.dashboard', ['tab' => 'kelas', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran->id]) }}"
       class="pill-nav {{ $subKelas === 'kursus' ? 'pill-nav-active' : 'pill-nav-idle' }}">Kursus</a>
    <a href="{{ route('guru.dashboard', ['tab' => 'kelas', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran->id, 'sub' => 'pengumpulan']) }}"
       class="pill-nav {{ $subKelas === 'pengumpulan' ? 'pill-nav-active' : 'pill-nav-idle' }}">Hasil pengumpulan</a>
    <a href="{{ route('guru.dashboard', ['tab' => 'nilai', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran->id]) }}"
       class="pill-nav pill-nav-idle">Nilai</a>
  </div>

  @if($subKelas === 'pengumpulan')
    @include('guru.kelas-pengumpulan')
  @else
    @include('guru.kelas-kursus')
  @endif
@else
  <p class="mt-6 text-sm text-brand-700">Belum ada pembagian mengajar. Hubungi Admin untuk pembagian guru-mapel-kelas.</p>
@endif
