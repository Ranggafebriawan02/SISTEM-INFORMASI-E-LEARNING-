{{-- Halaman: Remedial --}}
    <div class="space-y-4">
      <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <h3 class="font-bold text-slate-800">Remedial — {{ $pengajaran->mapel->nama_mapel }} ({{ $pengajaran->kelas->nama_kelas }})</h3>
        <p class="text-xs text-slate-500">Tugaskan remedial untuk siswa yang belum tuntas (nilai akhir &lt; KKM {{ $pengajaran->kkm }}).</p>
      </div>
      @forelse($rekapRows->filter(fn($r) => $r->nilai && ($r->lengkap ?? false) && !$r->tuntas) as $row)
        <div class="card p-4 space-y-3">
          <div class="flex flex-wrap justify-between gap-2">
            <div>
              <p class="font-semibold text-slate-900">{{ $row->siswa->nama }} ({{ $row->siswa->nis }})</p>
              <p class="text-xs text-slate-500">Nilai akhir: <span class="text-red-600 font-semibold">{{ $row->nilai->nilai_akhir }}</span> / KKM {{ $pengajaran->kkm }}</p>
            </div>
          </div>
          <form method="POST" action="{{ route('guru.remedial.store') }}" class="flex flex-col sm:flex-row gap-2">
            @csrf
            <input type="hidden" name="nilai_id" value="{{ $row->nilai->id }}" />
            <input type="text" name="tugas_remedial" placeholder="Instruksi/tugas remedial..." required class="flex-1 border rounded-lg px-3 py-2 text-sm" />
            <button type="submit" class="btn-primary">Tugaskan Remedial</button>
          </form>

          @if($row->nilai->remedials->count() > 0)
            <div class="border-t pt-2 space-y-2">
              @foreach($row->nilai->remedials as $rem)
                <div class="p-3 rounded-lg bg-slate-50 border text-xs space-y-1">
                  <p><span class="font-semibold">Tugas:</span> {{ $rem->tugas_remedial }}</p>
                  <p>Status: <span class="font-semibold">{{ strtoupper($rem->status) }}</span>
                    @if($rem->file_jawaban) • <a href="{{ asset('storage/' . $rem->file_jawaban) }}" target="_blank" class="text-indigo-600 underline">Lihat jawaban</a>@endif
                  </p>
                  <form method="POST" action="{{ route('guru.remedial.nilai', $rem) }}" class="flex flex-wrap items-center gap-2 pt-1">
                    @csrf
                    <input type="number" step="0.01" min="0" max="100" name="nilai_remedial" value="{{ $rem->nilai_remedial }}" placeholder="Nilai remedial" class="w-28 border rounded px-2 py-1" required />
                    <select name="status" class="border rounded px-2 py-1">
                      <option value="ditugaskan" {{ $rem->status==='ditugaskan'?'selected':'' }}>Ditugaskan</option>
                      <option value="dikumpulkan" {{ $rem->status==='dikumpulkan'?'selected':'' }}>Dikumpulkan</option>
                      <option value="selesai" {{ $rem->status==='selesai'?'selected':'' }}>Selesai</option>
                    </select>
                    <button class="btn-primary btn-sm">Simpan &amp; Selesaikan Remedial</button>
                  </form>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      @empty
        <div class="card p-6 border-slate-200 text-sm text-slate-500 text-center">Tidak ada siswa yang perlu remedial (atau nilai belum diinput).</div>
      @endforelse
    </div>
