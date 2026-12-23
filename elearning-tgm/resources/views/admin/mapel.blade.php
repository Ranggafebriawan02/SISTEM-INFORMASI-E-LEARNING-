{{-- Halaman: Mata Pelajaran --}}
<div class="space-y-4">
  <div class="{{ $card }} p-5 space-y-4">
    <div>
      <h3 class="font-bold text-slate-800">Tambah Mata Pelajaran</h3>
      <p class="text-[11px] text-slate-500 mt-1">Hanya 5 mapel fokus (Bahasa Indonesia, Bahasa Inggris, Matematika, Kimia, Informatika) yang otomatis aktif di e-learning dan dapat dibuatkan pengajaran. Mapel lain tetap tersimpan sebagai data master sekolah dengan status non-aktif.</p>
    </div>
    <form method="POST" action="{{ route('admin.mapel.store') }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
      @csrf
      <div class="flex-1 min-w-0">
        <label class="block text-xs font-semibold text-slate-600 mb-1" for="nama_mapel_baru">Nama Mata Pelajaran</label>
        <input id="nama_mapel_baru" type="text" name="nama_mapel" value="{{ old('nama_mapel') }}" required maxlength="100"
               placeholder="Contoh: Sejarah Indonesia" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm" />
      </div>
      <div class="w-full sm:w-28">
        <label class="block text-xs font-semibold text-slate-600 mb-1" for="kkm_baru">KKM</label>
        <input id="kkm_baru" type="number" name="kkm" value="{{ old('kkm', 75) }}" min="0" max="100" required
               class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm text-center" />
      </div>
      <button type="submit" class="btn-primary whitespace-nowrap">Tambah Mapel</button>
    </form>
  </div>

  <div class="{{ $card }} p-5 space-y-4">
    <div>
      <h3 class="font-bold text-slate-800">Mata Pelajaran &amp; KKM Default</h3>
      <p class="text-[11px] text-slate-500">Ubah nama atau KKM default. Mapel yang masih dipakai pada pembagian mengajar tidak dapat dihapus.</p>
    </div>
    <div class="space-y-2">
      @forelse($mapels as $m)
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
          <form method="POST" action="{{ route('admin.mapel.update', $m) }}" id="mapel-update-{{ $m->id }}"
                class="flex flex-1 flex-wrap items-center gap-2 min-w-0">
            @csrf
            <input type="text" name="nama_mapel" value="{{ $m->nama_mapel }}" required maxlength="100"
                   class="border border-slate-300 rounded-lg px-2 py-1 text-sm font-semibold flex-1 min-w-[180px] sm:max-w-xs" />
            <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $m->aktif_elearning ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
              {{ $m->aktif_elearning ? 'Aktif e-learning' : 'Non-aktif e-learning' }}
            </span>
            <label class="text-xs text-slate-500 sm:ml-auto">KKM:</label>
            <input type="number" name="kkm" value="{{ $m->kkm }}" min="0" max="100" required
                   class="w-16 border border-slate-300 rounded-lg px-2 py-1 text-center text-xs" />
            <button type="submit" class="btn-primary btn-sm">Simpan</button>
          </form>
          <form method="POST" action="{{ route('admin.mapel.destroy', $m) }}"
                onsubmit="return confirm('Hapus mata pelajaran {{ addslashes($m->nama_mapel) }}?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger-ghost btn-sm whitespace-nowrap" title="Hapus mapel">Hapus</button>
          </form>
        </div>
      @empty
        <p class="text-sm text-slate-500 text-center py-4">Belum ada mata pelajaran.</p>
      @endforelse
    </div>
  </div>
</div>
