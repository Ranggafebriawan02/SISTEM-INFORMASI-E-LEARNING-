{{-- Halaman: Wali Kelas --}}
    <div class="card overflow-hidden">
      <div class="p-4 border-b flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
          <h3 class="font-bold text-slate-800">Rekap Wali Kelas — {{ $waliKelas->nama_kelas ?? '-' }}</h3>
          <p class="text-xs text-slate-500">Rekap nilai akhir siswa per mata pelajaran.</p>
        </div>
        @if($waliKelas)
          <a href="{{ route('guru.rekapWali.export') }}" class="inline-flex items-center gap-2 text-xs bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-semibold">Ekspor Excel (.xlsx)</a>
        @endif
      </div>
      @if(!$waliKelas)
        <div class="p-6 text-sm text-slate-500">Anda belum ditunjuk sebagai wali kelas oleh Admin, sehingga halaman ini tidak tersedia.</div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-slate-50 border-b">
              <tr>
                <th>NIS</th>
                <th>Nama</th>
                @foreach($rekapWali->first()->items ?? [] as $it)
                  <th>{{ $it->mapel }}</th>
                @endforeach
                <th>Rata-rata</th>
                <th>Rapor</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              @forelse($rekapWali as $rw)
                <tr>
                  <td>{{ $rw->siswa->nis }}</td>
                  <td class="font-medium">{{ $rw->siswa->nama }}</td>
                  @foreach($rw->items as $it)
                    <td class="{{ $it->tuntas === false ? 'text-red-600 font-semibold' : '' }}">{{ $it->nilai_akhir ?? '-' }}</td>
                  @endforeach
                  <td class="font-semibold">{{ $rw->rata ?? '-' }}</td>
                  <td>
                    <a href="{{ route('guru.rapor.show', $rw->siswa) }}" class="text-xs font-semibold text-indigo-600 hover:underline whitespace-nowrap">Lihat Rapor</a>
                  </td>
                </tr>
              @empty
                <tr><td colspan="11" class="p-4 text-center text-slate-500">Belum ada data.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        @if($waliSiswaPage && $waliSiswaPage->hasPages())
          <div class="px-4 py-3 border-t border-slate-200 bg-white">
            {{ $waliSiswaPage->links() }}
          </div>
        @endif
      @endif
    </div>
