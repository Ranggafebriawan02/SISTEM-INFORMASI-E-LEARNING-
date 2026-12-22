{{-- Halaman: Tugas & Penilaian --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <form method="POST" action="{{ route('guru.tugas.store') }}" enctype="multipart/form-data" class="card p-5 space-y-3 h-fit">
        @csrf
        <input type="hidden" name="pengajaran_id" value="{{ $pengajaran?->id }}" />
        <h3 class="font-bold text-slate-800 text-sm">Buat Tugas Baru</h3>
        <input type="text" name="judul" placeholder="Judul Tugas" required class="w-full border rounded-lg px-3 py-2 text-sm" />
        <textarea name="deskripsi" rows="3" placeholder="Instruksi tugas..." class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
        <div>
          <label class="text-xs text-slate-600">Lampiran Soal (Opsional, maks 5MB)</label>
          <input type="file" name="lampiran" class="w-full text-xs border rounded-lg p-2 mt-1" />
        </div>
        <div>
          <label class="text-xs text-slate-600">Batas Waktu</label>
          <input type="datetime-local" name="batas_waktu" required class="w-full border rounded-lg px-3 py-2 text-sm mt-1" />
        </div>
        <button type="submit" class="btn-primary w-full">Terbitkan Tugas</button>
      </form>

      <div class="lg:col-span-2 space-y-4">
        @forelse($tugasList as $t)
          <div class="card p-5 space-y-3">
            <div class="flex justify-between items-start gap-2">
              <div>
                <h4 class="font-bold text-slate-900">{{ $t->judul }}</h4>
                <p class="text-xs text-slate-500">Batas waktu: {{ \Carbon\Carbon::parse($t->batas_waktu)->format('d M Y H:i') }}</p>
              </div>
              <form method="POST" action="{{ route('guru.tugas.destroy', $t) }}">
                @csrf @method('DELETE')
                <button class="text-xs text-red-600 hover:underline">Hapus</button>
              </form>
            </div>
            @if($t->deskripsi)<p class="text-xs sm:text-sm text-slate-600">{{ $t->deskripsi }}</p>@endif
            @if($t->lampiran)
              <a href="{{ asset('storage/' . $t->lampiran) }}" target="_blank" class="inline-block text-xs bg-slate-100 px-3 py-1 rounded-lg font-medium">Lihat Lampiran</a>
            @endif

            <div class="border-t pt-3 space-y-2">
              <p class="text-xs font-bold text-slate-700">Pengumpulan Siswa ({{ $t->pengumpulan->count() }})</p>
              @forelse($t->pengumpulan as $pt)
                <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                  <div class="space-y-0.5">
                    <p class="font-bold text-slate-800">{{ $pt->siswa->nama }} ({{ $pt->siswa->nis }})</p>
                    <p class="text-slate-500">
                      Status: <span class="font-semibold {{ $pt->status === 'terlambat' ? 'text-red-600' : 'text-emerald-600' }}">{{ strtoupper(str_replace('_', ' ', $pt->status)) }}</span>
                      • <a href="{{ asset('storage/' . $pt->file_path) }}" target="_blank" class="text-indigo-600 underline">Lihat File</a>
                    </p>
                  </div>
                  <form method="POST" action="{{ route('guru.pengumpulan.nilai', $pt) }}" class="flex flex-wrap items-center gap-1.5">
                    @csrf
                    <input type="number" name="nilai" value="{{ $pt->nilai }}" min="0" max="100" placeholder="Nilai" required class="w-16 border rounded-lg px-2 py-1" />
                    <input type="text" name="komentar" value="{{ $pt->komentar }}" placeholder="Komentar..." class="border rounded-lg px-2 py-1 w-32 sm:w-40" />
                    <button type="submit" class="btn-primary btn-sm">Simpan</button>
                  </form>
                </div>
              @empty
                <p class="text-xs text-slate-400">Belum ada siswa yang mengumpulkan.</p>
              @endforelse
              @php($belumKumpul = $siswaKelas->whereNotIn('id', $t->pengumpulan->pluck('siswa_id')->all()))
              @if($belumKumpul->isNotEmpty())
                <p class="text-xs text-amber-700">Belum mengumpulkan ({{ $belumKumpul->count() }}): {{ $belumKumpul->pluck('nama')->join(', ') }}</p>
              @endif
            </div>
          </div>
        @empty
          <div class="card p-6 border-slate-200 text-sm text-slate-500 text-center">Belum ada tugas untuk kelas ini.</div>
        @endforelse
      </div>
    </div>
