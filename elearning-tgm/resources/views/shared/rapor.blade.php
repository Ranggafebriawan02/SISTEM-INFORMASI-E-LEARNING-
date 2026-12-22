@extends('layouts.app')

@section('title', 'Rapor Siswa • ' . $siswa->nama)
@section('breadcrumb', 'Rapor')
@section('page_title', 'Laporan Hasil Belajar (Rapor)')
@section('page_subtitle', $siswa->nama . ' • NIS ' . $siswa->nis . ' • Kelas ' . ($siswa->kelas->nama_kelas ?? '-'))

@section('content')
  <div class="card overflow-hidden">
    <div class="p-5 sm:p-7 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3 print:border-slate-400">
      <div>
        <h2 class="text-lg font-bold text-slate-900">SMA TARUNA GAJAH MADA METRO</h2>
        <p class="text-xs text-slate-500">
          Tahun Ajaran {{ $ta->tahun ?? '2026/2027' }} • Semester {{ $ta->semester ?? 'Ganjil' }}
        </p>
      </div>
      <div class="flex items-center gap-2 print:hidden">
        <a href="{{ $kembaliUrl }}" class="btn-ghost !min-h-[38px] !px-3 !text-xs">Kembali</a>
        <button type="button" onclick="window.print()" class="btn-primary btn-sm">Cetak Rapor</button>
      </div>
    </div>

    <div class="p-5 sm:p-7 space-y-5">
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm bg-slate-50 p-4 rounded-lg border border-slate-200">
        <div><span class="text-slate-500">Nama Siswa:</span> <strong class="text-slate-900">{{ $siswa->nama }}</strong></div>
        <div><span class="text-slate-500">NIS:</span> <strong class="text-slate-900">{{ $siswa->nis }}</strong></div>
        <div><span class="text-slate-500">Kelas:</span> <strong class="text-slate-900">{{ $siswa->kelas->nama_kelas ?? '-' }}</strong></div>
        <div><span class="text-slate-500">Wali Kelas:</span> <strong class="text-slate-900">{{ $siswa->kelas->waliKelas->nama ?? '-' }}</strong></div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm border border-slate-200">
          <thead class="bg-slate-50 border-b border-slate-200">
            <tr>
              <th>No</th>
              <th>Mata Pelajaran</th>
              <th>KKM</th>
              <th>Tugas</th>
              <th>UH / Kuis</th>
              <th>PTS (UTS)</th>
              <th>PAS (UAS)</th>
              <th>Remedial</th>
              <th>Nilai Akhir</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200">
            @forelse($barisRapor as $idx => $b)
              <tr>
                <td>{{ $idx + 1 }}</td>
                <td>
                  <div class="font-semibold text-slate-900">{{ $b->mapel }}</div>
                  <div class="text-[11px] text-slate-500">{{ $b->guru }}</div>
                </td>
                <td>{{ $b->kkm }}</td>
                <td>{{ $b->nilai_tugas ?? '-' }}</td>
                <td>{{ $b->nilai_harian ?? '-' }}</td>
                <td>{{ $b->nilai_uts ?? '-' }}</td>
                <td>{{ $b->nilai_uas ?? '-' }}</td>
                <td>{{ $b->remedial ?? '-' }}</td>
                <td class="font-bold">{{ $b->lengkap ? $b->nilai_akhir : '-' }}</td>
                <td>
                  @if(!$b->lengkap)
                    <span class="text-xs text-slate-500 font-semibold">Belum lengkap</span>
                  @elseif($b->tuntas)
                    <span class="text-xs text-emerald-700 font-semibold">Tuntas</span>
                  @else
                    <span class="text-xs text-red-600 font-semibold">Remedial</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="10" class="p-4 text-center text-slate-500">Belum ada data mata pelajaran.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="grid grid-cols-2 gap-6 pt-6 text-xs sm:text-sm text-center">
        <div>
          <p class="text-slate-500">Mengetahui,</p>
          <p class="font-semibold text-slate-800">Orang Tua / Wali Siswa</p>
          <div class="h-14"></div>
          <p class="border-t border-slate-400 inline-block px-8 pt-1 text-slate-600">( ................................ )</p>
        </div>
        <div>
          <p class="text-slate-500">Metro, {{ now()->translatedFormat('d F Y') }}</p>
          <p class="font-semibold text-slate-800">Wali Kelas {{ $siswa->kelas->nama_kelas ?? '' }}</p>
          <div class="h-14"></div>
          <p class="font-semibold text-slate-900 underline">{{ $siswa->kelas->waliKelas->nama ?? '................................' }}</p>
        </div>
      </div>
    </div>
  </div>
@endsection
