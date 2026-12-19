@extends('layouts.app')

@section('title', 'Dashboard Siswa – SPADA SMA TGM')

@section('sidebar')
<aside id="mobile-sidebar" class="hidden lg:block w-full lg:w-64 shrink-0 space-y-3">
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-3 space-y-1">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-2 py-1">Menu Siswa</p>
    <a href="{{ route('siswa.dashboard', ['tab' => 'beranda']) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'beranda' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>🏠</span> Beranda
    </a>
    <a href="{{ route('siswa.dashboard', ['tab' => 'mapel']) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'mapel' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>📘</span> Mata Pelajaran
    </a>
    <a href="{{ route('siswa.dashboard', ['tab' => 'materi']) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'materi' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>📚</span> Materi
    </a>
    <a href="{{ route('siswa.dashboard', ['tab' => 'tugas']) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'tugas' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>📝</span> Tugas
    </a>
    <a href="{{ route('siswa.dashboard', ['tab' => 'kuis']) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'kuis' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>🧪</span> Kuis
    </a>
    <a href="{{ route('siswa.dashboard', ['tab' => 'nilai']) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'nilai' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>📊</span> Nilai & Remedial
    </a>
    <a href="{{ route('siswa.dashboard', ['tab' => 'pengumuman']) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'pengumuman' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>📢</span> Pengumuman
    </a>
  </div>
</aside>
@endsection

