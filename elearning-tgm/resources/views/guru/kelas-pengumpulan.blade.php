{{-- Halaman: Hasil pengumpulan tugas siswa --}}
@if($selectedTugas)
  @php
    $kumpulanPerSiswa = $selectedTugas->pengumpulan->keyBy('siswa_id');
    $totalSiswa = $siswaKelas->count();
    $terkumpul = $selectedTugas->pengumpulan->count();
    $belumDinilai = $selectedTugas->pengumpulan->whereNull('nilai')->count();
  @endphp

  <div class="pb-3">
    <a href="{{ route('guru.dashboard', ['tab' => 'kelas', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran->id, 'sub' => 'pengumpulan']) }}"
       class="text-xs font-semibold text-stone-600 hover:text-brand-700 hover:underline">&larr; Semua tugas</a>
    <h2 class="mt-1 text-base font-bold text-stone-900">{{ $selectedTugas->judul }}</h2>
    <p class="mt-0.5 text-xs text-stone-500">
      Batas {{ \Carbon\Carbon::parse($selectedTugas->batas_waktu)->format('d M Y H:i') }}
      &middot; Terkumpul {{ $terkumpul }}/{{ $totalSiswa }}
      &middot; Belum {{ max(0, $totalSiswa - $terkumpul) }}
      &middot; Belum dinilai {{ $belumDinilai }}
    </p>
    @if($selectedTugas->deskripsi)
      <p class="mt-2 text-sm text-stone-600">{{ $selectedTugas->deskripsi }}</p>
    @endif
  </div>

  <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white">
    <table class="w-full text-sm">
      <thead class="bg-stone-50 text-left text-xs font-semibold text-stone-600">
        <tr>
          <th class="px-3 py-2.5">Siswa</th>
          <th class="px-3 py-2.5">Status</th>
          <th class="px-3 py-2.5">Dikumpulkan</th>
          <th class="px-3 py-2.5">Berkas</th>
          <th class="px-3 py-2.5 min-w-[16rem]">Nilai &amp; komentar</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-stone-100">
        @forelse($siswaKelas as $s)
          @php
            $pt = $kumpulanPerSiswa->get($s->id);
            $waktu = $pt ? \Carbon\Carbon::parse($pt->dikumpulkan_pada ?? $pt->updated_at ?? $pt->created_at) : null;
            if (!$pt) {
              $statusTeks = 'Belum mengumpulkan';
              $statusKelas = 'text-stone-500';
            } elseif ($pt->nilai !== null) {
              $statusTeks = 'Sudah dinilai';
              $statusKelas = 'text-brand-700 font-semibold';
            } elseif ($pt->status === 'terlambat') {
              $statusTeks = 'Terlambat';
              $statusKelas = 'text-brand-700 font-semibold';
            } else {
              $statusTeks = 'Tepat waktu';
              $statusKelas = 'text-success-700 font-semibold';
            }
          @endphp
          <tr class="align-top">
            <td class="px-3 py-2.5">
              <p class="font-medium text-stone-900">{{ $s->nama }}</p>
              <p class="text-xs text-stone-500">{{ $s->nis ?? '-' }}</p>
            </td>
            <td class="px-3 py-2.5 text-xs {{ $statusKelas }}">{{ $statusTeks }}</td>
            <td class="px-3 py-2.5 text-xs text-stone-600">
              {{ $waktu ? $waktu->format('d M Y H:i') : '-' }}
            </td>
            <td class="px-3 py-2.5 text-xs">
              @if($pt && $pt->file_path)
                <a href="{{ asset('storage/' . $pt->file_path) }}" target="_blank" class="font-semibold text-brand-700 hover:underline">Buka berkas</a>
              @else
                <span class="text-stone-400">-</span>
              @endif
            </td>
            <td class="px-3 py-2.5">
              @if($pt)
                <form method="POST" action="{{ route('guru.pengumpulan.nilai', $pt) }}" class="flex flex-wrap items-start gap-2">
                  @csrf
                  <input type="number" name="nilai" value="{{ $pt->nilai }}" min="0" max="100" step="0.01" required
                         aria-label="Nilai {{ $s->nama }}" class="w-20 text-sm" placeholder="0-100" />
                  <input type="text" name="komentar" value="{{ $pt->komentar }}" maxlength="500"
                         aria-label="Komentar {{ $s->nama }}" class="flex-1 min-w-[10rem] text-sm" placeholder="Komentar (opsional)" />
                  <button type="submit" class="btn-primary !min-h-[34px] !px-3 !text-xs">Simpan</button>
                </form>
              @else
                <span class="text-xs text-stone-400">Menunggu pengumpulan</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="px-3 py-6 text-center text-sm text-stone-500">Belum ada siswa di kelas ini.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@else
  <div class="pb-3">
    <h2 class="text-base font-bold text-stone-900">Hasil pengumpulan</h2>
    <p class="mt-0.5 text-xs text-stone-500">Pilih tugas untuk melihat siapa yang sudah mengumpulkan, memeriksa berkas, dan memberi nilai.</p>
  </div>

  <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white">
    <table class="w-full text-sm">
      <thead class="bg-stone-50 text-left text-xs font-semibold text-stone-600">
        <tr>
          <th class="px-3 py-2.5">Tugas</th>
          <th class="px-3 py-2.5">Batas waktu</th>
          <th class="px-3 py-2.5">Terkumpul</th>
          <th class="px-3 py-2.5">Belum</th>
          <th class="px-3 py-2.5">Belum dinilai</th>
          <th class="px-3 py-2.5"></th>
        </tr>
      </thead>
      <tbody class="divide-y divide-stone-100">
        @forelse($tugasList as $t)
          @php
            $terkumpul = $t->pengumpulan->count();
            $belum = max(0, $siswaKelas->count() - $terkumpul);
            $belumDinilai = $t->pengumpulan->whereNull('nilai')->count();
          @endphp
          <tr>
            <td class="px-3 py-2.5">
              <p class="font-medium text-stone-900">{{ $t->judul }}</p>
              @if($t->pertemuan)
                <p class="text-xs text-stone-500">Pertemuan {{ $t->pertemuan }}</p>
              @endif
            </td>
            <td class="px-3 py-2.5 text-xs text-stone-600">{{ \Carbon\Carbon::parse($t->batas_waktu)->format('d M Y H:i') }}</td>
            <td class="px-3 py-2.5 text-xs text-stone-700">{{ $terkumpul }}/{{ $siswaKelas->count() }}</td>
            <td class="px-3 py-2.5 text-xs {{ $belum > 0 ? 'text-brand-700 font-semibold' : 'text-stone-600' }}">{{ $belum }}</td>
            <td class="px-3 py-2.5 text-xs {{ $belumDinilai > 0 ? 'text-brand-700 font-semibold' : 'text-stone-600' }}">{{ $belumDinilai }}</td>
            <td class="px-3 py-2.5 text-right">
              <a href="{{ route('guru.dashboard', ['tab' => 'kelas', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran->id, 'sub' => 'pengumpulan', 'tugas_id' => $t->id]) }}"
                 class="text-xs font-semibold text-brand-700 hover:underline">Periksa</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="px-3 py-6 text-center text-sm text-stone-500">Belum ada tugas pada kelas &amp; mata pelajaran ini.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endif
