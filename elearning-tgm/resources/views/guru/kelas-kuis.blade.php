{{-- Bagian kuis di dalam satu pertemuan --}}
<section>
  <div class="flex flex-wrap items-center justify-between gap-2">
    <h3 class="text-sm font-semibold text-stone-900">
      Kuis <span class="font-normal text-stone-500">({{ $daftarKuis->count() }})</span>
    </h3>
    @if($bolehTambah ?? true)
    <details>
      <summary class="cursor-pointer list-none text-xs font-semibold text-brand-700 hover:underline">+ Tambah kuis</summary>
      <form method="POST" action="{{ route('guru.kuis.store') }}"
            class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 rounded-lg border border-stone-200 bg-white p-3">
        @csrf
        <input type="hidden" name="pengajaran_id" value="{{ $pengajaran->id }}" />
        <input type="hidden" name="pertemuan" value="{{ $nomor }}" />
        <div class="sm:col-span-2">
          <label class="block text-xs font-medium text-stone-600">Judul kuis</label>
          <input type="text" name="judul" required maxlength="150" class="mt-1 w-full text-sm" />
        </div>
        <div>
          <label class="block text-xs font-medium text-stone-600">Durasi (menit)</label>
          <input type="number" name="durasi_menit" value="30" min="1" max="300" required class="mt-1 w-full text-sm" />
        </div>
        <div>
          <label class="block text-xs font-medium text-stone-600">Jadwal mulai</label>
          <input type="datetime-local" name="jadwal_mulai" required class="mt-1 w-full text-sm" />
        </div>
        <div>
          <label class="block text-xs font-medium text-stone-600">Jadwal selesai</label>
          <input type="datetime-local" name="jadwal_selesai" required class="mt-1 w-full text-sm" />
        </div>
        <div class="sm:col-span-2">
          <button type="submit" class="btn-primary !min-h-[40px] !px-4 !text-sm">Buat kuis</button>
        </div>
      </form>
    </details>
    @endif
  </div>

  <ul class="mt-2 divide-y divide-stone-100">
    @forelse($daftarKuis as $k)
      <li class="py-2.5">
        <div class="flex flex-wrap items-start justify-between gap-2">
          <div class="min-w-0">
            <p class="text-sm font-medium text-stone-900">{{ $k->judul }}</p>
            <p class="text-xs text-stone-500">
              {{ $k->durasi_menit }} menit &middot; Soal {{ $k->soal_kuis_count }} &middot; Dikerjakan {{ $k->hasil_kuis_count }}
            </p>
            <p class="text-xs text-stone-500">
              {{ \Carbon\Carbon::parse($k->jadwal_mulai)->format('d M Y H:i') }} &ndash; {{ \Carbon\Carbon::parse($k->jadwal_selesai)->format('d M Y H:i') }}
            </p>
            <div class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-xs">
              <a href="{{ route('guru.dashboard', ['tab' => 'kuis', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran->id, 'kuis_id' => $k->id]) }}"
                 class="font-semibold text-brand-700 hover:underline">Kelola soal &amp; hasil</a>
            </div>
          </div>
          <div class="flex items-center gap-3">
            <details>
              <summary class="cursor-pointer list-none text-xs font-semibold text-stone-600 hover:text-brand-700">Edit</summary>
              <form method="POST" action="{{ route('guru.kuis.update', $k) }}"
                    class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 rounded-lg border border-stone-200 bg-white p-3">
                @csrf @method('PUT')
                <div>
                  <label class="block text-xs font-medium text-stone-600">Pertemuan</label>
                  <input type="number" name="pertemuan" min="1" max="100" value="{{ $k->pertemuan }}" class="mt-1 w-24 text-sm" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-stone-600">Judul</label>
                  <input type="text" name="judul" value="{{ $k->judul }}" required maxlength="150" class="mt-1 w-full text-sm" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-stone-600">Durasi (menit)</label>
                  <input type="number" name="durasi_menit" value="{{ $k->durasi_menit }}" min="1" max="300" required class="mt-1 w-full text-sm" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-stone-600">Jadwal mulai</label>
                  <input type="datetime-local" name="jadwal_mulai" required
                         value="{{ \Carbon\Carbon::parse($k->jadwal_mulai)->format('Y-m-d\TH:i') }}" class="mt-1 w-full text-sm" />
                </div>
                <div>
                  <label class="block text-xs font-medium text-stone-600">Jadwal selesai</label>
                  <input type="datetime-local" name="jadwal_selesai" required
                         value="{{ \Carbon\Carbon::parse($k->jadwal_selesai)->format('Y-m-d\TH:i') }}" class="mt-1 w-full text-sm" />
                </div>
                <div class="sm:col-span-2">
                  <button type="submit" class="btn-primary !min-h-[36px] !px-3 !text-xs">Simpan perubahan</button>
                </div>
              </form>
            </details>
            <form method="POST" action="{{ route('guru.kuis.destroy', $k) }}" onsubmit="return confirm('Hapus kuis ini beserta soal dan hasilnya?')">
              @csrf @method('DELETE')
              <button type="submit" class="text-xs font-semibold text-brand-700 hover:underline">Hapus</button>
            </form>
          </div>
        </div>
      </li>
    @empty
      <li class="py-3 text-sm text-stone-500">Belum ada kuis pada pertemuan ini.</li>
    @endforelse
  </ul>
</section>
