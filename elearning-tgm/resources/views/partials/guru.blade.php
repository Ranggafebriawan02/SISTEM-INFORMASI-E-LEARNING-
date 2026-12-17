@php
  $taParam = $selectedTa->id_tahun_ajaran ?? '';
@endphp

<section class="space-y-6">
  <!-- Pilih Tahun Ajaran & Mapel/Kelas yang Diampu -->
  <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-3">
    <div class="min-w-0">
      <h3 class="break-words font-bold text-slate-900 text-base sm:text-lg">Dashboard Guru — {{ $guru->nama_guru }}</h3>
      <p class="text-xs text-slate-500">Kode: {{ $guru->kode_guru }} {{ $guru->tugas_tambahan ? '• ' . $guru->tugas_tambahan : '' }}</p>
    </div>
    <form method="GET" class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap lg:w-auto lg:items-center">
      <input type="hidden" name="tab" value="{{ $tab }}" />
      <select name="id_tahun_ajaran" onchange="this.form.submit()" class="min-h-[40px] w-full text-xs sm:w-auto sm:text-sm border border-slate-300 rounded-xl px-3 py-2 bg-slate-50">
        @foreach($tahunAjaranList as $ta)
          <option value="{{ $ta->id_tahun_ajaran }}" {{ $selectedTa && $selectedTa->id_tahun_ajaran == $ta->id_tahun_ajaran ? 'selected' : '' }}>
            {{ $ta->tahun_ajaran }} ({{ $ta->semester }}) {{ $ta->is_active ? '★' : '' }}
          </option>
        @endforeach
      </select>
      @if($pengampuList->count() > 0)
        <select name="id_pengampu" onchange="this.form.submit()" class="min-h-[40px] w-full text-xs sm:w-auto sm:text-sm border border-slate-300 rounded-xl px-3 py-2 bg-slate-50">
          @foreach($pengampuList as $p)
            <option value="{{ $p->id_pengampu }}" {{ $pengampu && $pengampu->id_pengampu == $p->id_pengampu ? 'selected' : '' }}>
              {{ $p->nama_mapel }} — Kelas {{ $p->nama_kelas }}
            </option>
          @endforeach
        </select>
      @endif
    </form>
  </div>

  @if(!$pengampu)
    <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 text-sm text-amber-800">
      Anda belum memiliki penugasan mata pelajaran/kelas pada periode ini. Hubungi Admin/Guru TIK untuk mapping pengampu.
    </div>
  @else
    <!-- Navigasi Tab Guru (Responsif Mobile & Desktop) -->
    <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible">
      <a href="?tab=dashboard&id_tahun_ajaran={{ $taParam }}&id_pengampu={{ $pengampu->id_pengampu }}" class="flex min-h-[40px] items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap {{ $tab === 'dashboard' ? 'bg-[#0f2b5b] text-white border-b-2 border-amber-400 shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Rekap Nilai & Remedial</a>
      <a href="?tab=materi&id_tahun_ajaran={{ $taParam }}&id_pengampu={{ $pengampu->id_pengampu }}" class="flex min-h-[40px] items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap {{ $tab === 'materi' ? 'bg-[#0f2b5b] text-white border-b-2 border-amber-400 shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Materi & Literasi</a>
      <a href="?tab=tugas&id_tahun_ajaran={{ $taParam }}&id_pengampu={{ $pengampu->id_pengampu }}" class="flex min-h-[40px] items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap {{ $tab === 'tugas' ? 'bg-[#0f2b5b] text-white border-b-2 border-amber-400 shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Tugas & Penilaian</a>
      <a href="?tab=kuis&id_tahun_ajaran={{ $taParam }}&id_pengampu={{ $pengampu->id_pengampu }}" class="flex min-h-[40px] items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap {{ $tab === 'kuis' ? 'bg-[#0f2b5b] text-white border-b-2 border-amber-400 shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Kuis Online</a>
      <a href="?tab=siswa&id_tahun_ajaran={{ $taParam }}&id_pengampu={{ $pengampu->id_pengampu }}" class="flex min-h-[40px] items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap {{ $tab === 'siswa' ? 'bg-[#0f2b5b] text-white border-b-2 border-amber-400 shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Daftar Siswa</a>
    </div>

    @if($tab === 'dashboard')
      <!-- Statistik -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-slate-200">
          <p class="text-xs text-slate-500">Siswa Kelas {{ $pengampu->nama_kelas }}</p>
          <p class="text-lg sm:text-xl font-bold text-slate-800 mt-1">{{ $totalSiswaKelas }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200">
          <p class="text-xs text-slate-500">KKM Aktif</p>
          <p class="text-lg sm:text-xl font-bold text-blue-600 mt-1">{{ $pengampu->kkm }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200">
          <p class="text-xs text-slate-500">Siswa Tuntas</p>
          <p class="text-lg sm:text-xl font-bold text-emerald-600 mt-1">{{ $rekap->where('status_tuntas', 'tuntas')->count() }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200">
          <p class="text-xs text-slate-500">Wajib Remedial</p>
          <p class="text-lg sm:text-xl font-bold text-red-600 mt-1">{{ $rekap->where('status_tuntas', 'wajib_remedial')->count() }}</p>
        </div>
      </div>

      <!-- Tabel Rekap Nilai + KKM Fleksibel + Ekspor -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <h4 class="font-bold text-slate-800 text-sm sm:text-base">Rekap Nilai Otomatis — {{ $pengampu->nama_mapel }} ({{ $pengampu->nama_kelas }})</h4>
          <div class="flex w-full flex-col gap-2 sm:flex-row sm:flex-wrap sm:items-center lg:w-auto">
            <form method="POST" action="{{ route('guru.updateKkm') }}" class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
              @csrf
              <input type="hidden" name="id_pengampu" value="{{ $pengampu->id_pengampu }}" />
              <label class="text-xs font-medium text-slate-600">KKM:</label>
              <input type="number" name="kkm" min="0" max="100" value="{{ $pengampu->kkm }}"
                class="min-h-[36px] w-16 text-center font-bold text-blue-700 bg-slate-50 border border-slate-300 rounded-lg px-2 py-1 text-xs" />
              <button type="submit" class="min-h-[36px] bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 rounded-lg font-medium">Simpan KKM</button>
            </form>
            <a href="{{ route('guru.eksporNilai', ['id_pengampu' => $pengampu->id_pengampu]) }}"
              class="flex min-h-[36px] w-full items-center justify-center rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-emerald-700 sm:w-auto">
              Ekspor CSV
            </a>
          </div>
        </div>

        <!-- Desktop: tabel penuh -->
        <div class="hidden overflow-x-auto lg:block">
          <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
              <tr>
                <th class="px-4 py-3">NIS</th>
                <th class="px-4 py-3">Nama Siswa</th>
                <th class="px-4 py-3 text-center">Tugas</th>
                <th class="px-4 py-3 text-center">Kuis</th>
                <th class="px-4 py-3 text-center">Nilai Akhir</th>
                <th class="px-4 py-3 text-center">Status</th>
                <th class="px-4 py-3">Kirim Remedial</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @forelse($rekap as $r)
                @php
                  $remedialAktif = $remedialList->first(fn ($rem) => $rem->id_rekap == $r->id_rekap && in_array($rem->status, ['ditugaskan', 'dikumpulkan']));
                @endphp
                <tr class="{{ $r->status_tuntas === 'wajib_remedial' ? 'bg-red-50/40' : '' }}">
                  <td class="px-4 py-3">{{ $r->nis }}</td>
                  <td class="px-4 py-3 font-medium">{{ $r->nama_siswa }}</td>
                  <td class="px-4 py-3 text-center">{{ $r->rata_tugas }}</td>
                  <td class="px-4 py-3 text-center">{{ $r->rata_kuis }}</td>
                  <td class="px-4 py-3 text-center font-bold">{{ $r->nilai_akhir }}</td>
                  <td class="px-4 py-3 text-center">
                    @if($r->status_tuntas === 'tuntas')
                      <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">Tuntas</span>
                    @else
                      <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Wajib Remedial</span>
                    @endif
                  </td>
                  <td class="px-4 py-3">
                    @if($r->status_tuntas === 'wajib_remedial')
                      @if($remedialAktif)
                        <span class="text-xs font-semibold text-amber-700">Sedang berjalan ({{ str_replace('_', ' ', $remedialAktif->status) }})</span>
                      @else
                        <form method="POST" action="{{ route('guru.beriRemedial') }}" class="flex gap-1.5">
                          @csrf
                          <input type="hidden" name="id_rekap" value="{{ $r->id_rekap }}" />
                          <input type="text" name="tugas_remedial" placeholder="Instruksi remedial..." required class="text-xs border border-slate-300 rounded-lg px-2 py-1 w-36 sm:w-44" />
                          <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs px-2.5 py-1 rounded-lg">Kirim</button>
                        </form>
                      @endif
                    @else
                      <span class="text-xs text-slate-400">-</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="px-4 py-4 text-center text-slate-400">Belum ada siswa di kelas ini.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Mobile/Tablet: kartu -->
        <div class="space-y-3 p-3 lg:hidden">
          @forelse($rekap as $r)
            @php
              $remedialAktif = $remedialList->first(fn ($rem) => $rem->id_rekap == $r->id_rekap && in_array($rem->status, ['ditugaskan', 'dikumpulkan']));
            @endphp
            <article class="rounded-xl border p-4 {{ $r->status_tuntas === 'wajib_remedial' ? 'border-red-200 bg-red-50/30' : 'border-slate-200' }}">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <p class="truncate font-semibold text-slate-800">{{ $r->nama_siswa }}</p>
                  <p class="text-xs text-slate-500">NIS {{ $r->nis }}</p>
                </div>
                @if($r->status_tuntas === 'tuntas')
                  <span class="shrink-0 px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">Tuntas</span>
                @else
                  <span class="shrink-0 px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Wajib Remedial</span>
                @endif
              </div>

              <dl class="mt-3 grid grid-cols-3 gap-2 text-center">
                <div class="rounded-xl bg-slate-50 px-2 py-2">
                  <dt class="text-[11px] text-slate-500">Tugas</dt>
                  <dd class="text-sm font-semibold text-slate-800">{{ $r->rata_tugas }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 px-2 py-2">
                  <dt class="text-[11px] text-slate-500">Kuis</dt>
                  <dd class="text-sm font-semibold text-slate-800">{{ $r->rata_kuis }}</dd>
                </div>
                <div class="rounded-xl px-2 py-2 {{ $r->status_tuntas === 'tuntas' ? 'bg-slate-50' : 'bg-red-50' }}">
                  <dt class="text-[11px] {{ $r->status_tuntas === 'tuntas' ? 'text-slate-500' : 'text-red-600' }}">Nilai Akhir</dt>
                  <dd class="text-sm font-bold {{ $r->status_tuntas === 'tuntas' ? 'text-slate-800' : 'text-red-600' }}">{{ $r->nilai_akhir }}</dd>
                </div>
              </dl>

              @if($r->status_tuntas === 'wajib_remedial')
                @if($remedialAktif)
                  <p class="mt-3 text-xs font-semibold text-amber-700">Remedial sedang berjalan ({{ str_replace('_', ' ', $remedialAktif->status) }})</p>
                @else
                  <form method="POST" action="{{ route('guru.beriRemedial') }}" class="mt-3 flex flex-col gap-2 sm:flex-row">
                    @csrf
                    <input type="hidden" name="id_rekap" value="{{ $r->id_rekap }}" />
                    <input type="text" name="tugas_remedial" placeholder="Instruksi remedial..." required class="min-h-[40px] flex-1 text-xs border border-slate-300 rounded-lg px-2 py-1" />
                    <button type="submit" class="min-h-[40px] bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1 rounded-lg font-medium">Beri Remedial</button>
                  </form>
                @endif
              @endif
            </article>
          @empty
            <p class="px-4 py-6 text-center text-xs text-slate-400">Belum ada siswa di kelas ini.</p>
          @endforelse
        </div>
      </div>

      <!-- Daftar Remedial Masuk -->
      <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-3">
        <h4 class="font-bold text-slate-800 text-sm sm:text-base">Pemantauan & Penilaian Remedial</h4>
        @forelse($remedialList as $rem)
          <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="text-xs space-y-1">
              <p class="font-bold text-slate-800">{{ $rem->nama_siswa }} ({{ $rem->nis }}) • Nilai Awal: {{ $rem->nilai_akhir }}</p>
              <p class="text-slate-600 whitespace-pre-line">{{ $rem->tugas_remedial }}</p>
              <p>
                Status: <strong class="uppercase text-blue-700">{{ $rem->status }}</strong>
                @if($rem->file_jawaban)
                  • <a href="{{ route('unduh.file', ['tipe' => 'remedial', 'id' => $rem->id_remedial]) }}" class="text-blue-700 font-semibold underline">Unduh file jawaban</a>
                @endif
              </p>
            </div>
            @if(in_array($rem->status, ['dikumpulkan', 'selesai'], true))
              <form method="POST" action="{{ route('guru.nilaiRemedial') }}" class="flex w-full items-center gap-2 sm:w-auto">
                @csrf
                <input type="hidden" name="id_remedial" value="{{ $rem->id_remedial }}" />
                <input type="number" name="nilai_remedial" min="0" max="100" step="0.01" value="{{ $rem->nilai_remedial }}" placeholder="Nilai" required class="min-h-[40px] w-20 flex-1 text-xs border border-slate-300 rounded-lg px-2 py-1.5 sm:flex-none" />
                <button type="submit" class="min-h-[40px] bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-1.5 rounded-lg font-semibold">Simpan Nilai</button>
              </form>
            @else
              <span class="text-xs text-slate-500 italic">Menunggu siswa mengumpulkan…</span>
            @endif
          </div>
        @empty
          <p class="text-xs text-slate-500">Belum ada data remedial.</p>
        @endforelse
      </div>

    @elseif($tab === 'materi')
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <form method="POST" action="{{ route('guru.tambahMateri') }}" enctype="multipart/form-data" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3 h-fit">
          @csrf
          <input type="hidden" name="id_pengampu" value="{{ $pengampu->id_pengampu }}" />
          <h4 class="font-bold text-slate-800">Tambah Materi Baru</h4>
          <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Judul Materi" required class="w-full text-sm border border-slate-300 rounded-xl px-3 py-2" />
          <textarea name="file_atau_teks" rows="4" placeholder="Isi materi / ringkasan bacaan (opsional jika melampirkan file)..."
            class="w-full text-sm border border-slate-300 rounded-xl px-3 py-2">{{ old('file_atau_teks') }}</textarea>
          <div>
            <label class="block text-xs font-medium text-slate-600 mb-1">Lampiran File (opsional, maks. 10 MB)</label>
            <input type="file" name="file_materi" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png"
              class="w-full text-xs border border-slate-300 rounded-xl p-2 bg-slate-50" />
          </div>
          <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm py-2.5 rounded-xl font-semibold">Terbitkan Materi</button>
        </form>

        <div class="lg:col-span-2 space-y-3">
          <h4 class="font-bold text-slate-800">Daftar Materi & Progres Literasi Siswa</h4>
          @forelse($materis as $m)
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-2">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <h5 class="font-bold text-slate-900 text-sm">{{ $m->judul }}</h5>
                <span class="text-xs font-semibold px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full">
                  Dibaca: {{ $m->jumlah_dibaca }} / {{ $totalSiswaKelas }} siswa
                </span>
              </div>
              @if($m->file_atau_teks)
                <p class="text-xs sm:text-sm text-slate-600 whitespace-pre-line">{{ $m->file_atau_teks }}</p>
              @endif
              <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                @if($m->file_path)
                  <a href="{{ route('unduh.file', ['tipe' => 'materi', 'id' => $m->id_materi]) }}" class="text-xs font-semibold text-blue-700 underline">📎 Unduh lampiran</a>
                @else
                  <span class="text-[11px] text-slate-400">Diunggah {{ \Carbon\Carbon::parse($m->tanggal_upload)->format('d/m/Y H:i') }}</span>
                @endif
                <form method="POST" action="{{ route('guru.hapusMateri') }}" onsubmit="return confirm('Hapus materi ini beserta progres bacanya?')">
                  @csrf
                  <input type="hidden" name="id_materi" value="{{ $m->id_materi }}" />
                  <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                </form>
              </div>
            </div>
          @empty
            <p class="text-xs text-slate-500">Belum ada materi untuk mapel ini.</p>
          @endforelse
        </div>
      </div>

    @elseif($tab === 'tugas')
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="space-y-6">
          <form method="POST" action="{{ route('guru.tambahTugas') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3 h-fit">
            @csrf
            <input type="hidden" name="id_pengampu" value="{{ $pengampu->id_pengampu }}" />
            <h4 class="font-bold text-slate-800">Buat Tugas Baru</h4>
            <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Judul Tugas" required class="w-full text-sm border border-slate-300 rounded-xl px-3 py-2" />
            <textarea name="deskripsi" rows="3" placeholder="Deskripsi / instruksi tugas" class="w-full text-sm border border-slate-300 rounded-xl px-3 py-2">{{ old('deskripsi') }}</textarea>
            <label class="block text-xs text-slate-600">Deadline:</label>
            <input type="datetime-local" name="deadline" required class="w-full text-sm border border-slate-300 rounded-xl px-3 py-2" />
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm py-2.5 rounded-xl font-semibold">Buat Tugas</button>
          </form>

          <form method="POST" action="{{ route('guru.tambahSoalTugas') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3 h-fit">
            @csrf
            <h4 class="font-bold text-slate-800">Isi Soal Tugas</h4>
            @if($tugasList->isEmpty())
              <p class="text-xs text-slate-500">Buat tugas terlebih dahulu sebelum mengisi soal.</p>
            @else
              <select name="id_tugas" required class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 bg-slate-50">
                @foreach($tugasList as $t)
                  <option value="{{ $t->id_tugas }}" {{ old('id_tugas') == $t->id_tugas ? 'selected' : '' }}>{{ $t->judul }}</option>
                @endforeach
              </select>
              <textarea name="pertanyaan" rows="3" placeholder="Tulis pertanyaan / soal tugas..." required class="w-full text-sm border border-slate-300 rounded-xl px-3 py-2">{{ old('pertanyaan') }}</textarea>
              <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm py-2.5 rounded-xl font-semibold">Tambah Soal</button>
              <p class="text-[11px] text-slate-400">Tambahkan soal satu per satu. Soal akan tampil bernomor pada halaman siswa.</p>
            @endif
          </form>

          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h4 class="font-bold text-slate-800 text-sm">Daftar Tugas</h4>
            @forelse($tugasList as $t)
              <div class="text-xs border-b border-slate-100 last:border-0 pb-2 last:pb-0 space-y-1">
                <div class="flex items-start justify-between gap-2">
                  <div class="min-w-0">
                    <p class="font-semibold text-slate-800 truncate">{{ $t->judul }}</p>
                    <p class="text-slate-500">Deadline {{ \Carbon\Carbon::parse($t->deadline)->format('d/m/Y H:i') }} • {{ $t->jumlah_kumpul }} pengumpulan • {{ $t->soal->count() }} soal</p>
                  </div>
                  <form method="POST" action="{{ route('guru.hapusTugas') }}" onsubmit="return confirm('Hapus tugas ini beserta seluruh pengumpulan siswanya?')">
                    @csrf
                    <input type="hidden" name="id_tugas" value="{{ $t->id_tugas }}" />
                    <button type="submit" class="text-red-600 font-semibold hover:underline">Hapus</button>
                  </form>
                </div>
                @if($t->soal->count() > 0)
                  <ol class="list-decimal list-inside space-y-1 pl-1 text-slate-600">
                    @foreach($t->soal as $s)
                      <li class="flex items-start justify-between gap-2">
                        <span class="whitespace-pre-line">{{ $s->pertanyaan }}</span>
                        <form method="POST" action="{{ route('guru.hapusSoalTugas') }}" onsubmit="return confirm('Hapus soal ini?')">
                          @csrf
                          <input type="hidden" name="id_soal_tugas" value="{{ $s->id_soal_tugas }}" />
                          <button type="submit" class="shrink-0 text-red-600 font-semibold hover:underline">Hapus</button>
                        </form>
                      </li>
                    @endforeach
                  </ol>
                @else
                  <p class="text-slate-400">Belum ada soal.</p>
                @endif
              </div>
            @empty
              <p class="text-xs text-slate-500">Belum ada tugas.</p>
            @endforelse
          </div>
        </div>

        <div class="lg:col-span-2 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
          <h4 class="font-bold text-slate-800">Pengumpulan & Penilaian Tugas Siswa</h4>
          <div class="space-y-2">
            @forelse($pengumpulanList as $pt)
              <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                <div class="min-w-0">
                  <p class="font-bold text-slate-800">{{ $pt->nama_siswa }} ({{ $pt->nis }}) — {{ $pt->judul_tugas }}</p>
                  <p class="text-slate-500">
                    Status: {{ strtoupper($pt->status) }} • Dikumpul {{ \Carbon\Carbon::parse($pt->tanggal_kumpul)->format('d/m/Y H:i') }}
                  </p>
                  @if($pt->file_jawaban)
                    <a href="{{ route('unduh.file', ['tipe' => 'tugas', 'id' => $pt->id_pengumpulan]) }}" class="text-blue-700 font-semibold underline">Unduh file jawaban</a>
                  @endif
                </div>
                <form method="POST" action="{{ route('guru.nilaiTugas') }}" class="flex w-full items-center gap-2 sm:w-auto">
                  @csrf
                  <input type="hidden" name="id_pengumpulan" value="{{ $pt->id_pengumpulan }}" />
                  <input type="number" name="nilai" min="0" max="100" step="0.01" value="{{ $pt->nilai }}" placeholder="0-100" required class="min-h-[40px] w-20 flex-1 border border-slate-300 rounded-lg px-2 py-1 sm:flex-none" />
                  <button type="submit" class="min-h-[40px] bg-blue-600 text-white px-3 py-1 rounded-lg font-semibold">Simpan</button>
                </form>
              </div>
            @empty
              <p class="text-xs text-slate-500">Belum ada pengumpulan tugas.</p>
            @endforelse
          </div>
        </div>
      </div>

    @elseif($tab === 'kuis')
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <form method="POST" action="{{ route('guru.tambahKuis') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2.5 h-fit">
          @csrf
          <input type="hidden" name="id_pengampu" value="{{ $pengampu->id_pengampu }}" />
          <h4 class="font-bold text-slate-800">Buat Kuis / Tambah Soal</h4>
          <select name="id_kuis" class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2 bg-slate-50">
            <option value="">— Buat kuis baru —</option>
            @foreach($kuisList as $k)
              <option value="{{ $k->id_kuis }}" {{ old('id_kuis') == $k->id_kuis ? 'selected' : '' }}>Tambah soal ke: {{ $k->judul }}</option>
            @endforeach
          </select>
          <input type="text" name="judul" value="{{ old('judul') }}" placeholder="Judul Kuis (wajib jika kuis baru)" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2" />
          <textarea name="pertanyaan" rows="2" placeholder="Pertanyaan soal..." required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2">{{ old('pertanyaan') }}</textarea>
          <input type="text" name="opsi_a" value="{{ old('opsi_a') }}" placeholder="Opsi A" required class="w-full text-xs border border-slate-300 rounded-xl px-3 py-1.5" />
          <input type="text" name="opsi_b" value="{{ old('opsi_b') }}" placeholder="Opsi B" required class="w-full text-xs border border-slate-300 rounded-xl px-3 py-1.5" />
          <input type="text" name="opsi_c" value="{{ old('opsi_c') }}" placeholder="Opsi C" required class="w-full text-xs border border-slate-300 rounded-xl px-3 py-1.5" />
          <input type="text" name="opsi_d" value="{{ old('opsi_d') }}" placeholder="Opsi D" required class="w-full text-xs border border-slate-300 rounded-xl px-3 py-1.5" />
          <select name="kunci_jawaban" class="w-full text-xs border border-slate-300 rounded-xl px-3 py-2">
            <option value="A">Kunci: A</option>
            <option value="B">Kunci: B</option>
            <option value="C">Kunci: C</option>
            <option value="D">Kunci: D</option>
          </select>
          <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm py-2.5 rounded-xl font-semibold">Simpan Soal</button>
        </form>

        <div class="lg:col-span-2 space-y-3">
          <h4 class="font-bold text-slate-800">Daftar Kuis & Skor Otomatis Siswa</h4>
          @forelse($kuisList as $k)
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-2">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <h5 class="font-bold text-slate-900 text-sm">{{ $k->judul }}</h5>
                <div class="flex items-center gap-3">
                  <span class="text-xs text-slate-500">{{ $k->jumlah_soal }} Soal</span>
                  <form method="POST" action="{{ route('guru.hapusKuis') }}" onsubmit="return confirm('Hapus kuis ini beserta soal dan hasil siswa?')">
                    @csrf
                    <input type="hidden" name="id_kuis" value="{{ $k->id_kuis }}" />
                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                  </form>
                </div>
              </div>
              <div class="text-xs space-y-1">
                @forelse($k->hasil as $h)
                  <div class="flex flex-wrap items-center justify-between gap-1 bg-slate-50 px-3 py-1.5 rounded-lg">
                    <span>{{ $h->nama_siswa }} ({{ $h->nis }})</span>
                    <strong class="text-blue-700">Skor: {{ $h->skor_otomatis }}</strong>
                  </div>
                @empty
                  <p class="text-slate-400">Belum ada siswa yang mengerjakan.</p>
                @endforelse
              </div>
            </div>
          @empty
            <p class="text-xs text-slate-500">Belum ada kuis untuk mapel ini.</p>
          @endforelse
        </div>
      </div>

    @elseif($tab === 'siswa')
      <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-4 border-b border-slate-200">
          <h4 class="font-bold text-slate-800 text-sm sm:text-base">Daftar Siswa — Kelas {{ $pengampu->nama_kelas }}</h4>
          <p class="text-xs text-slate-500 mt-0.5">{{ $siswaKelas->count() }} siswa • Mata pelajaran {{ $pengampu->nama_mapel }}</p>
        </div>

        <!-- Desktop: tabel penuh -->
        <div class="hidden overflow-x-auto lg:block">
          <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
              <tr>
                <th class="px-4 py-3">No</th>
                <th class="px-4 py-3">NIS</th>
                <th class="px-4 py-3">Nama Siswa</th>
                <th class="px-4 py-3 text-center">Rata Tugas</th>
                <th class="px-4 py-3 text-center">Rata Kuis</th>
                <th class="px-4 py-3 text-center">Nilai Akhir</th>
                <th class="px-4 py-3 text-center">Status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              @forelse($siswaKelas as $idx => $s)
                <tr class="{{ $s->status_tuntas === 'wajib_remedial' ? 'bg-red-50/40' : '' }}">
                  <td class="px-4 py-3 text-slate-500">{{ $idx + 1 }}</td>
                  <td class="px-4 py-3">{{ $s->nis }}</td>
                  <td class="px-4 py-3 font-medium">{{ $s->nama_siswa }}</td>
                  <td class="px-4 py-3 text-center">{{ $s->rata_tugas ?? '-' }}</td>
                  <td class="px-4 py-3 text-center">{{ $s->rata_kuis ?? '-' }}</td>
                  <td class="px-4 py-3 text-center font-bold">{{ $s->nilai_akhir ?? '-' }}</td>
                  <td class="px-4 py-3 text-center">
                    @if($s->status_tuntas === 'tuntas')
                      <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">Tuntas</span>
                    @elseif($s->status_tuntas === 'wajib_remedial')
                      <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Wajib Remedial</span>
                    @else
                      <span class="px-2.5 py-1 bg-slate-100 text-slate-500 rounded-full text-xs font-semibold">Belum ada nilai</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="7" class="px-4 py-4 text-center text-slate-400">Belum ada siswa di kelas ini.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <!-- Mobile/Tablet: kartu -->
        <div class="space-y-3 p-3 lg:hidden">
          @forelse($siswaKelas as $s)
            <article class="rounded-xl border p-4 {{ $s->status_tuntas === 'wajib_remedial' ? 'border-red-200 bg-red-50/30' : 'border-slate-200' }}">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <p class="truncate font-semibold text-slate-800">{{ $s->nama_siswa }}</p>
                  <p class="text-xs text-slate-500">NIS {{ $s->nis }}</p>
                </div>
                @if($s->status_tuntas === 'tuntas')
                  <span class="shrink-0 px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">Tuntas</span>
                @elseif($s->status_tuntas === 'wajib_remedial')
                  <span class="shrink-0 px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Wajib Remedial</span>
                @else
                  <span class="shrink-0 px-2.5 py-1 bg-slate-100 text-slate-500 rounded-full text-xs font-semibold">Belum ada nilai</span>
                @endif
              </div>
              <dl class="mt-3 grid grid-cols-3 gap-2 text-center">
                <div class="rounded-xl bg-slate-50 px-2 py-2">
                  <dt class="text-[11px] text-slate-500">Tugas</dt>
                  <dd class="text-sm font-semibold text-slate-800">{{ $s->rata_tugas ?? '-' }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 px-2 py-2">
                  <dt class="text-[11px] text-slate-500">Kuis</dt>
                  <dd class="text-sm font-semibold text-slate-800">{{ $s->rata_kuis ?? '-' }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 px-2 py-2">
                  <dt class="text-[11px] text-slate-500">Nilai Akhir</dt>
                  <dd class="text-sm font-bold text-slate-800">{{ $s->nilai_akhir ?? '-' }}</dd>
                </div>
              </dl>
            </article>
          @empty
            <p class="px-4 py-6 text-center text-xs text-slate-400">Belum ada siswa di kelas ini.</p>
          @endforelse
        </div>
      </div>
    @endif
  @endif
</section>
