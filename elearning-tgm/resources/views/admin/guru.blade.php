{{-- Halaman: Data Guru --}}
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Data Guru</h3>

      <form method="POST" action="{{ route('admin.guru.store') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-2">
        @csrf
        <input type="text" name="kode_guru" placeholder="Kode (mis. 4D)" required class="{{ $input }}" />
        <input type="text" name="username" placeholder="Username login" required class="{{ $input }}" />
        <input type="text" name="nama" placeholder="Nama Lengkap" required class="{{ $input }} sm:col-span-2" />
        <button type="submit" class="{{ $btnPri }}">+ Guru</button>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">Kode</th>
              <th class="{{ $th }}">Username</th>
              <th class="{{ $th }}">Nama</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @forelse($gurus as $g)
              <tr>
                <td class="{{ $td }} font-semibold">{{ $g->kode_guru }}</td>
                <td class="{{ $td }}">{{ $g->user->username ?? '-' }}</td>
                <td class="{{ $td }}">{{ $g->nama }}</td>
                <td class="{{ $td }}">
                  <div class="flex flex-wrap items-start gap-2">
                    <details>
                      <summary class="text-xs text-indigo-700 font-semibold cursor-pointer">Edit</summary>
                      <form method="POST" action="{{ route('admin.guru.update', $g) }}" class="flex flex-wrap gap-1 mt-1">
                        @csrf @method('PUT')
                        <input type="text" name="kode_guru" value="{{ $g->kode_guru }}" required class="border border-slate-300 rounded px-1.5 py-1 text-xs w-20" />
                        <input type="text" name="nama" value="{{ $g->nama }}" required class="border border-slate-300 rounded px-1.5 py-1 text-xs w-40" />
                        <input type="text" name="nip" value="{{ $g->nip }}" placeholder="NIP (opsional)" class="border border-slate-300 rounded px-1.5 py-1 text-xs w-28" />
                        <button class="btn-primary btn-sm">Simpan</button>
                      </form>
                    </details>
                    <form method="POST" action="{{ route('admin.guru.destroy', $g) }}" onsubmit="{{ $confirmHapus }}">
                      @csrf @method('DELETE')
                      <button class="{{ $btnDel }}">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="p-4 text-center text-slate-500">Belum ada data guru.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
