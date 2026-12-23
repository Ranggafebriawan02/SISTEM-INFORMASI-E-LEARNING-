{{-- Halaman: Isi Kursus guru — pertemuan (topik) + materi/tugas/kuis --}}
@php
  $nomorBerikut = (int) ($kursusPertemuan->max('nomor') ?? 0) + 1;
  $jumlahMateri = $kursusPertemuan->sum(fn ($p) => $p->materi->count());
  $jumlahTugas = $kursusPertemuan->sum(fn ($p) => $p->tugas->count()) + $tugasTanpaPertemuan->count();
  $jumlahKuis = $kursusPertemuan->sum(fn ($p) => $p->kuis->count()) + $kuisTanpaPertemuan->count();
@endphp

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3">
  <div>
    <h2 class="text-base font-bold text-stone-900">Isi Kursus</h2>
    <p class="mt-0.5 text-xs text-stone-500">
      {{ $kursusPertemuan->count() }} pertemuan &middot; {{ $jumlahMateri }} materi &middot; {{ $jumlahTugas }} tugas &middot; {{ $jumlahKuis }} kuis
    </p>
  </div>
  <div class="flex flex-wrap items-center gap-3">
    <a href="{{ route('guru.dashboard', ['tab' => 'bank_soal', 'kelas_id' => $selectedKelasId, 'mapel_id' => $pengajaran->mapel_id, 'pengajaran_id' => $pengajaran->id]) }}"
       class="text-xs font-semibold text-stone-600 hover:text-brand-700 hover:underline">Bank soal</a>
    <details class="relative">
      <summary class="btn-primary !min-h-[38px] !px-4 !text-xs cursor-pointer list-none">+ Tambah pertemuan</summary>
      <form method="POST" action="{{ route('guru.pertemuan.store') }}"
            class="mt-2 grid grid-cols-1 sm:grid-cols-[7rem_1fr_auto] items-end gap-2 rounded-lg border border-stone-200 bg-white p-3">
        @csrf
        <input type="hidden" name="pengajaran_id" value="{{ $pengajaran->id }}" />
        <div>
          <label class="block text-xs font-medium text-stone-600">Pertemuan ke-</label>
          <input type="number" name="nomor" value="{{ $nomorBerikut }}" min="1" max="100" required class="mt-1 w-full text-sm" />
        </div>
        <div>
          <label class="block text-xs font-medium text-stone-600">Topik (opsional)</label>
          <input type="text" name="judul" maxlength="150" placeholder="Mis. Pengenalan Algoritma" class="mt-1 w-full text-sm" />
        </div>
        <button type="submit" class="btn-primary !min-h-[38px] !px-4 !text-xs">Simpan</button>
      </form>
    </details>
  </div>
</div>

