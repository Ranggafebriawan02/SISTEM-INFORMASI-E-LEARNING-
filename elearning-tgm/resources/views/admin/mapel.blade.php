{{-- Halaman: Mata Pelajaran --}}
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Mata Pelajaran & KKM Default</h3>
      <p class="text-[11px] text-slate-500">Hanya 5 mapel fokus (Bahasa Indonesia, Bahasa Inggris, Matematika, Kimia, Informatika) yang aktif di e-learning dan dapat dibuatkan pengajarannya.</p>
      <div class="space-y-2">
        @forelse($mapels as $m)
          <form method="POST" action="{{ route('admin.mapel.update', $m) }}"
                class="flex items-center justify-between p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
            @csrf
            <div class="flex items-center gap-2">
              <input type="text" name="nama_mapel" value="{{ $m->nama_mapel }}" required class="border border-slate-300 rounded-lg px-2 py-1 text-sm font-semibold w-56" />
              <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $m->aktif_elearning ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">{{ $m->aktif_elearning ? 'Aktif e-learning' : 'Non-aktif e-learning' }}</span>
            </div>
            <div class="flex items-center gap-2">
              <label class="text-xs text-slate-500">KKM:</label>
              <input type="number" name="kkm" value="{{ $m->kkm }}" min="0" max="100"
                     class="w-16 border border-slate-300 rounded-lg px-2 py-1 text-center text-xs" />
              <button class="btn-primary btn-sm">Simpan</button>
            </div>
          </form>
        @empty
          <p class="text-sm text-slate-500 text-center py-4">Belum ada mata pelajaran.</p>
        @endforelse
      </div>
    </div>
