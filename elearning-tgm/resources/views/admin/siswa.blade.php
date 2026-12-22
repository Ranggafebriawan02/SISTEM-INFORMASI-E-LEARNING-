{{-- Halaman: Data Siswa --}}
    <div class="space-y-4">
      {{-- Tambah siswa --}}
      <form method="POST" action="{{ route('admin.siswa.store') }}" class="{{ $card }} p-4 space-y-3">
        @csrf
        <h4 class="font-bold text-sm">Tambah Siswa</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
          <input type="text" name="nis" placeholder="NIS" required class="{{ $input }}" />
          <input type="text" name="nama" placeholder="Nama Siswa" required class="{{ $input }}" />
          <select name="kelas_id" class="{{ $input }}">
            @foreach($kelass as $k)
              <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
            @endforeach
          </select>
          <select name="jenis_kelamin" class="{{ $input }}">
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
          <button type="submit" class="w-full {{ $btnPri }}">Simpan Siswa</button>
        </div>
      </form>

      {{-- Tabel siswa --}}
      <div class="{{ $card }} p-4 overflow-x-auto">
        <form method="GET" class="flex flex-wrap items-center gap-2 mb-3">
          <input type="hidden" name="tab" value="siswa" />
          <input type="text" name="q" value="{{ $q }}" placeholder="Cari NIS / nama / kelas..." class="border border-slate-300 rounded-lg px-3 py-2 text-xs sm:text-sm min-w-[220px]" />
          <select name="kelas_id" class="border border-slate-300 rounded-lg px-3 py-2 text-xs sm:text-sm">
            <option value="">Semua kelas</option>
            @foreach($kelass as $k)
              <option value="{{ $k->id }}" {{ (string) $filterKelasId === (string) $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
            @endforeach
          </select>
          <button type="submit" class="{{ $btnPri }}">Cari</button>
          @if($q !== '' || $filterKelasId)
            <a href="{{ route('admin.dashboard', ['tab' => 'siswa']) }}" class="text-xs text-slate-500 hover:underline">Reset</a>
          @endif
          <span class="text-[11px] text-slate-500 ml-auto">Ditemukan: {{ $siswas->count() }} siswa</span>
        </form>
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">NIS</th>
              <th class="{{ $th }}">Nama</th>
              <th class="{{ $th }}">Kelas</th>
              <th class="{{ $th }}">L/P</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @php($tingkatSekarang = null)
            @forelse($siswas as $s)
              @php($tingkat = $s->kelas->tingkat ?? 'Lainnya')
              @if($tingkat !== $tingkatSekarang)
                @php($tingkatSekarang = $tingkat)
                <tr class="bg-slate-100">
                  <td colspan="5" class="{{ $th }} font-bold">KELAS {{ $tingkat }} ({{ $siswas->where('kelas.tingkat', $tingkat)->count() }} siswa)</td>
                </tr>
              @endif
              <tr>
                <td class="{{ $td }}">{{ $s->nis }}</td>
                <td class="{{ $td }} font-medium">{{ $s->nama }}</td>
                <td class="{{ $td }}">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                <td class="{{ $td }}">{{ $s->jenis_kelamin }}</td>
                <td class="{{ $td }}">
                  <div class="flex flex-wrap items-start gap-2">
                    <details>
                      <summary class="text-xs text-indigo-700 font-semibold cursor-pointer">Edit</summary>
                      <form method="POST" action="{{ route('admin.siswa.update', $s) }}" class="flex flex-wrap gap-1 mt-1">
                        @csrf @method('PUT')
                        <input type="text" name="nama" value="{{ $s->nama }}" required class="border border-slate-300 rounded px-1.5 py-1 text-xs w-36" />
                        <select name="kelas_id" class="border border-slate-300 rounded px-1.5 py-1 text-xs">
                          @foreach($kelass as $k)
                            <option value="{{ $k->id }}" {{ $s->kelas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                          @endforeach
                        </select>
                        <select name="jenis_kelamin" class="border border-slate-300 rounded px-1.5 py-1 text-xs">
                          <option value="L" {{ $s->jenis_kelamin === 'L' ? 'selected' : '' }}>L</option>
                          <option value="P" {{ $s->jenis_kelamin === 'P' ? 'selected' : '' }}>P</option>
                        </select>
                        <button class="btn-primary btn-sm">Simpan</button>
                      </form>
                    </details>
                    <form method="POST" action="{{ route('admin.siswa.destroy', $s) }}" onsubmit="{{ $confirmHapus }}">
                      @csrf @method('DELETE')
                      <button class="{{ $btnDel }}">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="p-4 text-center text-slate-500">Belum ada data siswa.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