@section('content')
  <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
    <h2 class="font-bold text-slate-900">Selamat Datang, {{ $siswa->nama }}</h2>
    <p class="text-xs text-slate-500">NIS: {{ $siswa->nis }} • Kelas {{ $siswa->kelas->nama_kelas }}</p>
  </div>

  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
    <a href="{{ route('siswa.dashboard', ['tab' => 'mapel']) }}" class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm hover:border-[#0d3b66]"><p class="text-[11px] text-slate-500">Jumlah Mapel</p><p class="text-xl font-bold text-[#0d3b66]">{{ $pengajaranList->count() }}</p></a>
    <a href="{{ route('siswa.dashboard', ['tab' => 'materi']) }}" class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm hover:border-emerald-500"><p class="text-[11px] text-slate-500">Jumlah Materi</p><p class="text-xl font-bold text-emerald-600">{{ $materis->count() }}</p></a>
    <a href="{{ route('siswa.dashboard', ['tab' => 'tugas']) }}" class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm hover:border-amber-500"><p class="text-[11px] text-slate-500">Jumlah Tugas</p><p class="text-xl font-bold text-amber-600">{{ $tugasList->count() }}</p></a>
    <a href="{{ route('siswa.dashboard', ['tab' => 'kuis']) }}" class="bg-white p-3 rounded-xl border border-slate-200 shadow-sm hover:border-purple-500"><p class="text-[11px] text-slate-500">Jumlah Kuis</p><p class="text-xl font-bold text-purple-600">{{ $kuisList->count() }}</p></a>
  </div>

  @if($tab === 'beranda')
    <div class="space-y-4">
      <div class="flex items-center justify-between gap-2">
        <h3 class="font-bold text-slate-800">Semua Tugas yang Ditugaskan</h3>
        <span class="text-xs font-bold px-2.5 py-1 bg-amber-100 text-amber-700 rounded-full">{{ $tugasList->count() }} tugas</span>
      </div>
      @forelse($tugasList as $t)
        @php $kumpul = $t->pengumpulan->first(); @endphp
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
          <div class="flex flex-wrap justify-between items-center gap-2">
            <span class="text-xs font-semibold px-2.5 py-0.5 bg-blue-50 text-[#0d3b66] rounded-full">{{ $t->pengajaran->mapel->nama_mapel }}</span>
            <span class="text-xs text-slate-500">Batas: {{ \Carbon\Carbon::parse($t->batas_waktu)->format('d M Y H:i') }}</span>
          </div>
          <h4 class="font-bold text-slate-900">{{ $t->judul }}</h4>
          @if($t->deskripsi)<p class="text-xs sm:text-sm text-slate-600">{{ $t->deskripsi }}</p>@endif
          @if($t->lampiran)
            <a href="{{ asset('storage/' . $t->lampiran) }}" target="_blank" class="inline-block text-xs bg-slate-100 px-3 py-1 rounded-lg font-medium">Unduh Lampiran Soal</a>
          @endif

          @if($kumpul)
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs space-y-1">
              <p>Status: <strong class="{{ $kumpul->status === 'terlambat' ? 'text-red-600' : 'text-emerald-600' }}">{{ strtoupper(str_replace('_', ' ', $kumpul->status)) }}</strong>
                • <a href="{{ asset('storage/' . $kumpul->file_path) }}" target="_blank" class="text-blue-600 underline">File Terkirim</a>
              </p>
              <p>Nilai: <strong>{{ $kumpul->nilai ?? 'Belum dinilai' }}</strong> {{ $kumpul->komentar ? '• Komentar: ' . $kumpul->komentar : '' }}</p>
            </div>
          @else
            <p class="text-xs text-amber-700 font-semibold">Status: Belum dikumpulkan</p>
          @endif

          <form method="POST" action="{{ route('siswa.tugas.kumpul', $t) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2 pt-1">
            @csrf
            <input type="file" name="file_jawaban" required class="text-xs border rounded-lg p-2 flex-1 bg-slate-50" />
            <button type="submit" class="bg-[#0d3b66] hover:bg-[#144d82] text-white text-xs px-4 py-2 rounded-lg font-semibold">
              {{ $kumpul ? 'Kumpulkan Ulang' : 'Kumpulkan Tugas' }}
            </button>
          </form>
        </div>
      @empty
        <div class="bg-white p-6 rounded-xl border text-sm text-slate-500 text-center">Belum ada tugas yang ditugaskan untuk kelas Anda.</div>
      @endforelse
    </div>

    <h3 class="font-bold text-slate-800">Mata Pelajaran Saya</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      @forelse($pengajaranList as $p)
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm space-y-2">
          <span class="text-xs font-semibold px-2.5 py-1 bg-blue-50 text-[#0d3b66] rounded-full border border-blue-200">{{ $p->mapel->nama_mapel }}</span>
          <h3 class="font-bold text-slate-800 pt-1">{{ $p->guru->nama }}</h3>
          <p class="text-xs text-slate-500">KKM: {{ $p->kkm }} • {{ $p->tahunAjaran->tahun }} ({{ $p->tahunAjaran->semester }})</p>
          <div class="flex gap-2 pt-2">
            <a href="{{ route('siswa.dashboard', ['tab' => 'materi']) }}" class="flex-1 text-center text-xs bg-slate-100 hover:bg-slate-200 py-2 rounded-lg font-medium">Materi</a>
            <a href="{{ route('siswa.dashboard', ['tab' => 'tugas']) }}" class="flex-1 text-center text-xs bg-[#0d3b66] hover:bg-[#144d82] text-white py-2 rounded-lg font-medium">Tugas</a>
          </div>
        </div>
      @empty
        <div class="col-span-full bg-white p-6 rounded-xl border text-sm text-slate-500 text-center">Belum ada mata pelajaran untuk kelas Anda.</div>
      @endforelse
    </div>

  @elseif($tab === 'mapel')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      @forelse($pengajaranList as $p)
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm space-y-2">
          <span class="text-xs font-semibold px-2.5 py-1 bg-blue-50 text-[#0d3b66] rounded-full border border-blue-200">{{ $p->mapel->nama_mapel }}</span>
          <h3 class="font-bold text-slate-800 pt-1">{{ $p->guru->nama }}</h3>
          <p class="text-xs text-slate-500">KKM: {{ $p->kkm }} • {{ $p->tahunAjaran->tahun }} ({{ $p->tahunAjaran->semester }})</p>
          <div class="flex gap-2 pt-2">
            <a href="{{ route('siswa.dashboard', ['tab' => 'materi']) }}" class="flex-1 text-center text-xs bg-slate-100 hover:bg-slate-200 py-2 rounded-lg font-medium">Materi</a>
            <a href="{{ route('siswa.dashboard', ['tab' => 'tugas']) }}" class="flex-1 text-center text-xs bg-[#0d3b66] hover:bg-[#144d82] text-white py-2 rounded-lg font-medium">Tugas</a>
          </div>
        </div>
      @empty
        <div class="col-span-full bg-white p-6 rounded-xl border text-sm text-slate-500 text-center">Belum ada mata pelajaran untuk kelas Anda.</div>
      @endforelse
    </div>

  @elseif($tab === 'materi')
    <div class="space-y-3">
      @forelse($materis as $m)
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-2">
          <div class="flex justify-between items-center">
            <span class="text-xs font-semibold px-2.5 py-0.5 bg-blue-50 text-[#0d3b66] rounded-full">{{ $m->pengajaran->mapel->nama_mapel }} • Pertemuan {{ $m->pertemuan }}</span>
          </div>
          <h4 class="font-bold text-slate-900">{{ $m->judul }}</h4>
          @if($m->deskripsi)<p class="text-xs sm:text-sm text-slate-600">{{ $m->deskripsi }}</p>@endif
          <div class="flex flex-wrap gap-2 pt-1">
            @if($m->file_path)
              <a href="{{ asset('storage/' . $m->file_path) }}" target="_blank" class="text-xs bg-emerald-600 text-white px-3 py-1.5 rounded-lg font-semibold">Unduh Materi</a>
            @endif
            @if($m->tautan)
              <a href="{{ $m->tautan }}" target="_blank" class="text-xs bg-blue-600 text-white px-3 py-1.5 rounded-lg font-semibold">Buka Tautan</a>
            @endif
          </div>
        </div>
      @empty
        <div class="bg-white p-6 rounded-xl border text-sm text-slate-500 text-center">Belum ada materi tersedia.</div>
      @endforelse
    </div>

  @elseif($tab === 'tugas')
    <div class="space-y-4">
      @forelse($tugasList as $t)
        @php $kumpul = $t->pengumpulan->first(); @endphp
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
          <div class="flex flex-wrap justify-between items-center gap-2">
            <span class="text-xs font-semibold px-2.5 py-0.5 bg-blue-50 text-[#0d3b66] rounded-full">{{ $t->pengajaran->mapel->nama_mapel }}</span>
            <span class="text-xs text-slate-500">Batas: {{ \Carbon\Carbon::parse($t->batas_waktu)->format('d M Y H:i') }}</span>
          </div>
          <h4 class="font-bold text-slate-900">{{ $t->judul }}</h4>
          @if($t->deskripsi)<p class="text-xs sm:text-sm text-slate-600">{{ $t->deskripsi }}</p>@endif
          @if($t->lampiran)
            <a href="{{ asset('storage/' . $t->lampiran) }}" target="_blank" class="inline-block text-xs bg-slate-100 px-3 py-1 rounded-lg font-medium">Unduh Lampiran Soal</a>
          @endif

          @if($kumpul)
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs space-y-1">
              <p>Status: <strong class="{{ $kumpul->status === 'terlambat' ? 'text-red-600' : 'text-emerald-600' }}">{{ strtoupper(str_replace('_', ' ', $kumpul->status)) }}</strong>
                • <a href="{{ asset('storage/' . $kumpul->file_path) }}" target="_blank" class="text-blue-600 underline">File Terkirim</a>
              </p>
              <p>Nilai: <strong>{{ $kumpul->nilai ?? 'Belum dinilai' }}</strong> {{ $kumpul->komentar ? '• Komentar: ' . $kumpul->komentar : '' }}</p>
            </div>
          @else
            <p class="text-xs text-amber-700 font-semibold">Status: Belum dikumpulkan</p>
          @endif

          <form method="POST" action="{{ route('siswa.tugas.kumpul', $t) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2 pt-1">
            @csrf
            <input type="file" name="file_jawaban" required class="text-xs border rounded-lg p-2 flex-1 bg-slate-50" />
            <button type="submit" class="bg-[#0d3b66] hover:bg-[#144d82] text-white text-xs px-4 py-2 rounded-lg font-semibold">
              {{ $kumpul ? 'Kumpulkan Ulang' : 'Kumpulkan Tugas' }}
            </button>
          </form>
        </div>
      @empty
        <div class="bg-white p-6 rounded-xl border text-sm text-slate-500 text-center">Belum ada tugas.</div>
      @endforelse
    </div>

  @elseif($tab === 'kuis')
    <div class="space-y-4">
      @forelse($kuisList as $k)
        @php
          $hasil = $k->hasilKuis->first();
          $now = now();
          $belumMulai = $now->lt($k->jadwal_mulai);
          $sudahSelesai = $now->gt($k->jadwal_selesai);
          $sedangBerlangsung = !$belumMulai && !$sudahSelesai;
        @endphp
        <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
          <div class="flex flex-wrap justify-between items-start gap-2">
            <div>
              <span class="text-xs font-semibold px-2.5 py-0.5 bg-blue-50 text-[#0d3b66] rounded-full">{{ $k->pengajaran->mapel->nama_mapel }}</span>
              <h4 class="font-bold text-slate-900 mt-1.5">{{ $k->judul }}</h4>
              <p class="text-xs text-slate-500">Durasi: {{ $k->durasi_menit }} menit • Jumlah soal: {{ $k->soal_kuis_count }}</p>
              <p class="text-xs text-slate-500">Jadwal: {{ \Carbon\Carbon::parse($k->jadwal_mulai)->format('d M Y H:i') }} s/d {{ \Carbon\Carbon::parse($k->jadwal_selesai)->format('d M Y H:i') }}</p>
            </div>
            <div class="text-right">
              @if($hasil)
                <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">Selesai</span>
              @elseif($belumMulai)
                <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200">Belum Mulai</span>
              @elseif($sudahSelesai)
                <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full bg-red-50 text-red-700 border border-red-200">Berakhir</span>
              @else
                <span class="inline-block text-xs font-semibold px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200">Berlangsung</span>
              @endif
            </div>
          </div>

          @if($hasil)
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
              <p>Skor Anda: <strong class="{{ $hasil->skor >= 75 ? 'text-emerald-700' : 'text-red-600' }}">{{ number_format($hasil->skor, 2) }}</strong></p>
              <p class="text-xs text-slate-500">Selesai pada: {{ $hasil->selesai_pada ? \Carbon\Carbon::parse($hasil->selesai_pada)->format('d M Y H:i') : '-' }}</p>
            </div>
            <a href="{{ route('siswa.kuis.show', $k) }}" class="inline-block text-xs bg-slate-100 hover:bg-slate-200 px-4 py-2 rounded-lg font-semibold">Lihat Hasil</a>
          @elseif($sedangBerlangsung)
            <a href="{{ route('siswa.kuis.show', $k) }}" class="inline-block text-xs bg-[#0d3b66] hover:bg-[#144d82] text-white px-4 py-2 rounded-lg font-semibold">Kerjakan Kuis</a>
          @elseif($belumMulai)
            <p class="text-xs text-slate-500">Kuis belum dapat dikerjakan.</p>
          @else
            <p class="text-xs text-red-600">Waktu kuis sudah berakhir dan Anda belum mengerjakan.</p>
          @endif
        </div>
      @empty
        <div class="bg-white p-6 rounded-xl border text-sm text-slate-500 text-center">Belum ada kuis.</div>
      @endforelse
    </div>

  @elseif($tab === 'nilai')
    <div class="space-y-4">
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-4 border-b">
          <h3 class="font-bold text-slate-800">Rekap Nilai Saya</h3>
          <p class="text-xs text-slate-500">Nilai per mata pelajaran.</p>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-slate-50 border-b"><tr><th class="p-2.5">Mapel</th><th class="p-2.5">Rata-rata Tugas Online</th><th class="p-2.5">Rata-rata Kuis</th><th class="p-2.5">Tugas/Luring</th><th class="p-2.5">UTS</th><th class="p-2.5">UAS</th><th class="p-2.5">Remedial Terbaik</th><th class="p-2.5">Akhir</th><th class="p-2.5">KKM</th><th class="p-2.5">Status</th></tr></thead>
            <tbody class="divide-y">
              @forelse($nilaiList as $n)
                <tr>
                  <td class="p-2.5 font-medium">{{ $n->pengajaran->mapel->nama_mapel }}</td>
                  <td class="p-2.5">{{ $n->rata_tugas ?? '-' }}</td>
                  <td class="p-2.5">{{ $n->rata_kuis ?? '-' }}</td>
                  <td class="p-2.5">{{ $n->nilai_tugas_luring ?? '-' }}</td>
                  <td class="p-2.5">{{ $n->nilai_uts ?? '-' }}</td>
                  <td class="p-2.5">{{ $n->nilai_uas ?? '-' }}</td>
                  <td class="p-2.5">{{ $n->remedial_terbaik ?? '-' }}</td>
                  <td class="p-2.5 font-semibold">{{ $n->nilai_akhir }}</td>
                  <td class="p-2.5">{{ $n->pengajaran->kkm }}</td>
                  <td class="p-2.5">
                    <span class="text-xs font-semibold {{ $n->nilai_akhir >= $n->pengajaran->kkm ? 'text-emerald-700' : 'text-red-600' }}">{{ $n->nilai_akhir >= $n->pengajaran->kkm ? 'Tuntas' : 'Remedial' }}</span>
                  </td>
                </tr>
              @empty
                <tr><td colspan="10" class="p-4 text-center text-slate-500">Belum ada nilai.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 space-y-3">
        <h3 class="font-bold text-slate-800">Remedial</h3>
        @forelse($remedials as $rem)
          <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm space-y-2">
            <div class="flex flex-wrap justify-between gap-2">
              <div>
                <p class="font-semibold text-slate-900">{{ $rem->nilai->pengajaran->mapel->nama_mapel ?? 'Mapel' }}</p>
                <p class="text-xs text-slate-600">{{ $rem->tugas_remedial }}</p>
              </div>
              <span class="text-xs font-semibold px-2 py-1 rounded-full {{ $rem->status === 'selesai' ? 'bg-emerald-100 text-emerald-700' : ($rem->status === 'dikumpulkan' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600') }}">{{ strtoupper($rem->status) }}</span>
            </div>
            @if($rem->file_jawaban)
              <p class="text-xs">File: <a href="{{ asset('storage/' . $rem->file_jawaban) }}" target="_blank" class="text-blue-600 underline">Lihat jawaban</a></p>
            @endif
            @if($rem->nilai_remedial !== null)
              <p class="text-xs">Nilai remedial: <strong>{{ $rem->nilai_remedial }}</strong></p>
            @endif
            <form method="POST" action="{{ route('siswa.remedial.kumpul', $rem) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2">
              @csrf
              <input type="file" name="file_jawaban" required class="text-xs border rounded-lg p-2 flex-1 bg-white" />
              <button type="submit" class="bg-[#0d3b66] hover:bg-[#144d82] text-white text-xs px-4 py-2 rounded-lg font-semibold">{{ $rem->file_jawaban ? 'Kumpulkan Ulang' : 'Kumpulkan Jawaban' }}</button>
            </form>
          </div>
        @empty
          <p class="text-sm text-slate-500">Tidak ada remedial.</p>
        @endforelse
      </div>
    </div>

  @elseif($tab === 'pengumuman')
    <div class="space-y-3">
      @forelse($pengumumans as $p)
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-2">
          <div class="flex justify-between items-start gap-2">
            <div>
              <p class="font-bold text-slate-900">{{ $p->judul }}</p>
              <p class="text-[11px] text-slate-500">Oleh: {{ $p->user->name ?? '-' }} • {{ $p->created_at->format('d M Y H:i') }} • {{ $p->kelas ? 'Kelas '.$p->kelas->nama_kelas : 'Umum' }}</p>
            </div>
            <span class="text-[11px] px-2 py-0.5 rounded-full bg-blue-50 text-blue-700 border border-blue-200">{{ $p->kelas ? 'Kelas' : 'Umum' }}</span>
          </div>
          <p class="text-sm text-slate-700 whitespace-pre-line">{{ $p->isi }}</p>
        </div>
      @empty
        <div class="bg-white p-6 rounded-xl border border-slate-200 text-sm text-slate-500 text-center">Belum ada pengumuman.</div>
      @endforelse
    </div>
  @endif
@endsection