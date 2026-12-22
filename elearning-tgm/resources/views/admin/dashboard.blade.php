@extends('layouts.app')

@section('title', 'Dashboard Admin • SPADA SMA TGM')

@section('breadcrumb', 'Admin')

@php
    // Menu utama navbar: key => [ikon, label]
    // 'tahun' adalah sub-tab Ringkasan, 'users' sub-tab Pengaturan.
    $menus = [
        'ringkasan'  => ['•', 'Ringkasan'],
        'guru'       => ['•', 'Data Guru'],
        'siswa'      => ['•', 'Data Siswa'],
        'kelas'      => ['•', 'Kelas & Wali Kelas'],
        'mapel'      => ['•', 'Mata Pelajaran'],
        'pengajaran' => ['•', 'Pembagian Mengajar'],
        'pengaturan' => ['•', 'Pengaturan'],
    ];

    // Kelas CSS yang dipakai berulang
    $card   = 'card';
    $input  = 'w-full';
    $btnPri = 'btn-primary';
    $btnDel = 'btn-danger-ghost';
    $th     = '';
    $td     = '';
    $confirmHapus = "return confirm('Yakin ingin menghapus data ini?')";
@endphp

@section('page_title', $menus[$tab][1] ?? 'Dasbor Admin')
@section('page_subtitle', [
    'ringkasan'  => 'Ringkasan data akademik sekolah.',
    'guru'       => 'Kelola data guru dan akun login mereka.',
    'siswa'      => 'Kelola data siswa dan akun login mereka.',
    'kelas'      => 'Atur kelas dan wali kelasnya.',
    'mapel'      => 'Daftar mata pelajaran.',
    'pengajaran' => 'Tentukan guru, mata pelajaran, dan kelas.',
    'pengaturan' => 'Profil, kata sandi, dan akun pengguna.',
][$tab] ?? '')

{{-- ===================== SUBNAV (pola sama seperti halaman Siswa) ===================== --}}
@section('subnav')
  @if($tab === 'ringkasan')
    <div class="bg-white border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 flex gap-2 overflow-x-auto no-scrollbar">
        <a href="{{ route('admin.dashboard', ['tab' => 'ringkasan']) }}"
           class="pill-nav {{ $subtab === 'ringkasan' ? 'pill-nav-active' : 'pill-nav-idle' }}">Ringkasan</a>
        <a href="{{ route('admin.dashboard', ['tab' => 'tahun']) }}"
           class="pill-nav {{ $subtab === 'tahun' ? 'pill-nav-active' : 'pill-nav-idle' }}">Tahun Ajaran</a>
      </div>
    </div>
  @elseif($tab === 'pengaturan')
    <div class="bg-white border-b border-slate-200">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 flex gap-2 overflow-x-auto no-scrollbar">
        <a href="{{ route('admin.dashboard', ['tab' => 'pengaturan']) }}"
           class="pill-nav {{ $subtab === 'profil' ? 'pill-nav-active' : 'pill-nav-idle' }}">Profil &amp; Kata Sandi</a>
        <a href="{{ route('admin.dashboard', ['tab' => 'users']) }}"
           class="pill-nav {{ $subtab === 'users' ? 'pill-nav-active' : 'pill-nav-idle' }}">Reset Password User</a>
      </div>
    </div>
  @endif
@endsection

{{-- ===================== KONTEN ===================== --}}
@section('content')

  @if($subtab === 'ringkasan')
    @include('admin.ringkasan')
  @elseif($subtab === 'tahun')
    @include('admin.tahun-ajaran')
  @elseif($subtab === 'guru')
    @include('admin.guru')
  @elseif($subtab === 'siswa')
    @include('admin.siswa')
  @elseif($subtab === 'kelas')
    @include('admin.kelas')
  @elseif($subtab === 'mapel')
    @include('admin.mapel')
  @elseif($subtab === 'pengajaran')
    @include('admin.pengajaran')
  @elseif($subtab === 'profil')
    @include('admin.pengaturan')
  @elseif($subtab === 'users')
    @include('admin.users')
  @endif

@endsection