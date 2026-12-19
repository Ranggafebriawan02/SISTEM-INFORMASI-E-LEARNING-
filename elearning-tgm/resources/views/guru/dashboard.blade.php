@extends('layouts.app')

@section('title', 'Dashboard Guru – SPADA SMA TGM')

@section('sidebar')
<aside id="mobile-sidebar" class="hidden lg:block w-full lg:w-64 shrink-0 space-y-3">
  <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-3 space-y-1">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-2 py-1">Menu Guru</p>
    <a href="{{ route('guru.dashboard', ['tab' => 'materi', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id]) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'materi' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>📚</span> Materi Pembelajaran
    </a>
    <a href="{{ route('guru.dashboard', ['tab' => 'tugas', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id]) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'tugas' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>📝</span> Tugas & Penilaian
    </a>
    <a href="{{ route('guru.dashboard', ['tab' => 'bank_soal', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id, 'mapel_id' => $selectedMapelId]) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'bank_soal' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>🗂️</span> Bank Soal
    </a>
    <a href="{{ route('guru.dashboard', ['tab' => 'kuis', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id]) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'kuis' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>🧪</span> Kuis
    </a>
    <a href="{{ route('guru.dashboard', ['tab' => 'absensi', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id, 'tanggal' => $tanggalAbsensi ?? now()->toDateString()]) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'absensi' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>📋</span> Data Siswa / Absensi
    </a>
    <a href="{{ route('guru.dashboard', ['tab' => 'rekap', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id]) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'rekap' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>📊</span> Rekap Nilai
    </a>
    <a href="{{ route('guru.dashboard', ['tab' => 'remedial', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id]) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'remedial' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>🩺</span> Remedial
    </a>
    @if($waliKelas)
    <a href="{{ route('guru.dashboard', ['tab' => 'wali_kelas']) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'wali_kelas' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>🏫</span> Wali Kelas
    </a>
    @endif
    <a href="{{ route('guru.dashboard', ['tab' => 'pengumuman', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id]) }}"
      class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'pengumuman' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
      <span>📢</span> Pengumuman
    </a>
  </div>
</aside>
@endsection

