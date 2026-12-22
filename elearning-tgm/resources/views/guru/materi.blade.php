{{-- Halaman: Materi Pembelajaran --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <form method="POST" action="{{ route('guru.materi.store') }}" enctype="multipart/form-data" class="card p-5 space-y-3 h-fit">
        @csrf
        <input type="hidden" name="pengajaran_id" value="{{ $pengajaran?->id }}" />
        <h3 class="font-bold text-slate-800 text-sm">Unggah Materi Baru</h3>
        <div>
          <label class="text-xs text-slate-600">Pertemuan Ke-</label>
          <input type="number" name="pertemuan" value="1" min="1" required class="w-full border rounded-lg px-3 py-2 text-sm mt-1" />
        </div>
        <input type="text" name="judul" placeholder="Judul Materi" required class="w-full border rounded-lg px-3 py-2 text-sm" />
        <textarea name="deskripsi" rows="3" placeholder="Ringkasan / deskripsi materi..." class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
        <div>
          <label class="text-xs text-slate-600">File Materi (PDF/DOC/PPT/Gambar, maks 5MB)</label>
          <input type="file" name="file" class="w-full text-xs border rounded-lg p-2 mt-1" />
        </div>
        <input type="url" name="tautan" placeholder="Atau tautan (https://...)" class="w-full border rounded-lg px-3 py-2 text-sm" />
        <button type="submit" class="btn-primary w-full">Simpan Materi</button>
      </form>

      <div class="lg:col-span-2 space-y-3">
        @forelse($materis as $m)
          <div class="card p-4 space-y-2">
            <div class="flex justify-between items-start gap-2">
              <div>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 bg-indigo-50 text-indigo-700 rounded-full border border-indigo-200">Pertemuan {{ $m->pertemuan }}</span>
                <h4 class="font-bold text-slate-900 mt-1.5">{{ $m->judul }}</h4>
              </div>
              <form method="POST" action="{{ route('guru.materi.destroy', $m) }}">
                @csrf @method('DELETE')
                <button class="text-xs text-red-600 hover:underline">Hapus</button>
              </form>
            </div>
            @if($m->deskripsi)<p class="text-xs sm:text-sm text-slate-600">{{ $m->deskripsi }}</p>@endif
            <div class="flex flex-wrap gap-2 pt-1">
              @if($m->file_path)
                <a href="{{ asset('storage/' . $m->file_path) }}" target="_blank" class="text-xs bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-lg font-semibold">Unduh File</a>
              @endif
              @if($m->tautan)
                <a href="{{ $m->tautan }}" target="_blank" class="text-xs bg-indigo-50 text-indigo-700 border border-indigo-200 px-3 py-1 rounded-lg font-semibold">Buka Tautan</a>
              @endif
            </div>
          </div>
        @empty
          <div class="card p-6 border-slate-200 text-sm text-slate-500 text-center">Belum ada materi untuk kelas ini.</div>
        @endforelse
      </div>
    </div>
