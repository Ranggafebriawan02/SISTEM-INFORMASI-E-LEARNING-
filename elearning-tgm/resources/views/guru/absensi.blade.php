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
          <button type="submit" class="btn-primary">Tampilkan</button>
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
                  <th>Status</th>
                  <th>Keterangan</th>
                </tr>
              </thead>
              <tbody>
                @forelse($siswaKelas as $i => $s)
                  @php($abs = $absensiMap->get($s->id))
                  <tr class="border-t border-slate-200">
                    <td class="tabular-nums">{{ $i + 1 }}</td>
                    <td class="tabular-nums">{{ $s->nis }}</td>
                    <td class="font-semibold">{{ $s->nama }}</td>
                    <td>{{ $s->jenis_kelamin }}</td>
                    <td>
                      <select name="status[{{ $s->id }}]" class="min-h-[36px] border border-slate-300 rounded-lg px-2 text-sm bg-white">
                        <option value="H" {{ ($abs->status ?? 'H') === 'H' ? 'selected' : '' }}>H - Hadir</option>
                        <option value="S" {{ ($abs->status ?? '') === 'S' ? 'selected' : '' }}>S - Sakit</option>
                        <option value="I" {{ ($abs->status ?? '') === 'I' ? 'selected' : '' }}>I - Izin</option>
                        <option value="A" {{ ($abs->status ?? '') === 'A' ? 'selected' : '' }}>A - Alpa</option>
                      </select>
                    </td>
                    <td>
                      <input type="text" name="keterangan[{{ $s->id }}]" value="{{ $abs->keterangan ?? '' }}" placeholder="Opsional" class="min-h-[36px] w-full border border-slate-300 rounded-lg px-3 text-sm bg-white" />
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada siswa di kelas ini.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="p-4 border-t border-slate-200 flex flex-wrap items-center justify-between gap-x-4 gap-y-2">
            <p class="text-xs text-slate-500">Total siswa: {{ $siswaKelas->count() }}@if($absensiMap->isNotEmpty()) • <span class="font-semibold text-emerald-700">Sudah tersimpan — ubah status lalu Simpan untuk memperbarui.</span>@endif</p>
            <button type="submit" class="btn-primary">Simpan Absensi</button>
          </div>
        </form>
      @else
        <div class="px-4 py-10 text-sm text-slate-500 text-center">Belum ada pengajaran yang ditetapkan ke kelas. Minta admin menetapkan kelas terlebih dahulu.</div>
      @endif
    </div>