@section('content')
  <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <div>
      <h2 class="font-bold text-slate-900">Dashboard Guru — {{ $guru->nama }}</h2>
      <p class="text-xs text-slate-500">Kode Guru: {{ $guru->kode_guru }}</p>
    </div>
    @if($kelasOptionsGuru->count() > 0 && $tab !== 'bank_soal')
      <form method="GET" class="flex flex-wrap items-center gap-2">
        <input type="hidden" name="tab" value="{{ $tab }}" />
        @if($selectedKuis)
          <input type="hidden" name="kuis_id" value="{{ $selectedKuis->id }}" />
        @endif
        <div class="flex items-center gap-1.5">
          <label class="text-xs text-slate-500">Kelas</label>
          <select name="kelas_id" onchange="this.form.submit()" class="text-xs sm:text-sm border border-slate-300 rounded-lg px-3 py-2 bg-slate-50">
            @foreach($kelasOptionsGuru as $k)
              <option value="{{ $k->id }}" {{ (int)$selectedKelasId === $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
            @endforeach
          </select>
        </div>
        <div class="flex items-center gap-1.5">
          <label class="text-xs text-slate-500">Mapel</label>
          <select name="pengajaran_id" onchange="this.form.submit()" class="text-xs sm:text-sm border border-slate-300 rounded-lg px-3 py-2 bg-slate-50">
            @foreach($pengajaranOptions as $p)
              <option value="{{ $p->id }}" {{ $pengajaran?->id === $p->id ? 'selected' : '' }}>
                {{ $p->mapel->nama_mapel }}
              </option>
            @endforeach
          </select>
        </div>
      </form>
    @elseif($pengajaranList->count() > 0 && $tab !== 'bank_soal')
      <p class="text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">Mapel Anda sudah terdaftar, tetapi belum ditetapkan ke kelas. Minta admin menetapkan kelas pada menu Pengajaran.</p>
    @endif
  </div>

  @if($tab === 'bank_soal')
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
        <form method="POST" action="{{ route('guru.bankSoal.store') }}" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3 h-fit">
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
          <button type="submit" class="w-full bg-[#0d3b66] hover:bg-[#144d82] text-white text-sm py-2 rounded-lg font-semibold">Simpan Soal</button>
        </form>

        <div class="lg:col-span-2 space-y-3">
          @forelse($bankSoalList as $soal)
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-2">
              <div class="flex justify-between items-start gap-2">
                <div class="space-y-1">
                  <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full border {{ $soal->jenis === 'pilihan_ganda' ? 'bg-blue-50 text-blue-700 border-blue-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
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
            <div class="bg-white p-6 rounded-xl border border-slate-200 text-sm text-slate-500 text-center">Belum ada soal untuk mapel ini.</div>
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

  @elseif(!$pengajaran && in_array($tab, ['materi','tugas','kuis','rekap','remedial']))
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 text-sm text-amber-800">
      Anda belum memiliki pembagian mengajar. Hubungi Admin untuk pembagian guru-mapel-kelas.
    </div>

  @elseif($tab === 'materi')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <form method="POST" action="{{ route('guru.materi.store') }}" enctype="multipart/form-data" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3 h-fit">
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
        <button type="submit" class="w-full bg-[#0d3b66] hover:bg-[#144d82] text-white text-sm py-2 rounded-lg font-semibold">Simpan Materi</button>
      </form>

      <div class="lg:col-span-2 space-y-3">
        @forelse($materis as $m)
          <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-2">
            <div class="flex justify-between items-start gap-2">
              <div>
                <span class="text-[11px] font-semibold px-2.5 py-0.5 bg-blue-50 text-[#0d3b66] rounded-full border border-blue-200">Pertemuan {{ $m->pertemuan }}</span>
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
                <a href="{{ $m->tautan }}" target="_blank" class="text-xs bg-blue-50 text-blue-700 border border-blue-200 px-3 py-1 rounded-lg font-semibold">Buka Tautan</a>
              @endif
            </div>
          </div>
        @empty
          <div class="bg-white p-6 rounded-xl border border-slate-200 text-sm text-slate-500 text-center">Belum ada materi untuk kelas ini.</div>
        @endforelse
      </div>
    </div>

  @elseif($tab === 'tugas')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <form method="POST" action="{{ route('guru.tugas.store') }}" enctype="multipart/form-data" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3 h-fit">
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
        <button type="submit" class="w-full bg-[#0d3b66] hover:bg-[#144d82] text-white text-sm py-2 rounded-lg font-semibold">Terbitkan Tugas</button>
      </form>

      <div class="lg:col-span-2 space-y-4">
        @forelse($tugasList as $t)
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3">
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
                      • <a href="{{ asset('storage/' . $pt->file_path) }}" target="_blank" class="text-blue-600 underline">Lihat File</a>
                    </p>
                  </div>
                  <form method="POST" action="{{ route('guru.pengumpulan.nilai', $pt) }}" class="flex flex-wrap items-center gap-1.5">
                    @csrf
                    <input type="number" name="nilai" value="{{ $pt->nilai }}" min="0" max="100" placeholder="Nilai" required class="w-16 border rounded-lg px-2 py-1" />
                    <input type="text" name="komentar" value="{{ $pt->komentar }}" placeholder="Komentar..." class="border rounded-lg px-2 py-1 w-32 sm:w-40" />
                    <button type="submit" class="bg-emerald-600 text-white px-3 py-1 rounded-lg font-semibold">Simpan</button>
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
          <div class="bg-white p-6 rounded-xl border border-slate-200 text-sm text-slate-500 text-center">Belum ada tugas untuk kelas ini.</div>
        @endforelse
      </div>
    </div>

  @elseif($tab === 'kuis')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <form method="POST" action="{{ route('guru.kuis.store') }}" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3 h-fit">
        @csrf
        <input type="hidden" name="pengajaran_id" value="{{ $pengajaran?->id }}" />
        <h3 class="font-bold text-slate-800 text-sm">Buat Kuis Baru</h3>
        <input type="text" name="judul" placeholder="Judul Kuis" required class="w-full border rounded-lg px-3 py-2 text-sm" />
        <div>
          <label class="text-xs text-slate-600">Durasi (menit)</label>
          <input type="number" name="durasi_menit" value="30" min="1" max="300" required class="w-full border rounded-lg px-3 py-2 text-sm mt-1" />
        </div>
        <div>
          <label class="text-xs text-slate-600">Jadwal Mulai</label>
          <input type="datetime-local" name="jadwal_mulai" required class="w-full border rounded-lg px-3 py-2 text-sm mt-1" />
        </div>
        <div>
          <label class="text-xs text-slate-600">Jadwal Selesai</label>
          <input type="datetime-local" name="jadwal_selesai" required class="w-full border rounded-lg px-3 py-2 text-sm mt-1" />
        </div>
        <button type="submit" class="w-full bg-[#0d3b66] hover:bg-[#144d82] text-white text-sm py-2 rounded-lg font-semibold">Buat Kuis</button>
        <p class="text-[11px] text-slate-400">Setelah dibuat, tambahkan soal dari Bank Soal.</p>
      </form>

      <div class="lg:col-span-2 space-y-4">
        @forelse($kuisList as $k)
          <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3 {{ $selectedKuis && $selectedKuis->id === $k->id ? 'ring-2 ring-[#0d3b66]' : '' }}">
            <div class="flex justify-between items-start gap-2">
              <div>
                <h4 class="font-bold text-slate-900">{{ $k->judul }}</h4>
                <p class="text-xs text-slate-500">
                  Durasi: {{ $k->durasi_menit }} menit • Soal: {{ $k->soal_kuis_count }} • Hasil: {{ $k->hasil_kuis_count }}
                </p>
                <p class="text-xs text-slate-500">
                  {{ \Carbon\Carbon::parse($k->jadwal_mulai)->format('d M Y H:i') }} s/d {{ \Carbon\Carbon::parse($k->jadwal_selesai)->format('d M Y H:i') }}
                </p>
              </div>
              <div class="flex items-center gap-2">
                <a href="{{ route('guru.dashboard', ['tab' => 'kuis', 'kelas_id' => $selectedKelasId, 'pengajaran_id' => $pengajaran?->id, 'kuis_id' => $k->id]) }}" class="text-xs text-[#0d3b66] font-semibold hover:underline">Kelola</a>
                <form method="POST" action="{{ route('guru.kuis.destroy', $k) }}">
                  @csrf @method('DELETE')
                  <button class="text-xs text-red-600 hover:underline">Hapus</button>
                </form>
              </div>
            </div>

            @if($selectedKuis && $selectedKuis->id === $k->id)
              <div class="border-t pt-3 space-y-4">
                <div>
                  <p class="text-xs font-bold text-slate-700 mb-2">Tambah Soal dari Bank Soal ({{ $pengajaran->mapel->nama_mapel }})</p>
                  @if($bankSoalForKuis->count() > 0)
                    <form method="POST" action="{{ route('guru.kuis.soal.store', $selectedKuis) }}" class="flex flex-col sm:flex-row gap-2">
                      @csrf
                      <select name="bank_soal_id" required class="flex-1 border rounded-lg px-3 py-2 text-xs">
                        <option value="">-- Pilih soal --</option>
                        @foreach($bankSoalForKuis as $bs)
                          <option value="{{ $bs->id }}">[{{ $bs->jenis === 'pilihan_ganda' ? 'PG' : 'Isian' }}] {{ \Illuminate\Support\Str::limit($bs->pertanyaan, 80) }}</option>
                        @endforeach
                      </select>
                      <input type="number" name="bobot" value="10" min="1" max="100" required class="w-24 border rounded-lg px-3 py-2 text-xs" placeholder="Bobot" />
                      <button type="submit" class="bg-[#0d3b66] text-white text-xs px-4 py-2 rounded-lg font-semibold">Tambah</button>
                    </form>
                  @else
                    <p class="text-xs text-slate-500">Tidak ada soal tersedia. Tambahkan soal di menu <strong>Bank Soal</strong> untuk mapel ini.</p>
                  @endif
                </div>

                <div>
                  <p class="text-xs font-bold text-slate-700 mb-2">Daftar Soal Kuis ({{ $selectedKuis->soalKuis->count() }})</p>
                  <div class="space-y-2">
                    @forelse($selectedKuis->soalKuis as $i => $sk)
                      <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs flex justify-between gap-2">
                        <div>
                          <p class="font-semibold text-slate-800">{{ $i + 1 }}. {{ $sk->bankSoal->pertanyaan }}</p>
                          <p class="text-slate-500">Jenis: {{ $sk->bankSoal->jenis === 'pilihan_ganda' ? 'PG' : 'Isian' }} • Bobot: {{ $sk->bobot }} • Kunci: {{ $sk->bankSoal->kunci_jawaban }}</p>
                        </div>
                        <form method="POST" action="{{ route('guru.kuis.soal.destroy', $sk) }}">
                          @csrf @method('DELETE')
                          <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                      </div>
                    @empty
                      <p class="text-xs text-slate-400">Belum ada soal pada kuis ini.</p>
                    @endforelse
                  </div>
                </div>

                <div>
                  <p class="text-xs font-bold text-slate-700 mb-2">Hasil Siswa ({{ $selectedKuis->hasilKuis->count() }})</p>
                  <div class="space-y-2">
                    @forelse($selectedKuis->hasilKuis as $hk)
                      <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                        <div>
                          <p class="font-semibold text-slate-800">{{ $hk->siswa->nama }} ({{ $hk->siswa->nis }})</p>
                          <p class="text-slate-500">Selesai: {{ $hk->selesai_pada ? \Carbon\Carbon::parse($hk->selesai_pada)->format('d M Y H:i') : '-' }}</p>
                        </div>
                        <div class="text-sm font-bold {{ $hk->skor >= 75 ? 'text-emerald-700' : 'text-red-600' }}">Skor: {{ number_format($hk->skor, 2) }}</div>
                      </div>
                    @empty
                      <p class="text-xs text-slate-400">Belum ada siswa yang mengerjakan kuis ini.</p>
                    @endforelse
                  </div>
                </div>
              </div>
            @endif
          </div>
        @empty
          <div class="bg-white p-6 rounded-xl border border-slate-200 text-sm text-slate-500 text-center">Belum ada kuis untuk kelas ini.</div>
        @endforelse
      </div>
    </div>

  @elseif($tab === 'absensi')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="p-4 border-b flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <h3 class="font-bold text-slate-800">Data Siswa &amp; Absensi</h3>
          <p class="text-xs text-slate-500">Lihat siswa kelas {{ $pengajaran->kelas->nama_kelas ?? '-' }} dan catat kehadiran per tanggal.</p>
        </div>
        <form method="GET" class="flex flex-wrap items-center gap-2">
          <input type="hidden" name="tab" value="absensi" />
          <input type="hidden" name="kelas_id" value="{{ $selectedKelasId }}" />
          <input type="hidden" name="pengajaran_id" value="{{ $pengajaran?->id }}" />
          <label class="text-xs text-slate-500">Tanggal</label>
          <input type="date" name="tanggal" value="{{ $tanggalAbsensi }}" class="text-xs border border-slate-300 rounded-lg px-2 py-1.5" />
          <label class="text-xs text-slate-500">Pertemuan ke</label>
          <input type="number" name="pertemuan" min="1" max="100" value="{{ $pertemuanAbsensi }}" placeholder="-" class="w-20 text-xs border border-slate-300 rounded-lg px-2 py-1.5" />
          <button type="submit" class="text-xs bg-slate-700 hover:bg-slate-800 text-white px-3 py-1.5 rounded-lg font-semibold">Tampilkan</button>
        </form>
      </div>
      @if($pengajaran && $pengajaran->kelas_id)
        <form method="POST" action="{{ route('guru.absensi.store') }}">
          @csrf
          <input type="hidden" name="pengajaran_id" value="{{ $pengajaran->id }}" />
          <input type="hidden" name="tanggal" value="{{ $tanggalAbsensi }}" />
          <input type="hidden" name="pertemuan" value="{{ $pertemuanAbsensi }}" />
          <div class="overflow-x-auto">
            <table class="min-w-full text-xs">
              <thead class="bg-slate-50 text-slate-600">
                <tr>
                  <th class="px-3 py-2 text-left font-semibold">No</th>
                  <th class="px-3 py-2 text-left font-semibold">NIS</th>
                  <th class="px-3 py-2 text-left font-semibold">Nama Siswa</th>
                  <th class="px-3 py-2 text-left font-semibold">L/P</th>
                  <th class="px-3 py-2 text-left font-semibold">Status</th>
                  <th class="px-3 py-2 text-left font-semibold">Keterangan</th>
                </tr>
              </thead>
              <tbody>
                @forelse($siswaKelas as $i => $s)
                  @php($abs = $absensiMap->get($s->id))
                  <tr class="border-t">
                    <td class="px-3 py-2">{{ $i + 1 }}</td>
                    <td class="px-3 py-2">{{ $s->nis }}</td>
                    <td class="px-3 py-2 font-semibold">{{ $s->nama }}</td>
                    <td class="px-3 py-2">{{ $s->jenis_kelamin }}</td>
                    <td class="px-3 py-2">
                      <select name="status[{{ $s->id }}]" class="border border-slate-300 rounded px-2 py-1">
                        <option value="H" {{ ($abs->status ?? 'H') === 'H' ? 'selected' : '' }}>H - Hadir</option>
                        <option value="S" {{ ($abs->status ?? '') === 'S' ? 'selected' : '' }}>S - Sakit</option>
                        <option value="I" {{ ($abs->status ?? '') === 'I' ? 'selected' : '' }}>I - Izin</option>
                        <option value="A" {{ ($abs->status ?? '') === 'A' ? 'selected' : '' }}>A - Alpa</option>
                      </select>
                    </td>
                    <td class="px-3 py-2">
                      <input type="text" name="keterangan[{{ $s->id }}]" value="{{ $abs->keterangan ?? '' }}" placeholder="opsional" class="w-full border border-slate-300 rounded px-2 py-1" />
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="6" class="px-3 py-2 text-center text-slate-400">Belum ada siswa di kelas ini.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="p-4 border-t flex items-center justify-between">
            <p class="text-[11px] text-slate-500">Total siswa: {{ $siswaKelas->count() }}</p>
            <button type="submit" class="text-xs bg-[#0d3b66] hover:bg-[#144d82] text-white px-4 py-2 rounded-lg font-semibold">Simpan Absensi</button>
          </div>
        </form>
      @else
        <div class="p-6 text-sm text-slate-500 text-center">Belum ada pengajaran yang ditetapkan ke kelas. Minta admin menetapkan kelas terlebih dahulu.</div>
      @endif
    </div>

  @elseif($tab === 'rekap')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="p-4 border-b flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
          <h3 class="font-bold text-slate-800">Rekap Nilai — {{ $pengajaran->mapel->nama_mapel }} ({{ $pengajaran->kelas->nama_kelas }})</h3>
          <p class="text-xs text-slate-500">KKM: {{ $pengajaran->kkm }}. Nilai akhir = rata-rata komponen yang tersedia (tugas online, kuis, tugas/luring, UTS, UAS); nilai remedial tertinggi menggantikan bila lebih tinggi.</p>
        </div>
        <a href="{{ route('guru.rekap.export', ['pengajaran_id' => $pengajaran?->id]) }}" class="inline-flex items-center gap-2 text-xs bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold">Ekspor Excel (.xlsx)</a>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b"><tr>
            <th class="p-2.5">NIS</th><th class="p-2.5">Nama</th><th class="p-2.5">Rata-rata Tugas Online</th><th class="p-2.5">Rata-rata Kuis</th><th class="p-2.5">Tugas/Luring</th><th class="p-2.5">UTS</th><th class="p-2.5">UAS</th><th class="p-2.5">Remedial Terbaik</th><th class="p-2.5">Akhir</th><th class="p-2.5">Status</th><th class="p-2.5">Aksi</th>
          </tr></thead>
          <tbody class="divide-y">
            @forelse($rekapRows as $row)
              <tr>
                <td class="p-2.5">{{ $row->siswa->nis }}</td>
                <td class="p-2.5 font-medium">{{ $row->siswa->nama }}</td>
                <td class="p-2.5">{{ $row->rata_tugas ?? '-' }}</td>
                <td class="p-2.5">{{ $row->rata_kuis ?? '-' }}</td>
                <td class="p-2.5">
                  <form id="nilai-{{ $row->siswa->id }}" method="POST" action="{{ route('guru.nilai.store') }}">
                    @csrf
                    <input type="hidden" name="pengajaran_id" value="{{ $pengajaran?->id }}" />
                    <input type="hidden" name="siswa_id" value="{{ $row->siswa->id }}" />
                    <input type="number" step="0.01" min="0" max="100" name="nilai_tugas_luring" value="{{ $row->nilai->nilai_tugas_luring ?? '' }}" class="w-20 border rounded px-2 py-1" />
                  </form>
                </td>
                <td class="p-2.5"><input form="nilai-{{ $row->siswa->id }}" type="number" step="0.01" min="0" max="100" name="nilai_uts" value="{{ $row->nilai->nilai_uts ?? '' }}" class="w-20 border rounded px-2 py-1" /></td>
                <td class="p-2.5"><input form="nilai-{{ $row->siswa->id }}" type="number" step="0.01" min="0" max="100" name="nilai_uas" value="{{ $row->nilai->nilai_uas ?? '' }}" class="w-20 border rounded px-2 py-1" /></td>
                <td class="p-2.5">{{ $row->remedial_terbaik ?? '-' }}</td>
                <td class="p-2.5 font-semibold">{{ $row->nilai && ($row->nilai->nilai_akhir || $row->rata_tugas !== null || $row->rata_kuis !== null) ? $row->nilai->nilai_akhir : '-' }}</td>
                <td class="p-2.5">
                  @if($row->nilai && ($row->nilai->nilai_akhir || $row->rata_tugas !== null || $row->rata_kuis !== null || $row->remedial_terbaik !== null))
                    <span class="text-xs font-semibold {{ $row->tuntas ? 'text-emerald-700' : 'text-red-600' }}">{{ $row->tuntas ? 'Tuntas' : 'Remedial' }}</span>
                  @else
                    <span class="text-xs text-slate-400">Belum ada nilai</span>
                  @endif
                </td>
                <td class="p-2.5"><button form="nilai-{{ $row->siswa->id }}" type="submit" class="text-xs bg-[#0d3b66] text-white px-3 py-1 rounded-lg">Simpan</button></td>
              </tr>
            @empty
              <tr><td colspan="11" class="p-4 text-center text-slate-500">Belum ada siswa di kelas ini.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  @elseif($tab === 'remedial')
    <div class="space-y-4">
      <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
        <h3 class="font-bold text-slate-800">Remedial — {{ $pengajaran->mapel->nama_mapel }} ({{ $pengajaran->kelas->nama_kelas }})</h3>
        <p class="text-xs text-slate-500">Tugaskan remedial untuk siswa yang belum tuntas (nilai akhir &lt; KKM {{ $pengajaran->kkm }}).</p>
      </div>
      @forelse($rekapRows->filter(fn($r) => $r->nilai && !$r->tuntas) as $row)
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3">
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
            <button type="submit" class="bg-[#0d3b66] text-white text-xs px-4 py-2 rounded-lg font-semibold">Tugaskan Remedial</button>
          </form>

          @if($row->nilai->remedials->count() > 0)
            <div class="border-t pt-2 space-y-2">
              @foreach($row->nilai->remedials as $rem)
                <div class="p-3 rounded-lg bg-slate-50 border text-xs space-y-1">
                  <p><span class="font-semibold">Tugas:</span> {{ $rem->tugas_remedial }}</p>
                  <p>Status: <span class="font-semibold">{{ strtoupper($rem->status) }}</span>
                    @if($rem->file_jawaban) • <a href="{{ asset('storage/' . $rem->file_jawaban) }}" target="_blank" class="text-blue-600 underline">Lihat jawaban</a>@endif
                  </p>
                  <form method="POST" action="{{ route('guru.remedial.nilai', $rem) }}" class="flex flex-wrap items-center gap-2 pt-1">
                    @csrf
                    <input type="number" step="0.01" min="0" max="100" name="nilai_remedial" value="{{ $rem->nilai_remedial }}" placeholder="Nilai remedial" class="w-28 border rounded px-2 py-1" required />
                    <select name="status" class="border rounded px-2 py-1">
                      <option value="ditugaskan" {{ $rem->status==='ditugaskan'?'selected':'' }}>Ditugaskan</option>
                      <option value="dikumpulkan" {{ $rem->status==='dikumpulkan'?'selected':'' }}>Dikumpulkan</option>
                      <option value="selesai" {{ $rem->status==='selesai'?'selected':'' }}>Selesai</option>
                    </select>
                    <button class="bg-emerald-600 text-white px-3 py-1 rounded-lg font-semibold">Simpan &amp; Selesaikan Remedial</button>
                  </form>
                </div>
              @endforeach
            </div>
          @endif
        </div>
      @empty
        <div class="bg-white p-6 rounded-xl border border-slate-200 text-sm text-slate-500 text-center">Tidak ada siswa yang perlu remedial (atau nilai belum diinput).</div>
      @endforelse
    </div>

  @elseif($tab === 'wali_kelas')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="p-4 border-b flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <div>
          <h3 class="font-bold text-slate-800">Rekap Wali Kelas — {{ $waliKelas->nama_kelas ?? '-' }}</h3>
          <p class="text-xs text-slate-500">Rekap nilai akhir siswa per mata pelajaran.</p>
        </div>
        @if($waliKelas)
          <a href="{{ route('guru.rekapWali.export') }}" class="inline-flex items-center gap-2 text-xs bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold">Ekspor Excel (.xlsx)</a>
        @endif
      </div>
      @if(!$waliKelas)
        <div class="p-6 text-sm text-slate-500">Anda bukan wali kelas.</div>
      @else
        <div class="overflow-x-auto">
          <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-slate-50 border-b">
              <tr>
                <th class="p-2.5">NIS</th>
                <th class="p-2.5">Nama</th>
                @foreach($rekapWali->first()->items ?? [] as $it)
                  <th class="p-2.5">{{ $it->mapel }}</th>
                @endforeach
                <th class="p-2.5">Rata-rata</th>
              </tr>
            </thead>
            <tbody class="divide-y">
              @forelse($rekapWali as $rw)
                <tr>
                  <td class="p-2.5">{{ $rw->siswa->nis }}</td>
                  <td class="p-2.5 font-medium">{{ $rw->siswa->nama }}</td>
                  @foreach($rw->items as $it)
                    <td class="p-2.5 {{ $it->tuntas === false ? 'text-red-600 font-semibold' : '' }}">{{ $it->nilai_akhir ?? '-' }}</td>
                  @endforeach
                  <td class="p-2.5 font-semibold">{{ $rw->rata ?? '-' }}</td>
                </tr>
              @empty
                <tr><td colspan="10" class="p-4 text-center text-slate-500">Belum ada data.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      @endif
    </div>

  @elseif($tab === 'pengumuman')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <form method="POST" action="{{ route('guru.pengumuman.store') }}" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm space-y-3 h-fit">
        @csrf
        <h3 class="font-bold text-slate-800">Buat Pengumuman</h3>
        <input type="text" name="judul" placeholder="Judul pengumuman" required class="w-full border rounded-lg px-3 py-2 text-sm" />
        <textarea name="isi" rows="4" placeholder="Isi pengumuman..." required class="w-full border rounded-lg px-3 py-2 text-sm"></textarea>
        <div>
          <label class="text-xs text-slate-600">Target Kelas (opsional)</label>
          <select name="kelas_id" class="w-full border rounded-lg px-3 py-2 text-sm mt-1">
            <option value="">Semua (Umum)</option>
            @foreach($kelasOptions as $k)
              <option value="{{ $k->id }}">Kelas {{ $k->nama_kelas }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="w-full bg-[#0d3b66] hover:bg-[#144d82] text-white text-sm py-2 rounded-lg font-semibold">Publikasikan</button>
      </form>
      <div class="lg:col-span-2 space-y-3">
        @forelse($pengumumans as $p)
          <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-2">
            <div class="flex justify-between items-start gap-2">
              <div>
                <p class="font-bold text-slate-900">{{ $p->judul }}</p>
                <p class="text-[11px] text-slate-500">Oleh: {{ $p->user->name ?? '-' }} • {{ $p->created_at->format('d M Y H:i') }} • {{ $p->kelas ? 'Kelas '.$p->kelas->nama_kelas : 'Umum' }}</p>
              </div>
              @if($p->user_id === auth()->id())
                <form method="POST" action="{{ route('guru.pengumuman.destroy', $p) }}">
                  @csrf @method('DELETE')
                  <button class="text-xs text-red-600 hover:underline">Hapus</button>
                </form>
              @endif
            </div>
            <p class="text-sm text-slate-700 whitespace-pre-line">{{ $p->isi }}</p>
          </div>
        @empty
          <div class="bg-white p-6 rounded-xl border border-slate-200 text-sm text-slate-500 text-center">Belum ada pengumuman.</div>
        @endforelse
      </div>
    </div>
  @endif
@endsection