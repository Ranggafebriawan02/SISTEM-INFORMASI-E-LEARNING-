@php
  $taParam = $selectedTa->id_tahun_ajaran ?? '';
  $filterParam = $filterPengampu ? '&id_pengampu=' . $filterPengampu->id_pengampu : '';
  $tabUrl = fn ($t, $withFilter = true) => '?tab=' . $t . '&id_tahun_ajaran=' . $taParam . ($withFilter ? $filterParam : '');
@endphp

<section class="space-y-6">
  <!-- Pilih Tahun Ajaran & Semester (Ganjil/Genap) -->
  <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
      <h3 class="font-bold text-slate-800 text-sm sm:text-base">Periode Akademik: {{ $selectedTa ? $selectedTa->tahun_ajaran . ' • Semester ' . $selectedTa->semester : '-' }}</h3>
      <p class="text-xs text-slate-500">Pilih tahun ajaran dan semester untuk melihat materi, tugas, dan nilai.</p>
    </div>
    <form method="GET" class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:items-center">
      <input type="hidden" name="tab" value="{{ $tab }}" />
      @if($filterPengampu)
        <input type="hidden" name="id_pengampu" value="{{ $filterPengampu->id_pengampu }}" />
      @endif
      <select name="id_tahun_ajaran" onchange="this.form.submit()" class="min-h-[40px] w-full text-xs sm:w-auto sm:text-sm border border-slate-300 rounded-xl px-3 py-2 bg-slate-50">
        @foreach($tahunAjaranList as $ta)
          <option value="{{ $ta->id_tahun_ajaran }}" {{ $selectedTa && $selectedTa->id_tahun_ajaran == $ta->id_tahun_ajaran ? 'selected' : '' }}>
            {{ $ta->tahun_ajaran }} — Semester {{ $ta->semester }} {{ $ta->is_active ? '(Aktif)' : '' }}
          </option>
        @endforeach
      </select>
    </form>
  </div>

  <!-- Navigasi Tab Mobile-First Siswa -->
  <div class="no-scrollbar flex gap-2 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible">
    <a href="{{ $tabUrl('dashboard', false) }}" class="flex min-h-[40px] items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap {{ $tab === 'dashboard' ? 'bg-[#0f2b5b] text-white border-b-2 border-amber-400 shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Beranda & Mapel</a>
    <a href="{{ $tabUrl('materi') }}" class="flex min-h-[40px] items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap {{ $tab === 'materi' ? 'bg-[#0f2b5b] text-white border-b-2 border-amber-400 shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Materi & Literasi</a>
    <a href="{{ $tabUrl('tugas') }}" class="flex min-h-[40px] items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap {{ $tab === 'tugas' ? 'bg-[#0f2b5b] text-white border-b-2 border-amber-400 shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Tugas</a>
    <a href="{{ $tabUrl('kuis') }}" class="flex min-h-[40px] items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap {{ $tab === 'kuis' ? 'bg-[#0f2b5b] text-white border-b-2 border-amber-400 shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Kuis Online</a>
    <a href="{{ $tabUrl('nilai', false) }}" class="flex min-h-[40px] items-center px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold whitespace-nowrap {{ $tab === 'nilai' ? 'bg-[#0f2b5b] text-white border-b-2 border-amber-400 shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50' }}">Nilai & Remedial</a>
  </div>

  @if($filterPengampu && in_array($tab, ['materi', 'tugas', 'kuis']))
    <div class="bg-blue-50 border border-blue-200 rounded-2xl p-3 flex flex-wrap items-center justify-between gap-2 text-xs text-blue-800">
      <span>Menampilkan data untuk mapel: <strong>{{ $filterPengampu->nama_mapel }}</strong> ({{ $filterPengampu->nama_guru }})</span>
      <a href="{{ $tabUrl($tab, false) }}" class="font-semibold underline">Tampilkan semua mapel</a>
    </div>
  @endif

  @if($tab === 'dashboard')
    @foreach($remedials->where('status', '!=', 'selesai') as $rem)
      <div class="bg-amber-50 border border-amber-300 rounded-2xl p-4 flex items-start gap-3">
        <span class="text-amber-600 text-xl">⚠️</span>
        <div>
          <h3 class="font-semibold text-amber-900 text-sm">Pengingat Remedial — {{ $rem->nama_mapel }}</h3>
          <p class="text-xs sm:text-sm text-amber-800 mt-0.5">
            Nilai Anda: <strong>{{ $rem->nilai_akhir }}</strong> (KKM: {{ $rem->kkm }}). Status: <strong>{{ strtoupper($rem->status) }}</strong>.
          </p>
          <a href="{{ $tabUrl('nilai', false) }}" class="inline-block mt-2 text-xs font-semibold text-amber-900 underline">Kerjakan Remedial →</a>
        </div>
      </div>
    @endforeach

    <div>
      <h3 class="font-bold text-slate-800 text-base sm:text-lg mb-3">Mata Pelajaran Kelas {{ $siswa->nama_kelas }}</h3>
      @if($mapels->isEmpty())
        <p class="text-sm text-slate-500">Belum ada mata pelajaran yang diampu untuk kelas Anda pada periode ini.</p>
      @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          @foreach($mapels as $m)
            <div class="flex h-full flex-col bg-white rounded-2xl p-4 shadow-sm border border-slate-200 hover:border-blue-400 transition">
              <div class="flex justify-between items-start gap-2">
                <span class="max-w-[65%] truncate text-xs font-semibold px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full">{{ $m->nama_mapel }}</span>
                <span class="shrink-0 text-xs text-slate-400">Kode: {{ $m->kode_guru }}</span>
              </div>
              <h4 class="font-bold text-slate-800 mt-3">{{ $m->nama_guru }}</h4>
              <p class="text-xs text-slate-500 mt-1">KKM: {{ $m->kkm }}</p>
              <div class="mt-4 flex flex-wrap gap-2 pt-1">
                <a href="?tab=materi&id_tahun_ajaran={{ $taParam }}&id_pengampu={{ $m->id_pengampu }}" class="flex min-h-[40px] flex-1 basis-20 items-center justify-center rounded-lg bg-slate-100 px-2 py-2 text-center text-xs font-medium hover:bg-slate-200">Materi</a>
                <a href="?tab=tugas&id_tahun_ajaran={{ $taParam }}&id_pengampu={{ $m->id_pengampu }}" class="flex min-h-[40px] flex-1 basis-20 items-center justify-center rounded-lg bg-blue-600 px-2 py-2 text-center text-xs font-medium text-white hover:bg-blue-700">Tugas</a>
                <a href="?tab=kuis&id_tahun_ajaran={{ $taParam }}&id_pengampu={{ $m->id_pengampu }}" class="flex min-h-[40px] flex-1 basis-20 items-center justify-center rounded-lg bg-emerald-600 px-2 py-2 text-center text-xs font-medium text-white hover:bg-emerald-700">Kuis</a>
              </div>
            </div>
          @endforeach
        </div>
      @endif
    </div>

  @elseif($tab === 'materi')
    <h3 class="font-bold text-slate-800 text-lg">Materi Pembelajaran & Pelacakan Literasi</h3>
    <div class="space-y-4">
      @forelse($materis as $m)
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-3">
          <div class="flex flex-wrap justify-between items-center gap-2">
            <span class="text-xs font-semibold px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full">{{ $m->nama_mapel }}</span>
            @if($m->status_baca === 'sudah')
              <span class="text-xs font-semibold px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full">✓ Sudah Dibaca</span>
            @else
              <span class="text-xs font-semibold px-2.5 py-1 bg-slate-100 text-slate-600 rounded-full">Belum Dibaca</span>
            @endif
          </div>
          <h4 class="font-bold text-slate-900">{{ $m->judul }}</h4>
          @if($m->file_atau_teks)
            <p class="text-sm text-slate-600 whitespace-pre-line">{{ $m->file_atau_teks }}</p>
          @endif
          @if($m->file_path)
            <a href="{{ route('unduh.file', ['tipe' => 'materi', 'id' => $m->id_materi]) }}"
              class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-xl px-3 py-2 hover:bg-blue-100">
              📎 Unduh Lampiran Materi
            </a>
          @endif
          <p class="text-[11px] text-slate-400">Diunggah: {{ \Carbon\Carbon::parse($m->tanggal_upload)->format('d/m/Y H:i') }}</p>
          @if($m->status_baca !== 'sudah')
            <form method="POST" action="{{ route('siswa.bacaMateri') }}">
              @csrf
              <input type="hidden" name="id_materi" value="{{ $m->id_materi }}" />
              <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-4 py-2 rounded-xl font-semibold">
                Tandai Sudah Dibaca
              </button>
            </form>
          @endif
        </div>
      @empty
        <p class="text-sm text-slate-500">Belum ada materi.</p>
      @endforelse
    </div>

  @elseif($tab === 'tugas')
    <h3 class="font-bold text-slate-800 text-lg">Daftar Tugas & Pengumpulan</h3>
    <div class="space-y-4">
      @forelse($tugasList as $t)
        @php
          $deadline = \Carbon\Carbon::parse($t->deadline);
          $lewat = now()->greaterThan($deadline);
        @endphp
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-3">
          <div class="flex flex-wrap justify-between items-center gap-2">
            <span class="text-xs font-semibold px-2.5 py-1 bg-blue-100 text-blue-700 rounded-full">{{ $t->nama_mapel }}</span>
            <span class="text-xs {{ $lewat ? 'text-red-600 font-semibold' : 'text-slate-500' }}">
              Deadline: {{ $deadline->format('d/m/Y H:i') }} {{ $lewat ? '(Sudah lewat)' : '' }}
            </span>
          </div>
          <h4 class="font-bold text-slate-900">{{ $t->judul }}</h4>
          <p class="text-sm text-slate-600 whitespace-pre-line">{{ $t->deskripsi }}</p>

          @if($t->soal->count() > 0)
            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5 space-y-2">
              <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Soal Tugas</p>
              <ol class="list-decimal list-inside space-y-1.5 text-sm text-slate-700">
                @foreach($t->soal as $s)
                  <li class="whitespace-pre-line">{{ $s->pertanyaan }}</li>
                @endforeach
              </ol>
            </div>
          @endif

          @if($t->status_kumpul)
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs flex flex-wrap justify-between items-center gap-2">
              <span class="flex flex-wrap items-center gap-2">
                Status: <strong class="uppercase text-blue-700">{{ $t->status_kumpul }}</strong>
                @if($t->file_jawaban)
                  <a href="{{ route('unduh.file', ['tipe' => 'tugas', 'id' => $t->id_pengumpulan]) }}" class="text-blue-700 font-semibold underline">Lihat file jawaban</a>
                @endif
              </span>
              <span>Nilai: <strong class="text-emerald-700">{{ $t->nilai ?? 'Menunggu dinilai' }}</strong></span>
            </div>
          @endif

          @if($t->nilai !== null)
            <p class="text-xs text-emerald-700 font-medium">Tugas sudah dinilai guru. Jawaban tidak dapat diunggah ulang.</p>
          @else
            <form method="POST" action="{{ route('siswa.kumpulTugas') }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2 pt-1">
              @csrf
              <input type="hidden" name="id_tugas" value="{{ $t->id_tugas }}" />
              <input type="file" name="file_jawaban" required accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.zip"
                class="text-xs border border-slate-300 rounded-xl p-2 flex-1 bg-slate-50" />
              <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-4 py-2 rounded-xl font-semibold">
                {{ $t->status_kumpul ? 'Unggah Ulang Jawaban' : 'Kirim Jawaban' }}
              </button>
            </form>
            <p class="text-[11px] text-slate-400">Format: PDF, DOC/DOCX, PPT/PPTX, XLS/XLSX, JPG/PNG, ZIP. Maksimal 5 MB.</p>
          @endif
        </div>
      @empty
        <p class="text-sm text-slate-500">Belum ada tugas.</p>
      @endforelse
    </div>

  @elseif($tab === 'kuis')
    <h3 class="font-bold text-slate-800 text-lg">Kuis Online (Penilaian Otomatis)</h3>
    <div class="space-y-4">
      @forelse($kuisList as $k)
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm space-y-4">
          <div class="flex flex-wrap justify-between items-start gap-2">
            <div>
              <span class="text-xs font-semibold px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full">{{ $k->nama_mapel }}</span>
              <h4 class="font-bold text-slate-900 mt-2">{{ $k->judul }}</h4>
              <p class="text-xs text-slate-500 mt-0.5">{{ $k->soal->count() }} soal pilihan ganda</p>
            </div>
            @if($k->skor_otomatis !== null)
              <div class="px-3 py-1.5 bg-blue-50 border border-blue-200 rounded-xl text-xs font-bold text-blue-700">
                Skor Anda: {{ $k->skor_otomatis }}
              </div>
            @endif
          </div>

          @if($k->skor_otomatis !== null)
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800">
              ✓ Kuis ini sudah Anda kerjakan pada {{ $k->tanggal_selesai ? \Carbon\Carbon::parse($k->tanggal_selesai)->format('d/m/Y H:i') : '-' }}. Kuis hanya dapat dikerjakan satu kali.
            </div>
          @elseif($k->soal->isEmpty())
            <p class="text-xs text-slate-500">Kuis ini belum memiliki soal.</p>
          @else
            <form method="POST" action="{{ route('siswa.submitKuis') }}" class="space-y-4">
              @csrf
              <input type="hidden" name="id_kuis" value="{{ $k->id_kuis }}" />
              @foreach($k->soal as $idx => $s)
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                  <p class="text-sm font-medium text-slate-800">{{ $idx + 1 }}. {{ $s->pertanyaan }}</p>
                  <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                    @foreach(['A' => $s->opsi_a, 'B' => $s->opsi_b, 'C' => $s->opsi_c, 'D' => $s->opsi_d] as $opt => $label)
                      <label class="flex items-center gap-2 p-2 rounded-lg bg-white border border-slate-200 cursor-pointer hover:border-blue-400">
                        <input type="radio" name="jawaban[{{ $s->id_soal }}]" value="{{ $opt }}" required />
                        <span><strong>{{ $opt }}.</strong> {{ $label }}</span>
                      </label>
                    @endforeach
                  </div>
                </div>
              @endforeach
              <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm px-5 py-2.5 rounded-xl font-semibold">
                Kirim Jawaban Kuis
              </button>
              <p class="text-[11px] text-slate-400">Perhatian: jawaban hanya dapat dikirim satu kali dan langsung dinilai otomatis.</p>
            </form>
          @endif
        </div>
      @empty
        <p class="text-sm text-slate-500">Belum ada kuis aktif.</p>
      @endforelse
    </div>

  @elseif($tab === 'nilai')
    <h3 class="font-bold text-slate-800 text-lg">Rekap Nilai & Tugas Remedial</h3>
    <!-- Desktop: tabel penuh -->
    <div class="hidden lg:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600">
          <tr>
            <th class="px-4 py-3">Mata Pelajaran</th>
            <th class="px-4 py-3 text-center">Tugas</th>
            <th class="px-4 py-3 text-center">Kuis</th>
            <th class="px-4 py-3 text-center">Nilai Akhir</th>
            <th class="px-4 py-3 text-center">KKM</th>
            <th class="px-4 py-3 text-center">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($rekapList as $r)
            <tr>
              <td class="px-4 py-3 font-medium">{{ $r->nama_mapel }}</td>
              <td class="px-4 py-3 text-center">{{ $r->rata_tugas }}</td>
              <td class="px-4 py-3 text-center">{{ $r->rata_kuis }}</td>
              <td class="px-4 py-3 text-center font-bold">{{ $r->nilai_akhir }}</td>
              <td class="px-4 py-3 text-center">{{ $r->kkm }}</td>
              <td class="px-4 py-3 text-center">
                @if($r->status_tuntas === 'tuntas')
                  <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">Tuntas</span>
                @else
                  <span class="px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Wajib Remedial</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="px-4 py-4 text-center text-slate-400">Belum ada rekap nilai.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Mobile/Tablet: kartu -->
    <div class="space-y-3 lg:hidden">
      @forelse($rekapList as $r)
        <article class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
          <div class="flex items-start justify-between gap-3">
            <h4 class="min-w-0 font-bold text-slate-800">{{ $r->nama_mapel }}</h4>
            @if($r->status_tuntas === 'tuntas')
              <span class="shrink-0 px-2.5 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold">Tuntas</span>
            @else
              <span class="shrink-0 px-2.5 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Wajib Remedial</span>
            @endif
          </div>
          <dl class="mt-3 grid grid-cols-4 gap-2 text-center">
            <div class="rounded-xl bg-slate-50 px-1 py-2">
              <dt class="text-[11px] text-slate-500">Tugas</dt>
              <dd class="text-sm font-semibold text-slate-800">{{ $r->rata_tugas }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 px-1 py-2">
              <dt class="text-[11px] text-slate-500">Kuis</dt>
              <dd class="text-sm font-semibold text-slate-800">{{ $r->rata_kuis }}</dd>
            </div>
            <div class="rounded-xl px-1 py-2 {{ $r->status_tuntas === 'tuntas' ? 'bg-slate-50' : 'bg-red-50' }}">
              <dt class="text-[11px] {{ $r->status_tuntas === 'tuntas' ? 'text-slate-500' : 'text-red-600' }}">Nilai</dt>
              <dd class="text-sm font-bold {{ $r->status_tuntas === 'tuntas' ? 'text-slate-800' : 'text-red-600' }}">{{ $r->nilai_akhir }}</dd>
            </div>
            <div class="rounded-xl bg-slate-50 px-1 py-2">
              <dt class="text-[11px] text-slate-500">KKM</dt>
              <dd class="text-sm font-semibold text-slate-800">{{ $r->kkm }}</dd>
            </div>
          </dl>
        </article>
      @empty
        <p class="rounded-2xl border border-slate-200 bg-white px-4 py-6 text-center text-sm text-slate-400">Belum ada rekap nilai.</p>
      @endforelse
    </div>

    @if($remedials->count() > 0)
      <div class="space-y-3">
        <h4 class="font-bold text-slate-800">Daftar Tugas Remedial</h4>
        @foreach($remedials as $rem)
          <div class="bg-white rounded-2xl p-4 border border-red-200 shadow-sm space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <span class="font-semibold text-sm text-red-700">{{ $rem->nama_mapel }}</span>
              <span class="text-xs px-2.5 py-1 rounded-full bg-slate-100 font-semibold uppercase">{{ str_replace('_', ' ', $rem->status) }}</span>
            </div>
            <p class="text-xs sm:text-sm text-slate-700 whitespace-pre-line">{{ $rem->tugas_remedial }}</p>
            @if($rem->file_jawaban)
              <a href="{{ route('unduh.file', ['tipe' => 'remedial', 'id' => $rem->id_remedial]) }}" class="inline-block text-xs font-semibold text-blue-700 underline">Lihat file remedial yang dikirim</a>
            @endif
            @if($rem->nilai_remedial !== null)
              <p class="text-xs font-bold text-emerald-700">Nilai Remedial: {{ $rem->nilai_remedial }} (selesai)</p>
            @else
              <form method="POST" action="{{ route('siswa.kumpulRemedial') }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2 pt-1">
                @csrf
                <input type="hidden" name="id_remedial" value="{{ $rem->id_remedial }}" />
                <input type="file" name="file_jawaban" required accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.jpg,.jpeg,.png,.zip"
                  class="text-xs border border-slate-300 rounded-xl p-2 flex-1" />
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs px-4 py-2 rounded-xl font-semibold">{{ $rem->status === 'dikumpulkan' ? 'Unggah Ulang Remedial' : 'Kirim Remedial' }}</button>
              </form>
              <p class="text-[11px] text-slate-400">Format: PDF, DOC/DOCX, PPT/PPTX, XLS/XLSX, JPG/PNG, ZIP. Maksimal 5 MB.</p>
            @endif
          </div>
        @endforeach
      </div>
    @endif
  @endif
</section>
