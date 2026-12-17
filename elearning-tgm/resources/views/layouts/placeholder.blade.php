@extends('layouts.app')

@section('title', 'Dashboard ' . $role . ' • SPADA SMA TGM')

@section('content')
  <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
    <h2 class="text-lg font-bold text-slate-900">Dashboard {{ $role }}</h2>
    <p class="text-sm text-slate-600 mt-1">
      Login & middleware peran <strong>{{ $role }}</strong> sudah aktif. Fitur lengkap modul {{ $role }} akan dibangun pada fase berikutnya.
    </p>
  </div>
@endsection
