{{-- Halaman: Data Siswa / Absensi --}}
    <div class="card overflow-hidden">
      <div class="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <h3 class="text-base font-bold text-slate-900">Data Siswa &amp; Absensi</h3>
          <p class="text-xs text-slate-500">Lihat siswa kelas {{ $pengajaran->kelas->nama_kelas ?? '-' }} dan catat kehadiran pertemuan ke-{{ $pertemuanAbsensi ?? '-' }} tanggal {{ \Carbon\Carbon::parse($tanggalAbsensi)->format('d M Y') }}.</p>
        </div>
        <form method="GET" class="flex flex-wrap items-center gap-2">
          <input type="hidden" name="tab" value="absensi" />
          <input type="hidden" name="kelas_id" value="{{ $selectedKelasId }}" />
          <input type="hidden" name="pengajaran_id" value="{{ $pengajaran?->id }}" />
          <label class="text-xs font-semibold text-slate-600">Tanggal</label>
          <input type="date" name="tanggal" value="{{ $tanggalAbsensi }}" class="text-sm" />
          <label class="text-xs font-semibold text-slate-600">Pertemuan ke</label>
          <input type="number" name="pertemuan" min="1" max="100" value="{{ $pertemuanAbsensi }}" class="w-20 text-sm" />
          <button type="submit" class="btn-primary">
            <i data-lucide="search" class="w-4 h-4 mr-1.5" aria-hidden="true"></i>
            Tampilkan
          </button>
        </form>
      </div>
      @if($pengajaran && $pengajaran->kelas_id)
        <form method="POST" action="{{ route('guru.absensi.store') }}">
          @csrf
          <input type="hidden" name="pengajaran_id" value="{{ $pengajaran->id }}" />
          <input type="hidden" name="tanggal" value="{{ $tanggalAbsensi }}" />
          <input type="hidden" name="pertemuan" value="{{ $pertemuanAbsensi }}" />
          <div class="overflow-x-auto">
            <table class="text-sm">
              <thead>
                <tr>
                  <th>No</th>
                  <th>NIS</th>
                  <th>Nama Siswa</th>
                  <th>L/P</th>
                  <th>Status Kehadiran</th>
                  <th>Keterangan</th>
                </tr>
              </thead>
              <tbody>
                @forelse($siswaKelas as $i => $s)
                  @php
                    $abs = $absensiMap->get($s->id);
                    $statusSaatIni = $abs->status ?? 'H';
                    $opsiStatus = [
                      'H' => ['label' => 'Hadir', 'aktif' => 'peer-checked:bg-emerald-600 peer-checked:border-emerald-600'],
                      'S' => ['label' => 'Sakit', 'aktif' => 'peer-checked:bg-amber-500 peer-checked:border-amber-500'],
                      'I' => ['label' => 'Izin', 'aktif' => 'peer-checked:bg-sky-600 peer-checked:border-sky-600'],
                      'A' => ['label' => 'Alpa', 'aktif' => 'peer-checked:bg-rose-600 peer-checked:border-rose-600'],
                    ];
                  @endphp
                  <tr class="border-t border-slate-200">
                    <td class="tabular-nums">{{ $i + 1 }}</td>
                    <td class="tabular-nums">{{ $s->nis }}</td>
                    <td class="font-semibold">{{ $s->nama }}</td>
                    <td>{{ $s->jenis_kelamin }}</td>
                    <td>
                      <div class="flex flex-wrap items-center gap-1.5" role="radiogroup" aria-label="Status kehadiran {{ $s->nama }}">
                        @foreach($opsiStatus as $nilai => $opsi)
                          <label class="cursor-pointer">
                            <input type="radio" name="status[{{ $s->id }}]" value="{{ $nilai }}"
                                   class="sr-only peer" {{ $statusSaatIni === $nilai ? 'checked' : '' }} />
                            <span class="inline-flex items-center justify-center min-w-[52px] px-2 py-1 rounded-md border border-slate-300 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-50 peer-checked:text-white {{ $opsi['aktif'] }}">{{ $opsi['label'] }}</span>
                          </label>
                        @endforeach
                      </div>
                    </td>
                    <td>
                      <input type="text" name="keterangan[{{ $s->id }}]" value="{{ $abs->keterangan ?? '' }}" placeholder="Opsional" maxlength="150"
                             class="h-8 w-32 sm:w-40 border border-slate-300 rounded-md px-2 text-xs bg-white" />
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada siswa di kelas ini.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="p-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
            <p class="text-xs text-slate-500">
              Total siswa: {{ $siswaKelas->count() }} • Pilih satu status kehadiran per siswa
              @if($absensiMap->isNotEmpty())
                — <span class="font-semibold text-emerald-700">sudah tersimpan, ubah status lalu Simpan untuk memperbarui.</span>
              @endif
            </p>
            <button type="submit" class="btn-primary">
              <i data-lucide="save" class="w-4 h-4 mr-1.5" aria-hidden="true"></i>
              Simpan Absensi
            </button>
          </div>
        </form>
      @else
        <div class="px-4 py-10 text-sm text-slate-500 text-center">Belum ada pengajaran yang ditetapkan ke kelas. Minta admin menetapkan kelas terlebih dahulu.</div>
      @endif
    </div>

    @if($pengajaran && $pengajaran->kelas_id)
      <div class="card overflow-hidden">
        <div class="p-4 border-b border-slate-200">
          <h3 class="text-base font-bold text-slate-900">Rekap Kehadiran</h3>
          <p class="text-xs text-slate-500">Jumlah kehadiran seluruh pertemuan yang sudah dicatat pada {{ $pengajaran->mapel->nama_mapel }} kelas {{ $pengajaran->kelas->nama_kelas }}.</p>
        </div>
        <div class="overflow-x-auto">
          <table class="text-sm">
            <thead>
              <tr>
                <th>No</th>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th class="text-center">Hadir</th>
                <th class="text-center">Sakit</th>
                <th class="text-center">Izin</th>
                <th class="text-center">Alpa</th>
                <th class="text-center">Total Pertemuan</th>
              </tr>
            </thead>
            <tbody>
              @forelse($siswaKelas as $i => $s)
                @php
                  $r = $rekapAbsensi->get($s->id);
                  $hadir = (int) ($r['H'] ?? 0);
                  $sakit = (int) ($r['S'] ?? 0);
                  $izin = (int) ($r['I'] ?? 0);
                  $alpa = (int) ($r['A'] ?? 0);
                  $total = $hadir + $sakit + $izin + $alpa;
                @endphp
                <tr class="border-t border-slate-200">
                  <td class="tabular-nums">{{ $i + 1 }}</td>
                  <td class="tabular-nums">{{ $s->nis }}</td>
                  <td class="font-semibold">{{ $s->nama }}</td>
                  <td class="text-center tabular-nums text-emerald-700 font-semibold">{{ $hadir }}</td>
                  <td class="text-center tabular-nums text-amber-700 font-semibold">{{ $sakit }}</td>
                  <td class="text-center tabular-nums text-sky-700 font-semibold">{{ $izin }}</td>
                  <td class="text-center tabular-nums text-rose-700 font-semibold">{{ $alpa }}</td>
                  <td class="text-center tabular-nums font-semibold">{{ $total }}</td>
                </tr>
              @empty
                <tr><td colspan="8" class="px-4 py-8 text-center text-slate-500">Belum ada siswa di kelas ini.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
        <div class="p-3 border-t border-slate-100 text-[11px] text-slate-500">
          Rekap dihitung otomatis dari absensi yang tersimpan. Total pertemuan adalah jumlah pertemuan yang sudah memiliki catatan untuk siswa tersebut.
        </div>
      </div>
    @endif
