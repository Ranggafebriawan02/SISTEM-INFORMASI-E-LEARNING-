{{-- Halaman: Rekap Nilai --}}
@php
  $kkm = $pengajaran->kkm;
  $nilaiClass = fn($v) => $v === null || $v === '' ? 'text-slate-300' : ($v < $kkm ? 'text-red-600 font-semibold' : 'text-slate-700');
  $inputClass = 'min-h-[36px] w-16 sm:w-20 text-center text-sm border border-slate-300 rounded-lg px-2 py-1.5 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500';
@endphp

<div class="card overflow-hidden">
  {{-- Header --}}
  <div class="p-4 border-b border-slate-200 flex flex-col lg:flex-row lg:items-start justify-between gap-3">
    <div class="space-y-1.5">
      <h3 class="text-base font-bold text-slate-900">
        Rekap Nilai
        <span class="font-normal text-slate-500">— {{ $pengajaran->mapel->nama_mapel }} ({{ $pengajaran->kelas->nama_kelas }})</span>
      </h3>
      <div class="flex flex-wrap items-center gap-2">
        <span class="inline-flex items-center rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200 px-2.5 py-0.5 text-xs font-semibold">KKM {{ $kkm }}</span>
        <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-600 border border-slate-200 px-2.5 py-0.5 text-xs font-semibold">{{ $siswaRekapPage?->total() ?? $rekapRows->count() }} siswa</span>
      </div>
      <p class="text-xs text-slate-500 max-w-3xl leading-relaxed">
        Nilai Akhir dihitung dari 4 komponen berbobot sama (masing-masing 25%): Nilai Tugas (gabungan tugas online &amp; luring), Ulangan Harian (kuis), UTS, dan UAS.
        Nilai Akhir hanya tampil bila keempat komponen terisi; remedial tertinggi menggantikan bila lebih tinggi.
      </p>
    </div>
    <a href="{{ route('guru.rekap.export', ['pengajaran_id' => $pengajaran?->id]) }}"
       class="btn-primary gap-2 whitespace-nowrap">
      <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0 0l-4-4m4 4l4-4"/></svg>
      Ekspor Excel (.xlsx)
    </a>
  </div>

  {{-- Form per siswa diletakkan di luar tabel (HTML valid), input memakai atribut form="" --}}
  @foreach($rekapRows as $row)
    <form id="nilai-{{ $row->siswa->id }}" method="POST" action="{{ route('guru.nilai.store') }}" class="hidden">
      @csrf
      <input type="hidden" name="pengajaran_id" value="{{ $pengajaran?->id }}" />
      <input type="hidden" name="siswa_id" value="{{ $row->siswa->id }}" />
    </form>
  @endforeach

  <div class="overflow-x-auto">
    <table class="text-sm">
      <thead class="border-b border-slate-200">
        <tr>
          <th class="px-3 py-3 font-semibold sticky left-0 bg-slate-50 z-10">NIS</th>
          <th class="px-3 py-3 font-semibold sticky left-[5.5rem] bg-slate-50 z-10 min-w-[10rem]">Nama</th>
          <th class="px-3 py-3 font-semibold text-center">Nilai<br>Tugas</th>
          <th class="px-3 py-3 font-semibold text-center">Ulangan<br>Harian</th>
          <th class="px-3 py-3 font-semibold text-center">Input Tugas<br>Luring</th>
          <th class="px-3 py-3 font-semibold text-center">UTS</th>
          <th class="px-3 py-3 font-semibold text-center">UAS</th>
          <th class="px-3 py-3 font-semibold text-center">Remedial<br>Terbaik</th>
          <th class="px-3 py-3 font-semibold text-center">Akhir</th>
          <th class="px-3 py-3 font-semibold text-center">Status</th>
          <th class="px-3 py-3 font-semibold text-center">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        @forelse($rekapRows as $row)
          @php
            $punyaNilai = $row->nilai && ($row->nilai->nilai_akhir || $row->nilai_tugas !== null || $row->rata_kuis !== null || $row->remedial_terbaik !== null);
            $tampilAkhir = $row->lengkap ?? false;
            $formId = 'nilai-' . $row->siswa->id;
          @endphp
          <tr class="group hover:bg-slate-50/70 transition-colors">
            <td class="px-3 py-2.5 text-slate-500 whitespace-nowrap sticky left-0 bg-white group-hover:bg-slate-50 z-10">{{ $row->siswa->nis }}</td>
            <td class="px-3 py-2.5 font-medium text-slate-800 sticky left-[5.5rem] bg-white group-hover:bg-slate-50 z-10">{{ $row->siswa->nama }}</td>

            <td class="px-3 py-2.5 text-center tabular-nums {{ $nilaiClass($row->nilai_tugas) }}">{{ $row->nilai_tugas ?? '-' }}</td>
            <td class="px-3 py-2.5 text-center tabular-nums {{ $nilaiClass($row->rata_kuis) }}">{{ $row->rata_kuis ?? '-' }}</td>

            <td class="px-3 py-2.5 text-center">
              <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100" name="nilai_tugas_luring"
                     value="{{ $row->nilai->nilai_tugas_luring ?? '' }}" placeholder="-" class="{{ $inputClass }}" />
            </td>
            <td class="px-3 py-2.5 text-center">
              <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100" name="nilai_uts"
                     value="{{ $row->nilai->nilai_uts ?? '' }}" placeholder="-" class="{{ $inputClass }}" />
            </td>
            <td class="px-3 py-2.5 text-center">
              <input form="{{ $formId }}" type="number" step="0.01" min="0" max="100" name="nilai_uas"
                     value="{{ $row->nilai->nilai_uas ?? '' }}" placeholder="-" class="{{ $inputClass }}" />
            </td>

            <td class="px-3 py-2.5 text-center tabular-nums {{ $nilaiClass($row->remedial_terbaik) }}">{{ $row->remedial_terbaik ?? '-' }}</td>

            <td class="px-3 py-2.5 text-center tabular-nums">
              @if($tampilAkhir)
                <span class="font-bold {{ $row->tuntas ? 'text-slate-800' : 'text-red-600' }}">{{ $row->nilai->nilai_akhir }}</span>
              @else
                <span class="text-slate-300">-</span>
              @endif
            </td>

            <td class="px-3 py-2.5 text-center whitespace-nowrap">
              @if($punyaNilai && ($row->lengkap ?? false))
                <span class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-semibold border
                  {{ $row->tuntas ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                  <span class="w-1.5 h-1.5 rounded-full {{ $row->tuntas ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                  {{ $row->tuntas ? 'Tuntas' : 'Remedial' }}
                </span>
              @elseif($punyaNilai)
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">Belum lengkap</span>
              @else
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs bg-slate-100 text-slate-400">Belum ada nilai</span>
              @endif
            </td>

            <td class="px-3 py-2.5 text-center">
              <button form="{{ $formId }}" type="submit" class="btn-primary btn-sm">
                Simpan
              </button>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="11" class="px-4 py-10 text-center text-slate-500">Belum ada siswa di kelas ini.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  @if($siswaRekapPage && $siswaRekapPage->hasPages())
    <div class="px-4 py-3 border-t border-slate-200 bg-white">
      {{ $siswaRekapPage->links() }}
    </div>
  @endif

  {{-- Legenda --}}
  <div class="px-4 py-3 border-t border-slate-200 bg-slate-50 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
    <span><span class="text-red-600 font-semibold">Merah</span> = di bawah KKM ({{ $kkm }})</span>
    <span>Isi kolom Input Tugas Luring, UTS, dan UAS lalu klik <strong>Simpan</strong> pada baris siswa. Nilai Akhir tampil setelah Nilai Tugas, Ulangan Harian, UTS, dan UAS terisi semua.</span>
  </div>
</div>