@extends('layouts.app')

@section('title', 'Dashboard Siswa – SPADA SMA TGM')

@php
    $tabRaw   = $tab ?? request('tab', 'dashboard');
    $tab      = in_array($tabRaw, ['dashboard', 'mapel', 'pengaturan'], true)
        ? $tabRaw
        : ($tabRaw === 'beranda' ? 'dashboard' : 'dashboard');

    // Alias lama: ?tab=nilai membuka rekap nilai mata pelajaran pertama.
    if ($tabRaw === 'nilai') {
        $tab = 'mapel';
    }

    $pilihId  = request('pengajaran') ?: ($tabRaw === 'nilai' ? $pengajaranList->first()?->id : null);
    $pilih    = ($tab === 'mapel' && $pilihId) ? $pengajaranList->firstWhere('id', (int) $pilihId) : null;
    $subTab   = $tabRaw === 'nilai'
        ? 'nilai'
        : (in_array(request('sub', 'kursus'), ['kursus', 'nilai'], true) ? request('sub', 'kursus') : 'kursus');

    $judulTab = match ($tab) {
        'mapel'      => $pilih ? $pilih->mapel->nama_mapel : 'Mata Pelajaran',
        'pengaturan' => 'Pengaturan',
        default      => 'Dashboard',
    };

    $cover = ['bg-indigo-400', 'bg-slate-400', 'bg-indigo-600'];

    // Progres per mata pelajaran = (tugas dikumpulkan + kuis selesai) / (semua tugas + kuis)
    $progres = [];
    foreach ($pengajaranList as $pp) {
        $tg      = $tugasList->filter(fn ($x) => $x->pengajaran->id == $pp->id);
        $ks      = $kuisList->filter(fn ($x) => $x->pengajaran->id == $pp->id);
        $total   = $tg->count() + $ks->count();
        $selesai = $tg->filter(fn ($x) => $x->pengumpulan->first())->count()
                 + $ks->filter(fn ($x) => $x->hasilKuis->first())->count();

        $progres[$pp->id] = [
            'total'   => $total,
            'selesai' => $selesai,
            'persen'  => $total ? (int) round($selesai / $total * 100) : 0,
        ];
    }

    $fmtWaktu = fn ($dt) => \Carbon\Carbon::parse($dt)->format('d M Y H:i');

    $tugasBelum = $tugasList->filter(fn ($x) => !$x->pengumpulan->first())->sortBy('batas_waktu');
    $tugasSudah = $tugasList->filter(fn ($x) => (bool) $x->pengumpulan->first())->sortByDesc('updated_at');

    // Timeline tugas baru, kuis, dan batas waktu pengumpulan
    $timeline = collect();
    foreach ($tugasList as $t) {
        $kumpul = $t->pengumpulan->first();
        $timeline->push([
            'jenis'       => 'Tugas',
            'badge'       => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'judul'       => $t->judul,
            'mapel'       => $t->pengajaran->mapel->nama_mapel,
            'waktu'       => \Carbon\Carbon::parse($t->batas_waktu),
            'label_waktu' => 'Batas: ' . $fmtWaktu($t->batas_waktu),
            'status'      => $kumpul
                ? ($kumpul->nilai !== null ? 'Sudah Dinilai (' . $kumpul->nilai . ')' : strtoupper(str_replace('_', ' ', $kumpul->status)))
                : 'Belum Mengumpulkan',
            'url'         => route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $t->pengajaran->id]),
        ]);
    }
    foreach ($kuisList as $k) {
        $hasil = $k->hasilKuis->first();
        $timeline->push([
            'jenis'       => 'Kuis',
            'badge'       => 'bg-amber-50 text-amber-700 border-amber-200',
            'judul'       => $k->judul,
            'mapel'       => $k->pengajaran->mapel->nama_mapel,
            'waktu'       => \Carbon\Carbon::parse($k->jadwal_selesai),
            'label_waktu' => 'Selesai: ' . $fmtWaktu($k->jadwal_selesai),
            'status'      => $hasil ? 'Selesai (' . number_format($hasil->skor, 2) . ')' : 'Belum Dikerjakan',
            'url'         => route('siswa.kuis.show', $k),
        ]);
    }
    $timeline = $timeline->sortBy('waktu')->take(6);
@endphp

@section('breadcrumb')
    @if($pilih)
        <a href="{{ route('siswa.dashboard', ['tab' => 'mapel']) }}" class="hover:underline">Mata Pelajaran</a>
        / {{ $siswa->kelas->nama_kelas }}
        / {{ $pilih->mapel->nama_mapel }}
    @else
        <a href="{{ route('siswa.dashboard', ['tab' => 'dashboard']) }}" class="hover:underline">Dashboard</a>
        / {{ $judulTab }}
    @endif
@endsection

@section('page_title', $judulTab)

@section('page_subtitle', $pilih
    ? ('Guru: ' . $pilih->guru->nama . ' • KKM ' . $pilih->kkm)
    : ($siswa->nama . ' • NIS ' . $siswa->nis . ' • Kelas ' . $siswa->kelas->nama_kelas))

@section('subnav')
    @if($pilih)
        <div class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 flex flex-wrap items-center justify-between gap-2">
                <div class="flex gap-2 overflow-x-auto">
                    <a href="{{ route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $pilih->id, 'sub' => 'kursus']) }}"
                       class="pill-nav {{ $subTab === 'kursus' ? 'pill-nav-active' : 'pill-nav-idle' }}">
                        Kursus
                    </a>
                    <a href="{{ route('siswa.dashboard', ['tab' => 'mapel', 'pengajaran' => $pilih->id, 'sub' => 'nilai']) }}"
                       class="pill-nav {{ $subTab === 'nilai' ? 'pill-nav-active' : 'pill-nav-idle' }}">
                        Nilai & Remedial
                    </a>
                </div>
                <a href="{{ route('siswa.dashboard', ['tab' => 'mapel']) }}" class="btn-ghost !min-h-[36px] !px-3 !text-xs">
                    Daftar Mapel
                </a>
            </div>
        </div>
    @endif
@endsection

@section('content')
    @if($tab === 'dashboard')
        @include('siswa.beranda')
    @elseif($tab === 'mapel' && $pilih)
        @include('siswa.detail-mapel')
    @elseif($tab === 'mapel')
        @include('siswa.mapel')
    @elseif($tab === 'pengaturan')
        @include('siswa.pengaturan')
    @endif
@endsection