@forelse($siswas as $i => $s)
  <tr>
    <td class="{{ $td }} tabular-nums">{{ $i + 1 }}</td>
    <td class="{{ $td }}">{{ $s->nis }}</td>
    <td class="{{ $td }}">{{ $s->user->username ?? '-' }}</td>
    <td class="{{ $td }} font-medium">{{ $s->nama }}</td>
    <td class="{{ $td }}">{{ $s->kelas->nama_kelas ?? '-' }}</td>
    <td class="{{ $td }}">{{ $s->jenis_kelamin }}</td>
    <td class="{{ $td }}">
      <div class="flex flex-wrap items-start gap-2">
        <details>
          <summary class="text-xs text-indigo-700 font-semibold cursor-pointer">Edit</summary>
          <form method="POST" action="{{ route('admin.siswa.update', $s) }}" class="flex flex-wrap gap-1 mt-1">
            @csrf @method('PUT')
            <input type="text" name="nis" value="{{ $s->nis }}" required placeholder="NIS / NISN" class="border border-slate-300 rounded px-1.5 py-1 text-xs w-24" />
            <input type="text" name="nama" value="{{ $s->nama }}" required placeholder="Nama Lengkap" class="border border-slate-300 rounded px-1.5 py-1 text-xs w-36" />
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
  <tr><td colspan="7" class="p-4 text-center text-slate-500">Belum ada data siswa.</td></tr>
@endforelse
