@extends('layouts.app')

@section('title', 'Kuis – SPADA SMA TGM')

@section('sidebar')
<aside id="mobile-sidebar" class="hidden lg:block w-full lg:w-64 shrink-0 space-y-3">
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-3 space-y-1">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-2 py-1">Menu Siswa</p>
    <a href="{{ route('siswa.dashboard', ['tab' => 'kuis']) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium bg-[#0d3b66] text-white">
      <span>←</span> Kembali ke Daftar Kuis
    </a>
  </div>
</aside>
@endsection

@section('content')
  <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row sm:items-start justify-between gap-3">
    <div>
      <p class="text-xs text-slate-500">{{ $kuis->pengajaran->mapel->nama_mapel }} • Kelas {{ $kuis->pengajaran->kelas->nama_kelas }}</p>
      <h2 class="font-bold text-slate-900 text-lg">{{ $kuis->judul }}</h2>
      <p class="text-xs text-slate-500 mt-1">Durasi: {{ $kuis->durasi_menit }} menit • Jumlah soal: {{ $kuis->soalKuis->count() }}</p>
      <p class="text-xs text-slate-500">Jadwal: {{ \Carbon\Carbon::parse($kuis->jadwal_mulai)->format('d M Y H:i') }} s/d {{ \Carbon\Carbon::parse($kuis->jadwal_selesai)->format('d M Y H:i') }}</p>
    </div>
    @if(!$hasil)
      <div class="shrink-0 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 text-center">
        <p class="text-[11px] text-amber-700 font-semibold uppercase tracking-wider">Sisa Waktu</p>
        <p id="timer" class="text-2xl font-extrabold text-amber-800 tabular-nums">--:--</p>
      </div>
    @else
      <div class="shrink-0 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3 text-center">
        <p class="text-[11px] text-emerald-700 font-semibold uppercase tracking-wider">Skor</p>
        <p class="text-2xl font-extrabold {{ $hasil->skor >= 75 ? 'text-emerald-700' : 'text-red-600' }}">{{ number_format($hasil->skor, 2) }}</p>
      </div>
    @endif
  </div>

  @if($hasil)
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4">
      <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
        <p class="font-semibold text-slate-800">Kuis sudah dikerjakan.</p>
        <p class="text-xs text-slate-500">Selesai pada: {{ $hasil->selesai_pada ? \Carbon\Carbon::parse($hasil->selesai_pada)->format('d M Y H:i') : '-' }}</p>
      </div>

      @foreach($kuis->soalKuis as $i => $soal)
        @php
          $jawab = $hasil->jawaban_json[$soal->id] ?? null;
          $kunci = $soal->bankSoal->kunci_jawaban;
          $benar = $soal->bankSoal->jenis === 'pilihan_ganda'
            ? strtoupper((string)$jawab) === strtoupper((string)$kunci)
            : mb_strtolower(trim((string)$jawab)) === mb_strtolower(trim((string)$kunci));
        @endphp
        <div class="p-4 rounded-xl border {{ $benar ? 'border-emerald-200 bg-emerald-50/40' : 'border-red-200 bg-red-50/30' }}">
          <div class="flex items-start justify-between gap-2">
            <p class="font-semibold text-slate-900 text-sm">{{ $i + 1 }}. {{ $soal->bankSoal->pertanyaan }}</p>
            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $benar ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">{{ $benar ? 'Benar' : 'Salah' }}</span>
          </div>
          @if($soal->bankSoal->jenis === 'pilihan_ganda')
            <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-1 text-xs">
              @foreach(['A','B','C','D'] as $opt)
                @php
                  $teks = $soal->bankSoal->{'opsi_' . strtolower($opt)};
                  $isJawab = strtoupper((string)$jawab) === $opt;
                  $isKunci = strtoupper((string)$kunci) === $opt;
                @endphp
                <div class="px-2 py-1 rounded {{ $isKunci ? 'bg-emerald-100 text-emerald-800 font-semibold' : ($isJawab ? 'bg-red-100 text-red-700' : 'text-slate-600') }}">
                  {{ $opt }}. {{ $teks }}
                  @if($isKunci) <span class="ml-1">(kunci)</span> @endif
                  @if($isJawab && !$isKunci) <span class="ml-1">(jawaban Anda)</span> @endif
                </div>
              @endforeach
            </div>
          @else
            <div class="mt-2 text-xs space-y-1">
              <p>Jawaban Anda: <strong class="{{ $benar ? 'text-emerald-700' : 'text-red-700' }}">{{ $jawab !== null && $jawab !== '' ? $jawab : '(kosong)' }}</strong></p>
              <p>Kunci jawaban: <strong class="text-emerald-700">{{ $kunci }}</strong></p>
            </div>
          @endif
          <p class="mt-2 text-[11px] text-slate-500">Bobot: {{ $soal->bobot }}</p>
        </div>
      @endforeach

      <a href="{{ route('siswa.dashboard', ['tab' => 'kuis']) }}" class="inline-block text-xs bg-slate-100 hover:bg-slate-200 px-4 py-2 rounded-lg font-semibold">Kembali ke Daftar Kuis</a>
    </div>

  @else
    <form id="form-kuis" method="POST" action="{{ route('siswa.kuis.submit', $kuis) }}" class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-5">
      @csrf
      <div class="p-3 rounded-lg bg-blue-50 border border-blue-200 text-xs text-blue-800">
        Jawaban akan dinilai otomatis saat Anda menekan <strong>Kumpulkan</strong>. Kuis juga akan otomatis dikumpulkan saat waktu habis.
      </div>

      @foreach($kuis->soalKuis as $i => $soal)
        <div class="p-4 rounded-xl border border-slate-200 space-y-3">
          <p class="font-semibold text-slate-900 text-sm">{{ $i + 1 }}. {{ $soal->bankSoal->pertanyaan }}</p>
          <p class="text-[11px] text-slate-400">Bobot: {{ $soal->bobot }} • {{ $soal->bankSoal->jenis === 'pilihan_ganda' ? 'Pilihan Ganda' : 'Isian Singkat' }}</p>

          @if($soal->bankSoal->jenis === 'pilihan_ganda')
            <div class="space-y-2">
              @foreach(['A','B','C','D'] as $opt)
                @php $teks = $soal->bankSoal->{'opsi_' . strtolower($opt)}; @endphp
                <label class="flex items-start gap-2 text-sm text-slate-700 cursor-pointer">
                  <input type="radio" name="jawaban[{{ $soal->id }}]" value="{{ $opt }}" class="mt-1" />
                  <span><span class="font-semibold">{{ $opt }}.</span> {{ $teks }}</span>
                </label>
              @endforeach
            </div>
          @else
            <input type="text" name="jawaban[{{ $soal->id }}]" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" placeholder="Tulis jawaban Anda..." />
          @endif
        </div>
      @endforeach

      <div class="flex items-center justify-between gap-3 pt-2">
        <a href="{{ route('siswa.dashboard', ['tab' => 'kuis']) }}" class="text-xs text-slate-500 hover:underline">Kembali</a>
        <button type="submit" class="bg-[#0d3b66] hover:bg-[#144d82] text-white text-sm px-5 py-2.5 rounded-lg font-semibold">Kumpulkan Kuis</button>
      </div>
    </form>

    <script>
      (function () {
        let remaining = {{ (int) $sisaDetik }};
        const timerEl = document.getElementById('timer');
        const form = document.getElementById('form-kuis');
        let submitted = false;

        function render() {
          const m = Math.floor(Math.max(0, remaining) / 60);
          const s = Math.max(0, remaining) % 60;
          timerEl.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
          if (remaining <= 60) {
            timerEl.classList.add('text-red-700');
          }
        }

        function tick() {
          render();
          if (remaining <= 0 && !submitted) {
            submitted = true;
            alert('Waktu habis. Kuis akan dikumpulkan otomatis.');
            form.submit();
            return;
          }
          remaining -= 1;
        }

        tick();
        setInterval(tick, 1000);

        form.addEventListener('submit', function () { submitted = true; });
      })();
    </script>
  @endif
@endsection
