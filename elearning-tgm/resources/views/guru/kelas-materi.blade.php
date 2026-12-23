{{-- Bagian materi di dalam satu pertemuan --}}
<section>
  <div class="flex flex-wrap items-center justify-between gap-2">
    <h3 class="text-sm font-semibold text-stone-900">
      Materi <span class="font-normal text-stone-500">({{ $daftarMateri->count() }})</span>
    </h3>
    <details>
      <summary class="cursor-pointer list-none inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:underline">
        <i data-lucide="plus" class="w-3.5 h-3.5" aria-hidden="true"></i>
        Tambah materi
      </summary>
      <form method="POST" action="{{ route('guru.materi.store') }}" enctype="multipart/form-data"
            class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 rounded-lg border border-stone-200 bg-white p-3">
        @csrf
        <input type="hidden" name="pengajaran_id" value="{{ $pengajaran->id }}" />
        <input type="hidden" name="pertemuan" value="{{ $nomor }}" />
        <div class="sm:col-span-2">
          <label class="block text-xs font-medium text-stone-600">Judul materi</label>
          <input type="text" name="judul" required maxlength="150" class="mt-1 w-full text-sm" />
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-medium text-stone-600">Deskripsi (opsional)</label>
          <textarea name="deskripsi" rows="2" class="mt-1 w-full text-sm"></textarea>
        </div>
        <div>
          <label class="block text-xs font-medium text-stone-600">Berkas (PDF/DOC/PPT/gambar, maks 5MB)</label>
          <input type="file" name="file" data-filepond="materi" class="mt-1 w-full text-xs" />
        </div>
        <div>
          <label class="block text-xs font-medium text-stone-600">Tautan (opsional)</label>
          <input type="url" name="tautan" placeholder="https://..." class="mt-1 w-full text-sm" />
        </div>
        <div class="sm:col-span-2">
          <button type="submit" class="btn-primary !min-h-[40px] !px-4 !text-sm">
            <i data-lucide="save" class="w-4 h-4 mr-1.5" aria-hidden="true"></i>
            Simpan materi
          </button>
        </div>
      </form>
    </details>
  </div>

  <ul class="mt-2 divide-y divide-stone-100">
    @forelse($daftarMateri as $m)
      <li class="py-2.5">
        <div class="flex flex-wrap items-start justify-between gap-2">
          <div class="min-w-0">
            <p class="text-sm font-medium text-stone-900">{{ $m->judul }}</p>
            @if($m->deskripsi)
              <p class="text-xs text-stone-500">{{ $m->deskripsi }}</p>
            @endif
            <div class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-xs">
              @if($m->file_path)
                <a href="{{ asset('storage/' . $m->file_path) }}" target="_blank" class="inline-flex items-center gap-1 font-semibold text-brand-700 hover:underline">
                  <i data-lucide="download" class="w-3.5 h-3.5" aria-hidden="true"></i>
                  Unduh berkas
                </a>
              @endif
              @if($m->tautan)
                <a href="{{ $m->tautan }}" target="_blank" class="inline-flex items-center gap-1 font-semibold text-brand-700 hover:underline">
                  <i data-lucide="external-link" class="w-3.5 h-3.5" aria-hidden="true"></i>
                  Buka tautan
                </a>
              @endif
            </div>
          </div>
          <div class="flex items-center gap-3">
            <details>
              <summary class="cursor-pointer list-none inline-flex items-center gap-1 text-xs font-semibold text-stone-600 hover:text-brand-700">
                <i data-lucide="pencil" class="w-3.5 h-3.5" aria-hidden="true"></i>
                Edit
              </summary>
              <form method="POST" action="{{ route('guru.materi.update', $m) }}" enctype="multipart/form-data"
                    class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 rounded-lg border border-stone-200 bg-white p-3">
                @csrf @method('PUT')
                <div>
                  <label class="block text-xs font-medium text-stone-600">Pertemuan</label>
                  <input type="number" name="pertemuan" min="1" max="100" value="{{ $m->pertemuan }}" required class="mt-1 w-24 text-sm" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-stone-600">Judul</label>
                  <input type="text" name="judul" value="{{ $m->judul }}" required maxlength="150" class="mt-1 w-full text-sm" />
                </div>
                <div class="sm:col-span-2">
                  <label class="block text-xs font-medium text-stone-600">Deskripsi</label>
                  <textarea name="deskripsi" rows="2" class="mt-1 w-full text-sm">{{ $m->deskripsi }}</textarea>
                </div>
                <div>
                  <label class="block text-xs font-medium text-stone-600">Ganti berkas (opsional)</label>
                  <input type="file" name="file" data-filepond="materi" class="mt-1 w-full text-xs" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-stone-600">Tautan</label>
                  <input type="url" name="tautan" value="{{ $m->tautan }}" class="mt-1 w-full text-sm" />
                </div>
                <div class="sm:col-span-2">
                  <button type="submit" class="btn-primary !min-h-[36px] !px-3 !text-xs">
                    <i data-lucide="save" class="w-3.5 h-3.5 mr-1.5" aria-hidden="true"></i>
                    Simpan perubahan
                  </button>
                </div>
              </form>
            </details>
            <form method="POST" action="{{ route('guru.materi.destroy', $m) }}" onsubmit="return confirm('Hapus materi ini?')">
              @csrf @method('DELETE')
              <button type="submit" class="inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:underline">
                <i data-lucide="trash-2" class="w-3.5 h-3.5" aria-hidden="true"></i>
                Hapus
              </button>
            </form>
          </div>
        </div>
      </li>
    @empty
      <li class="py-3 text-sm text-stone-500">Belum ada materi pada pertemuan ini.</li>
    @endforelse
  </ul>
</section>
