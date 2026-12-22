{{-- Halaman: Bank Soal --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
      <div>
        <h3 class="font-bold text-slate-800">Bank Soal</h3>
        <p class="text-xs text-slate-500">Kelola soal untuk dipakai pada kuis.</p>
      </div>
      @if($mapelOptions->count() > 0)
        <form method="GET" class="flex items-center gap-2">
          <input type="hidden" name="tab" value="bank_soal" />
          <input type="hidden" name="pengajaran_id" value="{{ $pengajaran?->id }}" />
          <select name="mapel_id" onchange="this.form.submit()" class="text-xs sm:text-sm border border-slate-300 rounded-lg px-3 py-2 bg-slate-50">
            @foreach($mapelOptions as $m)
              <option value="{{ $m->id }}" {{ (int)$selectedMapelId === $m->id ? 'selected' : '' }}>{{ $m->nama_mapel }}</option>
            @endforeach
          </select>
        </form>
      @endif
    </div>

    @if($mapelOptions->count() === 0)
      <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 text-sm text-amber-800">
        Anda belum memiliki pembagian mengajar. Hubungi Admin untuk pembagian guru-mapel-kelas.
      </div>
    @else
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <form method="POST" action="{{ route('guru.bankSoal.store') }}" class="card p-5 space-y-3 h-fit">
          @csrf
          <input type="hidden" name="mapel_id" value="{{ $selectedMapelId }}" />
          <h3 class="font-bold text-slate-800 text-sm">Tambah Soal</h3>
          <div>
            <label class="text-xs text-slate-600">Jenis Soal</label>
            <select name="jenis" id="jenis-soal" onchange="toggleOpsi()" class="w-full border rounded-lg px-3 py-2 text-sm mt-1">
              <option value="pilihan_ganda">Pilihan Ganda</option>
              <option value="isian_singkat">Isian Singkat</option>
            </select>
          </div>
          <div>
            <label class="text-xs text-slate-600">Pertanyaan</label>
            <textarea name="pertanyaan" rows="3" required class="w-full border rounded-lg px-3 py-2 text-sm mt-1" placeholder="Tulis pertanyaan..."></textarea>
          </div>
          <div id="opsi-pg" class="space-y-2">
            <input type="text" name="opsi_a" placeholder="Opsi A" class="w-full border rounded-lg px-3 py-2 text-sm" />
            <input type="text" name="opsi_b" placeholder="Opsi B" class="w-full border rounded-lg px-3 py-2 text-sm" />
            <input type="text" name="opsi_c" placeholder="Opsi C" class="w-full border rounded-lg px-3 py-2 text-sm" />
            <input type="text" name="opsi_d" placeholder="Opsi D" class="w-full border rounded-lg px-3 py-2 text-sm" />
            <div>
              <label class="text-xs text-slate-600">Kunci Jawaban (A/B/C/D)</label>
              <select name="kunci_jawaban" id="kunci-pg" class="w-full border rounded-lg px-3 py-2 text-sm mt-1">
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
              </select>
            </div>
          </div>
          <div id="opsi-isian" class="hidden">
            <label class="text-xs text-slate-600">Kunci Jawaban (teks)</label>
            <input type="text" name="kunci_jawaban_isian" id="kunci-isian" placeholder="Jawaban benar..." class="w-full border rounded-lg px-3 py-2 text-sm mt-1" />
            <p class="text-[11px] text-slate-400 mt-1">Penilaian otomatis mencocokkan teks (abaikan huruf besar/kecil).</p>
          </div>
          <button type="submit" class="btn-primary w-full">Simpan Soal</button>
        </form>

        <div class="lg:col-span-2 space-y-3">
          @forelse($bankSoalList as $soal)
            <div class="card p-4 space-y-2">
              <div class="flex justify-between items-start gap-2">
                <div class="space-y-1">
                  <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border {{ $soal->jenis === 'pilihan_ganda' ? 'bg-indigo-50 text-indigo-700 border-indigo-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                    {{ $soal->jenis === 'pilihan_ganda' ? 'Pilihan Ganda' : 'Isian Singkat' }}
                  </span>
                  <p class="font-semibold text-slate-900 text-sm">{{ $soal->pertanyaan }}</p>
                </div>
                <form method="POST" action="{{ route('guru.bankSoal.destroy', $soal) }}">
                  @csrf @method('DELETE')
                  <button class="text-xs text-red-600 hover:underline">Hapus</button>
                </form>
              </div>
              @if($soal->jenis === 'pilihan_ganda')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 text-xs text-slate-600">
                  <div class="{{ $soal->kunci_jawaban === 'A' ? 'font-bold text-emerald-700' : '' }}">A. {{ $soal->opsi_a }}</div>
                  <div class="{{ $soal->kunci_jawaban === 'B' ? 'font-bold text-emerald-700' : '' }}">B. {{ $soal->opsi_b }}</div>
                  <div class="{{ $soal->kunci_jawaban === 'C' ? 'font-bold text-emerald-700' : '' }}">C. {{ $soal->opsi_c }}</div>
                  <div class="{{ $soal->kunci_jawaban === 'D' ? 'font-bold text-emerald-700' : '' }}">D. {{ $soal->opsi_d }}</div>
                </div>
              @endif
              <p class="text-xs text-emerald-700">Kunci: <strong>{{ $soal->kunci_jawaban }}</strong></p>
            </div>
          @empty
            <div class="card p-6 border-slate-200 text-sm text-slate-500 text-center">Belum ada soal untuk mapel ini.</div>
          @endforelse
        </div>
      </div>
      <script>
        function toggleOpsi() {
          const jenis = document.getElementById('jenis-soal').value;
          const pg = document.getElementById('opsi-pg');
          const isian = document.getElementById('opsi-isian');
          const kunciIsian = document.getElementById('kunci-isian');
          const kunciPg = document.getElementById('kunci-pg');
          if (jenis === 'pilihan_ganda') {
            pg.classList.remove('hidden');
            isian.classList.add('hidden');
            kunciIsian.removeAttribute('name');
            kunciIsian.required = false;
            kunciIsian.value = '';
            kunciPg.setAttribute('name','kunci_jawaban');
            pg.querySelectorAll('input[type="text"]').forEach(el => el.required = true);
          } else {
            pg.classList.add('hidden');
            isian.classList.remove('hidden');
            kunciPg.setAttribute('name','kunci_jawaban_pg');
            pg.querySelectorAll('input[type="text"]').forEach(el => { el.required = false; el.value = ''; });
            kunciIsian.setAttribute('name','kunci_jawaban');
            kunciIsian.required = true;
          }
        }
        document.addEventListener('DOMContentLoaded', toggleOpsi);
      </script>
    @endif