<div class="space-y-2.5">
  {{-- Umum: info kelas + item yang belum ditautkan ke pertemuan --}}
  <details class="acc group rounded-xl border border-stone-200 bg-white" open>
    <summary class="flex items-center justify-between gap-3 px-4 sm:px-5 min-h-[52px] cursor-pointer list-none font-semibold text-stone-900 [&::-webkit-details-marker]:hidden">
      <span>Umum</span>
      <svg class="w-5 h-5 text-stone-400 transition group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
      </svg>
    </summary>
    <div class="border-t border-stone-200 px-4 sm:px-5 py-4 space-y-4">
      <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-2 text-sm">
        <div><dt class="text-xs text-stone-500">Mata pelajaran</dt><dd class="font-medium text-stone-900">{{ $pengajaran->mapel->nama_mapel }}</dd></div>
        <div><dt class="text-xs text-stone-500">Guru pengampu</dt><dd class="font-medium text-stone-900">{{ $pengajaran->guru->nama }}</dd></div>
        <div><dt class="text-xs text-stone-500">Kelas &amp; tahun ajaran</dt><dd class="font-medium text-stone-900">{{ $pengajaran->kelas->nama_kelas }} &middot; {{ $pengajaran->tahunAjaran->tahun ?? '-' }} ({{ $pengajaran->tahunAjaran->semester ?? '-' }})</dd></div>
        <div><dt class="text-xs text-stone-500">KKM &amp; jumlah siswa</dt><dd class="font-medium text-stone-900">{{ $pengajaran->kkm }} &middot; {{ $siswaKelas->count() }} siswa</dd></div>
      </dl>

      @if($tugasTanpaPertemuan->count())
        <div class="border-t border-stone-100 pt-3">
          @include('guru.kelas-tugas', ['daftarTugas' => $tugasTanpaPertemuan, 'nomor' => null, 'bolehTambah' => false])
        </div>
      @endif
      @if($kuisTanpaPertemuan->count())
        <div class="border-t border-stone-100 pt-3">
          @include('guru.kelas-kuis', ['daftarKuis' => $kuisTanpaPertemuan, 'nomor' => null, 'bolehTambah' => false])
        </div>
      @endif
      @if(!$tugasTanpaPertemuan->count() && !$kuisTanpaPertemuan->count())
        <p class="text-xs text-stone-500">Semua tugas dan kuis sudah ditautkan ke pertemuan.</p>
      @endif
    </div>
  </details>

  @forelse($kursusPertemuan as $p)
    <details class="acc group rounded-xl border border-stone-200 bg-white">
      <summary class="flex items-center justify-between gap-3 px-4 sm:px-5 min-h-[52px] cursor-pointer list-none font-semibold text-stone-900 [&::-webkit-details-marker]:hidden">
        <span class="min-w-0">
          Pertemuan {{ $p->nomor }}
          @if($p->judul)
            <span class="font-normal text-stone-500">&middot; {{ $p->judul }}</span>
          @endif
        </span>
        <span class="flex items-center gap-3 shrink-0">
          <span class="text-xs font-normal text-stone-500">
            {{ $p->materi->count() }} materi &middot; {{ $p->tugas->count() }} tugas &middot; {{ $p->kuis->count() }} kuis
          </span>
          <svg class="w-5 h-5 text-stone-400 transition group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </span>
      </summary>

      <div class="border-t border-stone-200 px-4 sm:px-5 py-4 space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <p class="text-xs text-stone-500">
            {{ $p->judul ?: 'Belum ada topik. Isi topik agar siswa tahu materi pertemuan ini.' }}
          </p>
          <div class="flex items-center gap-3">
            @if($p->record)
              <details>
                <summary class="cursor-pointer list-none text-xs font-semibold text-stone-600 hover:text-brand-700">Edit topik</summary>
                <form method="POST" action="{{ route('guru.pertemuan.update', $p->record) }}" class="mt-2 flex flex-wrap items-end gap-2">
                  @csrf @method('PUT')
                  <input type="text" name="judul" value="{{ $p->record->judul }}" maxlength="150" placeholder="Topik pertemuan"
                         class="text-sm min-w-[14rem]" />
                  <button type="submit" class="btn-primary !min-h-[34px] !px-3 !text-xs">Simpan</button>
                </form>
              </details>
              <form method="POST" action="{{ route('guru.pertemuan.destroy', $p->record) }}"
                    onsubmit="return confirm('Hapus pertemuan {{ $p->nomor }}? Isi materi/tugas/kuis harus sudah dipindahkan.')">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs font-semibold text-brand-700 hover:underline">Hapus</button>
              </form>
            @else
              <form method="POST" action="{{ route('guru.pertemuan.store') }}" class="flex flex-wrap items-end gap-2">
                @csrf
                <input type="hidden" name="pengajaran_id" value="{{ $pengajaran->id }}" />
                <input type="hidden" name="nomor" value="{{ $p->nomor }}" />
                <input type="text" name="judul" maxlength="150" placeholder="Topik pertemuan" class="text-sm min-w-[14rem]" />
                <button type="submit" class="btn-primary !min-h-[34px] !px-3 !text-xs">Simpan topik</button>
              </form>
            @endif
          </div>
        </div>

        <div class="border-t border-stone-100 pt-3">
          @include('guru.kelas-materi', ['daftarMateri' => $p->materi, 'nomor' => $p->nomor])
        </div>
        <div class="border-t border-stone-100 pt-3">
          @include('guru.kelas-tugas', ['daftarTugas' => $p->tugas, 'nomor' => $p->nomor])
        </div>
        <div class="border-t border-stone-100 pt-3">
          @include('guru.kelas-kuis', ['daftarKuis' => $p->kuis, 'nomor' => $p->nomor])
        </div>
      </div>
    </details>
  @empty
    <div class="rounded-xl border border-dashed border-stone-300 px-5 py-8 text-center">
      <p class="text-sm font-medium text-stone-700">Belum ada pertemuan.</p>
      <p class="mt-1 text-xs text-stone-500">Tambahkan pertemuan pertama, lalu isi materi, tugas, dan kuis di dalamnya.</p>
    </div>
  @endforelse
</div>
