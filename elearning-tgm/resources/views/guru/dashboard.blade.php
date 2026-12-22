@extends('layouts.app')

@section('title', 'Dashboard Guru – SPADA SMA TGM')

@section('breadcrumb', 'Guru')
@section('page_title', ['dashboard'=>'Dashboard','materi'=>'Materi Pembelajaran','tugas'=>'Tugas & Penilaian','bank_soal'=>'Bank Soal','kuis'=>'Kuis','absensi'=>'Data Siswa / Absensi','rekap'=>'Rekap Nilai','remedial'=>'Remedial','wali_kelas'=>'Wali Kelas','profil'=>'Pengaturan'][$subtab] ?? 'Dasbor Guru')

{{-- Sub-nav dipindah ke section 'subnav' di bawah (pola sama seperti halaman Siswa) --}}

@section('subnav')
  @if($tab === 'kelas')
    <div class="bg-white border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 flex gap-2 overflow-x-auto no-scrollbar">
        <a href="{{ route('guru.dashboard', ['tab' => 'materi', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id]) }}"
           class="pill-nav {{ $subtab === 'materi' ? 'pill-nav-active' : 'pill-nav-idle' }}">Materi Pembelajaran</a>
        <a href="{{ route('guru.dashboard', ['tab' => 'tugas', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id]) }}"
           class="pill-nav {{ $subtab === 'tugas' ? 'pill-nav-active' : 'pill-nav-idle' }}">Tugas &amp; Penilaian</a>
        <a href="{{ route('guru.dashboard', ['tab' => 'bank_soal', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id, 'mapel_id' => $selectedMapelId]) }}"
           class="pill-nav {{ $subtab === 'bank_soal' ? 'pill-nav-active' : 'pill-nav-idle' }}">Bank Soal</a>
        <a href="{{ route('guru.dashboard', ['tab' => 'kuis', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id]) }}"
           class="pill-nav {{ $subtab === 'kuis' ? 'pill-nav-active' : 'pill-nav-idle' }}">Kuis</a>
      </div>
    </div>
  @endif
@endsection

@section('content')
  <div class="card p-4">
    {{-- Penanda besar: kelas & mapel yang sedang dibuka, agar guru tidak salah kelas/mapel --}}
    @if($subtab !== 'bank_soal')
      <div class="bg-indigo-50 border border-indigo-200 rounded-lg px-4 py-3.5 flex flex-wrap items-center justify-between gap-x-4 gap-y-1">
        <div class="min-w-0">
          <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Sedang berada di</p>
          <p class="text-xl sm:text-2xl font-bold text-indigo-900 leading-snug mt-0.5">
            @if($subtab === 'wali_kelas')
              {{ $waliKelas ? 'Wali Kelas '.$waliKelas->nama_kelas : 'Belum ditunjuk sebagai wali kelas' }}
            @elseif($pengajaran)
              Kelas {{ $pengajaran->kelas->nama_kelas ?? '-' }} &bull; {{ $pengajaran->mapel->nama_mapel ?? '-' }}
            @else
              Belum ada kelas &amp; mata pelajaran terpilih
            @endif
          </p>
        </div>
        <p class="text-xs font-medium text-indigo-600">
          {{ $subtab === 'wali_kelas' ? 'Kelas perwalian Anda, ditetapkan oleh Admin.' : 'Periksa kelas & mapel ini sebelum membuat atau mengisi data.' }}
        </p>
      </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $subtab !== 'bank_soal' ? 'mt-4' : '' }}">
      <div>
        <h2 class="text-base font-bold text-slate-900">Dashboard Guru — {{ $guru->nama }}</h2>
        <p class="text-xs text-slate-500">Kode Guru: {{ $guru->kode_guru }}</p>
      </div>
      @if($kelasOptionsGuru->count() > 0 && $subtab !== 'bank_soal' && $subtab !== 'wali_kelas')
        <form method="GET" class="flex flex-wrap items-center gap-3 sm:gap-4">
          <input type="hidden" name="tab" value="{{ $subtab }}" />
          @if($selectedKuis)
            <input type="hidden" name="kuis_id" value="{{ $selectedKuis->id }}" />
          @endif
          <div class="flex items-center gap-2">
            <label class="text-sm font-semibold text-slate-600">Kelas</label>
            <select name="kelas_id" onchange="this.form.submit()" class="text-sm font-semibold min-w-[110px]">
              @foreach($kelasOptionsGuru as $k)
                <option value="{{ $k->id }}" {{ (int)$selectedKelasId === $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
              @endforeach
            </select>
          </div>
          <div class="flex items-center gap-2">
            <label class="text-sm font-semibold text-slate-600">Mapel</label>
            <select name="pengajaran_id" onchange="this.form.submit()" class="text-sm font-semibold min-w-[180px]">
              @foreach($pengajaranOptions as $p)
                <option value="{{ $p->id }}" {{ $pengajaran?->id === $p->id ? 'selected' : '' }}>
                  {{ $p->mapel->nama_mapel }}
                </option>
              @endforeach
            </select>
          </div>
        </form>
      @elseif($pengajaranList->count() > 0 && $subtab !== 'bank_soal' && $subtab !== 'wali_kelas')
        <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">Mapel Anda sudah terdaftar, tetapi belum ditetapkan ke kelas. Minta admin menetapkan kelas pada menu Pengajaran.</p>
      @endif
    </div>
  </div>

  @if($subtab === 'dashboard')
    @include('guru.beranda')
  @elseif($subtab === 'bank_soal')
    @include('guru.bank-soal')
  @elseif(!$pengajaran && in_array($subtab, ['materi','tugas','kuis','rekap','remedial']))
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 text-sm text-amber-800">
      Anda belum memiliki pembagian mengajar. Hubungi Admin untuk pembagian guru-mapel-kelas.
    </div>

  @elseif($subtab === 'materi')
    @include('guru.materi')
  @elseif($subtab === 'tugas')
    @include('guru.tugas')
  @elseif($subtab === 'kuis')
    @include('guru.kuis')
  @elseif($subtab === 'absensi')
    @include('guru.absensi')
  @elseif($subtab === 'rekap')
    @include('guru.rekap-nilai')
  @elseif($subtab === 'remedial')
    @include('guru.remedial')
  @elseif($subtab === 'wali_kelas')
    @include('guru.wali-kelas')
  @elseif($subtab === 'profil')
    @include('guru.pengaturan')
  @endif
@endsection