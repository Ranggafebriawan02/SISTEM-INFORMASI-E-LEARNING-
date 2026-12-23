{{-- Bagian tugas di dalam satu pertemuan --}}
<section>
  <div class="flex flex-wrap items-center justify-between gap-2">
    <h3 class="text-sm font-semibold text-stone-900">
      Tugas <span class="font-normal text-stone-500">({{ $daftarTugas->count() }})</span>
    </h3>
    @if($bolehTambah ?? true)
    <details>
      <summary class="cursor-pointer list-none inline-flex items-center gap-1 text-xs font-semibold text-brand-700 hover:underline">
        <i data-lucide="plus" class="w-3.5 h-3.5" aria-hidden="true"></i>
        Tambah tugas
      </summary>
      <form method="POST" action="{{ route('guru.tugas.store') }}" enctype="multipart/form-data"
            class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 rounded-lg border border-stone-200 bg-white p-3">
        @csrf
        <input type="hidden" name="pengajaran_id" value="{{ $pengajaran->id }}" />
        <input type="hidden" name="pertemuan" value="{{ $nomor }}" />
        <div class="sm:col-span-2">
          <label class="block text-xs font-medium text-stone-600">Judul tugas</label>
          <input type="text" name="judul" required maxlength="150" class="mt-1 w-full text-sm" />
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-medium text-stone-600">Instruksi (opsional)</label>
          <textarea name="deskripsi" rows="2" class="mt-1 w-full text-sm"></textarea>
        </div>
        <div>
          <label class="block text-xs font-medium text-stone-600">Batas waktu</label>
          <input type="datetime-local" name="batas_waktu" required class="mt-1 w-full text-sm" />
        </div>
        <div>
          <label class="block text-xs font-medium text-stone-600">Lampiran soal (opsional)</label>
          <input type="file" name="lampiran" data-filepond="tugas" class="mt-1 w-full text-xs" />
        </div>
        <div class="sm:col-span-2">
          <button type="submit" class="btn-primary !min-h-[40px] !px-4 !text-sm">
            <i data-lucide="send" class="w-4 h-4 mr-1.5" aria-hidden="true"></i>
            Terbitkan tugas
          </button>
        </div>
      </form>
    </details>
    @endif
  </div>

  <ul class="mt-2 divide-y divide-stone-100">
    @forelse($daftarTugas as $t)
      @php
        $terkumpul = $t->pengumpulan->count();
        $belumKumpul = max(0, $siswaKelas->count() - $terkumpul);
        $belumDinilai = $t->pengumpulan->whereNull('nilai')->count();
      @endphp
      <li class="py-2.5">
        <div class="flex flex-wrap items-start justify-between gap-2">
          <div class="min-w-0">
            <p class="text-sm font-medium text-stone-900">{{ $t->judul }}</p>
            <p class="text-xs text-stone-500">Batas {{ \Carbon\Carbon::parse($t->batas_waktu)->format('d M Y H:i') }}</p>
            <p class="mt-1 text-xs text-stone-500">
              Terkumpul {{ $terkumpul }}/{{ $siswaKelas->count() }}
              &middot; Belum {{ $belumKumpul }}
              &middot; Belum dinilai {{ $belumDinilai }}
            </p>
            <div class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-xs">
              <a href="{{ route('guru.dashboard', ['tab' => 'kelas', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran->id, 'sub' => 'pengumpulan', 'tugas_id' => $t->id]) }}"
                 class="inline-flex items-center gap-1 font-semibold text-brand-700 hover:underline">
                <i data-lucide="inbox" class="w-3.5 h-3.5" aria-hidden="true"></i>
                Hasil pengumpulan
              </a>
              @if($t->lampiran)
                <a href="{{ asset('storage/' . $t->lampiran) }}" target="_blank" class="inline-flex items-center gap-1 font-semibold text-stone-600 hover:text-brand-700">
                  <i data-lucide="paperclip" class="w-3.5 h-3.5" aria-hidden="true"></i>
                  Lampiran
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
              <form method="POST" action="{{ route('guru.tugas.update', $t) }}" enctype="multipart/form-data"
                    class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 rounded-lg border border-stone-200 bg-white p-3">
                @csrf @method('PUT')
                <div>
                  <label class="block text-xs font-medium text-stone-600">Pertemuan</label>
                  <input type="number" name="pertemuan" min="1" max="100" value="{{ $t->pertemuan }}" class="mt-1 w-24 text-sm" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-stone-600">Judul</label>
                  <input type="text" name="judul" value="{{ $t->judul }}" required maxlength="150" class="mt-1 w-full text-sm" />
                </div>
                <div class="sm:col-span-2">
                  <label class="block text-xs font-medium text-stone-600">Instruksi</label>
                  <textarea name="deskripsi" rows="2" class="mt-1 w-full text-sm">{{ $t->deskripsi }}</textarea>
                </div>
                <div>
                  <label class="block text-xs font-medium text-stone-600">Batas waktu</label>
                  <input type="datetime-local" name="batas_waktu" required
                         value="{{ \Carbon\Carbon::parse($t->batas_waktu)->format('Y-m-d\TH:i') }}" class="mt-1 w-full text-sm" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-stone-600">Ganti lampiran (opsional)</label>
                  <input type="file" name="lampiran" data-filepond="tugas" class="mt-1 w-full text-xs" />
                </div>
                <div class="sm:col-span-2">
                  <button type="submit" class="btn-primary !min-h-[36px] !px-3 !text-xs">
                    <i data-lucide="save" class="w-3.5 h-3.5 mr-1.5" aria-hidden="true"></i>
                    Simpan perubahan
                  </button>
                </div>
              </form>
            </details>
            <form method="POST" action="{{ route('guru.tugas.destroy', $t) }}" onsubmit="return confirm('Hapus tugas ini beserta pengumpulannya?')">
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
      <li class="py-3 text-sm text-stone-500">Belum ada tugas pada pertemuan ini.</li>
    @endforelse
  </ul>
</section>
