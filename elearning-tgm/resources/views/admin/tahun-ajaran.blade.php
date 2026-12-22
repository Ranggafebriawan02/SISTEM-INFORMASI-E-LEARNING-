{{-- Halaman: Tahun Ajaran --}}
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Kelola Tahun Ajaran & Semester</h3>

      <form method="POST" action="{{ route('admin.tahunAjaran.store') }}" class="flex flex-wrap gap-2">
        @csrf
        <input type="text" name="tahun" placeholder="2026/2027" required class="border border-slate-300 rounded-lg px-3 py-2 text-sm" />
        <select name="semester" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
          <option value="Ganjil">Ganjil</option>
          <option value="Genap">Genap</option>
        </select>
        <button type="submit" class="{{ $btnPri }}">Tambah</button>
      </form>

      <div class="space-y-2">
        @forelse($tahunAjarans as $ta)
          <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
            <span><strong>{{ $ta->tahun }}</strong> — Semester {{ $ta->semester }}</span>
            <div class="flex gap-2">
              @if(!$ta->is_active)
                <form method="POST" action="{{ route('admin.tahunAjaran.aktifkan', $ta) }}">
                  @csrf
                  <button class="btn-primary btn-sm">Aktifkan</button>
                </form>
              @else
                <span class="text-xs bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg font-semibold">Aktif</span>
              @endif
              <form method="POST" action="{{ route('admin.tahunAjaran.destroy', $ta) }}" onsubmit="{{ $confirmHapus }}">
                @csrf @method('DELETE')
                <button class="text-xs bg-red-50 text-red-600 px-3 py-1 rounded-lg">Hapus</button>
              </form>
            </div>
          </div>
        @empty
          <p class="text-sm text-slate-500 text-center py-4">Belum ada tahun ajaran.</p>
        @endforelse
      </div>
    </div>
