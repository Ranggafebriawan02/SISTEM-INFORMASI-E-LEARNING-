{{-- Halaman: Kelas & Wali Kelas --}}
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Kelas & Penetapan Wali Kelas</h3>

      <form method="POST" action="{{ route('admin.kelas.store') }}" class="flex flex-wrap gap-2">
        @csrf
        <input type="text" name="nama_kelas" placeholder="Nama Kelas (mis. X.6)" required class="border border-slate-300 rounded-lg px-3 py-2 text-sm" />
        <select name="tingkat" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
          <option value="X">X</option>
          <option value="XI">XI</option>
          <option value="XII">XII</option>
        </select>
        <button type="submit" class="{{ $btnPri }}">+ Kelas</button>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">Kelas</th>
              <th class="{{ $th }}">Tingkat</th>
              <th class="{{ $th }}">Wali Kelas</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @forelse($kelass as $k)
              <tr>
                <td class="{{ $td }} font-semibold">{{ $k->nama_kelas }}</td>
                <td class="{{ $td }}">{{ $k->tingkat }}</td>
                <td class="{{ $td }}">
                  @if($k->waliKelas)
                    {{-- Wali sudah ditetapkan: tampil tetap, ubah lewat Edit --}}
                    <span class="font-semibold text-slate-900">{{ $k->waliKelas->nama }}</span>
                    <span class="block text-[11px] text-slate-400 mt-0.5">Ubah lewat tombol Edit</span>
                  @else
                    <form method="POST" action="{{ route('admin.kelas.wali', $k) }}" class="flex gap-2">
                      @csrf
                      <select name="wali_kelas_id" class="border border-slate-300 rounded-lg px-2 py-1 text-xs">
                        <option value="">-- Pilih Wali Kelas --</option>
                        @foreach($gurus as $g)
                          {{-- Satu guru hanya boleh menjadi wali satu kelas --}}
                          @continue($k->wali_kelas_id != $g->id && $kelass->contains('wali_kelas_id', $g->id))
                          <option value="{{ $g->id }}" {{ $k->wali_kelas_id == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                        @endforeach
                      </select>
                      <button class="btn-primary btn-sm">Tetapkan</button>
                    </form>
                  @endif
                </td>
                <td class="{{ $td }}">
                  <div class="flex flex-wrap items-start gap-2">
                    <details>
                      <summary class="text-xs text-indigo-700 font-semibold cursor-pointer">Edit</summary>
                      <form method="POST" action="{{ route('admin.kelas.update', $k) }}" class="flex flex-wrap items-center gap-1 mt-1">
                        @csrf @method('PUT')
                        <label class="text-[11px] font-semibold text-slate-500">Wali Kelas</label>
                        <select name="wali_kelas_id" class="border border-slate-300 rounded px-1.5 py-1 text-xs w-44">
                          <option value="">-- Belum Ada --</option>
                          @foreach($gurus as $g)
                            @continue($k->wali_kelas_id != $g->id && $kelass->contains('wali_kelas_id', $g->id))
                            <option value="{{ $g->id }}" {{ $k->wali_kelas_id == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                          @endforeach
                        </select>
                        <input type="text" name="nama_kelas" value="{{ $k->nama_kelas }}" required class="border border-slate-300 rounded px-1.5 py-1 text-xs w-24" />
                        <select name="tingkat" class="border border-slate-300 rounded px-1.5 py-1 text-xs">
                          @foreach(['X','XI','XII'] as $t)
                            <option value="{{ $t }}" {{ $k->tingkat === $t ? 'selected' : '' }}>{{ $t }}</option>
                          @endforeach
                        </select>
                        <button class="btn-primary btn-sm">Simpan</button>
                      </form>
                    </details>
                    <form method="POST" action="{{ route('admin.kelas.destroy', $k) }}" onsubmit="{{ $confirmHapus }}">
                      @csrf @method('DELETE')
                      <button class="{{ $btnDel }}">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="p-4 text-center text-slate-500">Belum ada kelas.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
