@extends('layouts.app')

@section('title', 'Dashboard Admin • SPADA SMA TGM')

@php
    // Menu sidebar: key => [ikon, label]
    $menus = [
        'ringkasan'  => ['🏠', 'Ringkasan'],
        'tahun'      => ['📅', 'Tahun Ajaran'],
        'guru'       => ['👨‍🏫', 'Data Guru'],
        'siswa'      => ['🎓', 'Data Siswa & Impor'],
        'kelas'      => ['🏫', 'Kelas & Wali Kelas'],
        'mapel'      => ['📚', 'Mata Pelajaran'],
        'pengajaran' => ['🔗', 'Pembagian Mengajar'],
        'pengumuman' => ['📢', 'Pengumuman'],
        'users'      => ['🔑', 'Reset Password User'],
    ];

    // Kelas CSS yang dipakai berulang
    $card   = 'bg-white rounded-xl border border-slate-200 shadow-sm';
    $input  = 'w-full border border-slate-300 rounded-lg px-3 py-2 text-xs sm:text-sm';
    $btnPri = 'bg-[#0d3b66] hover:bg-[#144d82] text-white text-xs sm:text-sm px-4 py-2 rounded-lg font-semibold';
    $btnDel = 'text-xs text-red-600 hover:underline';
    $th     = 'p-2.5 font-semibold text-slate-600';
    $td     = 'p-2.5';
    $confirmHapus = "return confirm('Yakin ingin menghapus data ini?')";
@endphp

{{-- ===================== SIDEBAR ===================== --}}
@section('sidebar')
<aside id="mobile-sidebar" class="hidden lg:block w-full lg:w-64 shrink-0 space-y-3">
  <div class="{{ $card }} p-3 space-y-1">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-2 py-1">Menu Admin</p>
    @foreach($menus as $key => [$icon, $label])
      <a href="{{ route('admin.dashboard', ['tab' => $key]) }}"
         class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium
                {{ $tab === $key ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
        <span>{{ $icon }}</span>
        <span>{{ $label }}</span>
      </a>
    @endforeach
  </div>
</aside>
@endsection

{{-- ===================== KONTEN ===================== --}}
@section('content')

  {{-- ---------- RINGKASAN ---------- --}}
  @if($tab === 'ringkasan')
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
      @foreach([
          ['Total Guru',      $totalGuru,  'text-[#0d3b66]'],
          ['Total Siswa',     $totalSiswa, 'text-emerald-600'],
          ['Total Kelas',     $totalKelas, 'text-amber-600'],
          ['Mata Pelajaran',  $totalMapel, 'text-purple-600'],
      ] as [$judul, $jumlah, $warna])
        <div class="{{ $card }} p-4">
          <p class="text-xs text-slate-500">{{ $judul }}</p>
          <p class="text-2xl font-bold {{ $warna }} mt-1">{{ $jumlah }}</p>
        </div>
      @endforeach
    </div>

  {{-- ---------- TAHUN AJARAN ---------- --}}
  @elseif($tab === 'tahun')
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Kelola Tahun Ajaran & Semester</h3>

      <form method="POST" action="{{ route('admin.tahunAjaran.store') }}" class="flex flex-wrap gap-2">
        @csrf
        <input type="text" name="tahun" placeholder="2026/2027" required class="border border-slate-300 rounded-lg px-3 py-2 text-sm" />
        <select name="semester" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
          <option value="Ganjil">Ganjil</option>
          <option value="Genap">Genap</option>
        </select>
        <button type="submit" class="{{ $btnPri }}">Tambah</button>
      </form>

      <div class="space-y-2">
        @forelse($tahunAjarans as $ta)
          <div class="flex items-center justify-between p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
            <span><strong>{{ $ta->tahun }}</strong> — Semester {{ $ta->semester }}</span>
            <div class="flex gap-2">
              @if(!$ta->is_active)
                <form method="POST" action="{{ route('admin.tahunAjaran.aktifkan', $ta) }}">
                  @csrf
                  <button class="text-xs bg-emerald-600 text-white px-3 py-1 rounded-lg">Aktifkan</button>
                </form>
              @else
                <span class="text-xs bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg font-semibold">Aktif</span>
              @endif
              <form method="POST" action="{{ route('admin.tahunAjaran.destroy', $ta) }}" onsubmit="{{ $confirmHapus }}">
                @csrf @method('DELETE')
                <button class="text-xs bg-red-50 text-red-600 px-3 py-1 rounded-lg">Hapus</button>
              </form>
            </div>
          </div>
        @empty
          <p class="text-sm text-slate-500 text-center py-4">Belum ada tahun ajaran.</p>
        @endforelse
      </div>
    </div>

  {{-- ---------- DATA GURU ---------- --}}
  @elseif($tab === 'guru')
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Data Guru</h3>

      <form method="POST" action="{{ route('admin.guru.store') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-2">
        @csrf
        <input type="text" name="kode_guru" placeholder="Kode (mis. 4D)" required class="{{ $input }}" />
        <input type="text" name="username" placeholder="Username login" required class="{{ $input }}" />
        <input type="text" name="nama" placeholder="Nama Lengkap" required class="{{ $input }} sm:col-span-2" />
        <button type="submit" class="{{ $btnPri }}">+ Guru</button>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">Kode</th>
              <th class="{{ $th }}">Username</th>
              <th class="{{ $th }}">Nama</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @forelse($gurus as $g)
              <tr>
                <td class="{{ $td }} font-semibold">{{ $g->kode_guru }}</td>
                <td class="{{ $td }}">{{ $g->user->username ?? '-' }}</td>
                <td class="{{ $td }}">{{ $g->nama }}</td>
                <td class="{{ $td }}">
                  <div class="space-y-1">
                    <details>
                      <summary class="text-xs text-blue-700 font-semibold cursor-pointer">Edit</summary>
                      <form method="POST" action="{{ route('admin.guru.update', $g) }}" class="flex flex-wrap gap-1 mt-1">
                        @csrf @method('PUT')
                        <input type="text" name="kode_guru" value="{{ $g->kode_guru }}" required class="border border-slate-300 rounded px-1.5 py-1 text-xs w-20" />
                        <input type="text" name="nama" value="{{ $g->nama }}" required class="border border-slate-300 rounded px-1.5 py-1 text-xs w-40" />
                        <input type="text" name="nip" value="{{ $g->nip }}" placeholder="NIP (opsional)" class="border border-slate-300 rounded px-1.5 py-1 text-xs w-28" />
                        <button class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-2 py-1 rounded-lg font-semibold">Simpan</button>
                      </form>
                    </details>
                    <form method="POST" action="{{ route('admin.guru.destroy', $g) }}" onsubmit="{{ $confirmHapus }}">
                      @csrf @method('DELETE')
                      <button class="{{ $btnDel }}">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="p-4 text-center text-slate-500">Belum ada data guru.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  {{-- ---------- DATA SISWA ---------- --}}
  @elseif($tab === 'siswa')
    <div class="space-y-4">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

        {{-- Tambah siswa --}}
        <form method="POST" action="{{ route('admin.siswa.store') }}" class="{{ $card }} p-4 space-y-2.5">
          @csrf
          <h4 class="font-bold text-sm">Tambah Siswa</h4>
          <input type="text" name="nis" placeholder="NIS" required class="{{ $input }}" />
          <input type="text" name="nama" placeholder="Nama Siswa" required class="{{ $input }}" />
          <select name="kelas_id" class="{{ $input }}">
            @foreach($kelass as $k)
              <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
            @endforeach
          </select>
          <select name="jenis_kelamin" class="{{ $input }}">
            <option value="L">Laki-laki</option>
            <option value="P">Perempuan</option>
          </select>
          <button type="submit" class="w-full {{ $btnPri }}">Simpan Siswa</button>
        </form>

        {{-- Impor siswa --}}
        <form method="POST" action="{{ route('admin.siswa.import') }}" enctype="multipart/form-data" class="{{ $card }} p-4 space-y-2.5">
          @csrf
          <h4 class="font-bold text-sm">Impor Siswa (CSV)</h4>
          <p class="text-[11px] text-slate-500">Format kolom: <code>nis,nama,kelas,L/P</code> (maks 5MB)</p>
          <input type="file" name="file_csv" accept=".csv,.txt" required class="w-full text-xs border rounded-lg p-2" />
          <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm py-2 rounded-lg font-semibold">Impor Data</button>
        </form>

        {{-- Kenaikan kelas --}}
        <form method="POST" action="{{ route('admin.siswa.kenaikanKelas') }}" class="{{ $card }} p-4 space-y-2.5"
              onsubmit="return confirm('Proses kenaikan kelas untuk seluruh siswa di kelas asal?')">
          @csrf
          <h4 class="font-bold text-sm">Kenaikan Kelas Massal</h4>
          <select name="kelas_asal_id" class="{{ $input }}">
            @foreach($kelass as $k)
              <option value="{{ $k->id }}">Dari: {{ $k->nama_kelas }}</option>
            @endforeach
          </select>
          <select name="kelas_tujuan_id" class="{{ $input }}">
            @foreach($kelass as $k)
              <option value="{{ $k->id }}">Ke: {{ $k->nama_kelas }}</option>
            @endforeach
          </select>
          <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white text-xs sm:text-sm py-2 rounded-lg font-semibold">Proses Kenaikan</button>
        </form>
      </div>

      {{-- Tabel siswa --}}
      <div class="{{ $card }} p-4 overflow-x-auto">
        <form method="GET" class="flex flex-wrap items-center gap-2 mb-3">
          <input type="hidden" name="tab" value="siswa" />
          <input type="text" name="q" value="{{ $q }}" placeholder="Cari NIS / nama / kelas..." class="border border-slate-300 rounded-lg px-3 py-2 text-xs sm:text-sm min-w-[220px]" />
          <select name="kelas_id" class="border border-slate-300 rounded-lg px-3 py-2 text-xs sm:text-sm">
            <option value="">Semua kelas</option>
            @foreach($kelass as $k)
              <option value="{{ $k->id }}" {{ (string) $filterKelasId === (string) $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
            @endforeach
          </select>
          <button type="submit" class="{{ $btnPri }}">Cari</button>
          @if($q !== '' || $filterKelasId)
            <a href="{{ route('admin.dashboard', ['tab' => 'siswa']) }}" class="text-xs text-slate-500 hover:underline">Reset</a>
          @endif
          <span class="text-[11px] text-slate-500 ml-auto">Ditemukan: {{ $siswas->count() }} siswa</span>
        </form>
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">NIS</th>
              <th class="{{ $th }}">Nama</th>
              <th class="{{ $th }}">Kelas</th>
              <th class="{{ $th }}">L/P</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @php($tingkatSekarang = null)
            @forelse($siswas as $s)
              @php($tingkat = $s->kelas->tingkat ?? 'Lainnya')
              @if($tingkat !== $tingkatSekarang)
                @php($tingkatSekarang = $tingkat)
                <tr class="bg-slate-100">
                  <td colspan="5" class="{{ $th }} font-bold">KELAS {{ $tingkat }} ({{ $siswas->where('kelas.tingkat', $tingkat)->count() }} siswa)</td>
                </tr>
              @endif
              <tr>
                <td class="{{ $td }}">{{ $s->nis }}</td>
                <td class="{{ $td }} font-medium">{{ $s->nama }}</td>
                <td class="{{ $td }}">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                <td class="{{ $td }}">{{ $s->jenis_kelamin }}</td>
                <td class="{{ $td }}">
                  <div class="space-y-1">
                    <details>
                      <summary class="text-xs text-blue-700 font-semibold cursor-pointer">Edit</summary>
                      <form method="POST" action="{{ route('admin.siswa.update', $s) }}" class="flex flex-wrap gap-1 mt-1">
                        @csrf @method('PUT')
                        <input type="text" name="nama" value="{{ $s->nama }}" required class="border border-slate-300 rounded px-1.5 py-1 text-xs w-36" />
                        <select name="kelas_id" class="border border-slate-300 rounded px-1.5 py-1 text-xs">
                          @foreach($kelass as $k)
                            <option value="{{ $k->id }}" {{ $s->kelas_id == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                          @endforeach
                        </select>
                        <select name="jenis_kelamin" class="border border-slate-300 rounded px-1.5 py-1 text-xs">
                          <option value="L" {{ $s->jenis_kelamin === 'L' ? 'selected' : '' }}>L</option>
                          <option value="P" {{ $s->jenis_kelamin === 'P' ? 'selected' : '' }}>P</option>
                        </select>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-2 py-1 rounded-lg font-semibold">Simpan</button>
                      </form>
                    </details>
                    <form method="POST" action="{{ route('admin.siswa.destroy', $s) }}" onsubmit="{{ $confirmHapus }}">
                      @csrf @method('DELETE')
                      <button class="{{ $btnDel }}">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="p-4 text-center text-slate-500">Belum ada data siswa.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  {{-- ---------- KELAS & WALI KELAS ---------- --}}
  @elseif($tab === 'kelas')
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Kelas & Penetapan Wali Kelas</h3>

      <form method="POST" action="{{ route('admin.kelas.store') }}" class="flex flex-wrap gap-2">
        @csrf
        <input type="text" name="nama_kelas" placeholder="Nama Kelas (mis. X.6)" required class="border border-slate-300 rounded-lg px-3 py-2 text-sm" />
        <select name="tingkat" class="border border-slate-300 rounded-lg px-3 py-2 text-sm">
          <option value="X">X</option>
          <option value="XI">XI</option>
          <option value="XII">XII</option>
        </select>
        <button type="submit" class="{{ $btnPri }}">+ Kelas</button>
      </form>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">Kelas</th>
              <th class="{{ $th }}">Tingkat</th>
              <th class="{{ $th }}">Wali Kelas</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @forelse($kelass as $k)
              <tr>
                <td class="{{ $td }} font-semibold">{{ $k->nama_kelas }}</td>
                <td class="{{ $td }}">{{ $k->tingkat }}</td>
                <td class="{{ $td }}">
                  <form method="POST" action="{{ route('admin.kelas.wali', $k) }}" class="flex gap-2">
                    @csrf
                    <select name="wali_kelas_id" class="border border-slate-300 rounded-lg px-2 py-1 text-xs">
                      <option value="">-- Belum Ada --</option>
                      @foreach($gurus as $g)
                        <option value="{{ $g->id }}" {{ $k->wali_kelas_id == $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
                      @endforeach
                    </select>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-2.5 py-1 rounded-lg">Simpan</button>
                  </form>
                </td>
                <td class="{{ $td }}">
                  <div class="space-y-1">
                    <details>
                      <summary class="text-xs text-blue-700 font-semibold cursor-pointer">Edit</summary>
                      <form method="POST" action="{{ route('admin.kelas.update', $k) }}" class="flex flex-wrap gap-1 mt-1">
                        @csrf @method('PUT')
                        <input type="hidden" name="wali_kelas_id" value="{{ $k->wali_kelas_id }}" />
                        <input type="text" name="nama_kelas" value="{{ $k->nama_kelas }}" required class="border border-slate-300 rounded px-1.5 py-1 text-xs w-24" />
                        <select name="tingkat" class="border border-slate-300 rounded px-1.5 py-1 text-xs">
                          @foreach(['X','XI','XII'] as $t)
                            <option value="{{ $t }}" {{ $k->tingkat === $t ? 'selected' : '' }}>{{ $t }}</option>
                          @endforeach
                        </select>
                        <button class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-2 py-1 rounded-lg font-semibold">Simpan</button>
                      </form>
                    </details>
                    <form method="POST" action="{{ route('admin.kelas.destroy', $k) }}" onsubmit="{{ $confirmHapus }}">
                      @csrf @method('DELETE')
                      <button class="{{ $btnDel }}">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="p-4 text-center text-slate-500">Belum ada kelas.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  {{-- ---------- MATA PELAJARAN ---------- --}}
  @elseif($tab === 'mapel')
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Mata Pelajaran & KKM Default</h3>
      <p class="text-[11px] text-slate-500">Hanya 5 mapel fokus (Bahasa Indonesia, Bahasa Inggris, Matematika, Kimia, Informatika) yang aktif di e-learning dan dapat dibuatkan pengajarannya.</p>
      <div class="space-y-2">
        @forelse($mapels as $m)
          <form method="POST" action="{{ route('admin.mapel.update', $m) }}"
                class="flex items-center justify-between p-3 rounded-lg bg-slate-50 border border-slate-200 text-sm">
            @csrf
            <div class="flex items-center gap-2">
              <input type="text" name="nama_mapel" value="{{ $m->nama_mapel }}" required class="border border-slate-300 rounded-lg px-2 py-1 text-sm font-semibold w-56" />
              <span class="text-[11px] font-bold px-2 py-0.5 rounded-full {{ $m->aktif_elearning ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">{{ $m->aktif_elearning ? 'Aktif e-learning' : 'Non-aktif e-learning' }}</span>
            </div>
            <div class="flex items-center gap-2">
              <label class="text-xs text-slate-500">KKM:</label>
              <input type="number" name="kkm" value="{{ $m->kkm }}" min="0" max="100"
                     class="w-16 border border-slate-300 rounded-lg px-2 py-1 text-center text-xs" />
              <button class="bg-[#0d3b66] hover:bg-[#144d82] text-white text-xs px-3 py-1 rounded-lg">Simpan</button>
            </div>
          </form>
        @empty
          <p class="text-sm text-slate-500 text-center py-4">Belum ada mata pelajaran.</p>
        @endforelse
      </div>
    </div>

  {{-- ---------- PEMBAGIAN MENGAJAR ---------- --}}
  @elseif($tab === 'pengajaran')
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Pembagian Guru - Mapel - Kelas</h3>

      <form method="POST" action="{{ route('admin.pengajaran.store') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-2">
        @csrf
        <select name="guru_id" id="pengajaran-guru" class="border border-slate-300 rounded-lg px-2 py-2 text-xs">
          @foreach($gurus as $g)
            <option value="{{ $g->id }}" {{ (string) old('guru_id') === (string) $g->id ? 'selected' : '' }}>{{ $g->nama }}</option>
          @endforeach
        </select>
        <div id="pengajaran-mapel" class="border border-slate-300 rounded-lg px-2 py-2 text-xs bg-slate-50 min-h-[38px] flex flex-wrap items-center gap-1">
          <span id="pengajaran-mapel-teks" class="text-slate-500">Pilih guru terlebih dahulu</span>
        </div>
        <input type="hidden" name="mapel_id" id="pengajaran-mapel-id" value="{{ old('mapel_id') }}" />
        <select name="kelas_id" class="border border-slate-300 rounded-lg px-2 py-2 text-xs">
          @foreach($kelass as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
          @endforeach
        </select>
        <select name="tahun_ajaran_id" class="border border-slate-300 rounded-lg px-2 py-2 text-xs">
          @foreach($tahunAjarans as $ta)
            <option value="{{ $ta->id }}">{{ $ta->tahun }} ({{ $ta->semester }})</option>
          @endforeach
        </select>
        <div class="flex gap-1">
          <input type="number" name="kkm" value="75" min="0" max="100" class="w-16 border border-slate-300 rounded-lg px-2 py-2 text-xs" />
          <button type="submit" class="flex-1 bg-[#0d3b66] hover:bg-[#144d82] text-white text-xs px-3 py-2 rounded-lg font-semibold">Simpan</button>
        </div>
      </form>
      <p class="text-[11px] text-slate-500 -mt-2">Pilih guru terlebih dahulu — nama mata pelajaran yang diampu guru tersebut langsung muncul di kotaknya (bukan dropdown). Bila guru belum memiliki daftar mapel, mapel aktif ditampilkan sebagai pilihan yang dapat diklik.</p>
      <script>
        (function () {
          var guruSelect = document.getElementById('pengajaran-guru');
          var box = document.getElementById('pengajaran-mapel');
          var hidden = document.getElementById('pengajaran-mapel-id');
          if (!guruSelect || !box || !hidden) return;
          var perGuru = @json($mapelPerGuru ?? []);
          var semuaAktif = @json($mapelAktifList ?? []);

          function chip(mapel, terpilih) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = mapel.nama + (mapel.aktif ? '' : ' (di luar 5 fokus)');
            btn.style.cssText = 'border-radius:9999px;padding:2px 10px;font-size:11px;font-weight:600;border:1px solid #cbd5e1;background:#fff;color:#334155;cursor:pointer;';
            if (terpilih) {
              btn.style.background = '#0d3b66';
              btn.style.color = '#fff';
              btn.style.borderColor = '#0d3b66';
            }
            if (!mapel.aktif) {
              btn.disabled = true;
              btn.style.cursor = 'not-allowed';
              btn.style.opacity = '.55';
            }
            btn.addEventListener('click', function () {
              hidden.value = mapel.id;
              render();
            });
            return btn;
          }

          function render() {
            var daftar = perGuru[guruSelect.value] || [];
            var nilaiLama = hidden.value;
            box.innerHTML = '';

            if (daftar.length) {
              var kandidatAktif = daftar.filter(function (m) { return m.aktif; });
              // Nilai terkirim: pilihan lama bila masih milik guru & aktif,
              // bila tidak ada mapel aktif -> mapel pertama guru (server akan
              // menolaknya dengan pesan "di luar 5 fokus").
              var tetapValid = kandidatAktif.some(function (m) { return String(m.id) === String(nilaiLama); });
              hidden.value = tetapValid ? nilaiLama : String((kandidatAktif[0] || daftar[0]).id);

              if (!kandidatAktif.length) {
                var teks = document.createElement('span');
                teks.className = 'font-semibold text-slate-700';
                teks.textContent = daftar.map(function (m) { return m.nama; }).join(', ');
                var ket = document.createElement('span');
                ket.className = 'text-[10px] text-slate-400';
                ket.textContent = '(di luar 5 fokus e-learning)';
                box.appendChild(teks);
                box.appendChild(ket);
                return;
              }

              daftar.forEach(function (m) {
                box.appendChild(chip(m, String(m.id) === String(hidden.value)));
              });
            } else {
              // Guru belum punya daftar mapel: tawarkan semua mapel aktif sebagai pilihan.
              var valid = semuaAktif.some(function (m) { return String(m.id) === String(nilaiLama); });
              hidden.value = valid ? nilaiLama : String((semuaAktif[0] || {}).id || '');
              semuaAktif.forEach(function (m) {
                box.appendChild(chip(m, String(m.id) === String(hidden.value)));
              });
              if (!semuaAktif.length) {
                box.textContent = 'Belum ada mapel aktif.';
              }
            }
          }

          guruSelect.addEventListener('change', function () {
            hidden.value = '';
            render();
          });
          render();
        })();
      </script>

      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">Guru</th>
              <th class="{{ $th }}">Mapel</th>
              <th class="{{ $th }}">Kelas</th>
              <th class="{{ $th }}">Periode</th>
              <th class="{{ $th }}">KKM</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @forelse($pengajarans as $p)
              <tr>
                <td class="{{ $td }}">{{ $p->guru->nama ?? '-' }}</td>
                <td class="{{ $td }}">{{ $p->mapel->nama_mapel ?? '-' }}</td>
                <td class="{{ $td }}">{{ $p->kelas->nama_kelas ?? '-' }}</td>
                <td class="{{ $td }}">
                  @if($p->tahunAjaran)
                    {{ $p->tahunAjaran->tahun }} ({{ $p->tahunAjaran->semester }})
                  @else
                    -
                  @endif
                </td>
                <td class="{{ $td }}">{{ $p->kkm }}</td>
                <td class="{{ $td }}">
                  <form method="POST" action="{{ route('admin.pengajaran.destroy', $p) }}" onsubmit="{{ $confirmHapus }}">
                    @csrf @method('DELETE')
                    <button class="{{ $btnDel }}">Hapus</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="p-4 text-center text-slate-500">Belum ada pembagian mengajar.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  {{-- ---------- PENGUMUMAN ---------- --}}
  @elseif($tab === 'pengumuman')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

      <form method="POST" action="{{ route('admin.pengumuman.store') }}" class="{{ $card }} p-5 space-y-3 h-fit">
        @csrf
        <h3 class="font-bold text-slate-800">Buat Pengumuman</h3>
        <input type="text" name="judul" placeholder="Judul pengumuman" required class="{{ $input }}" />
        <textarea name="isi" rows="4" placeholder="Isi pengumuman..." required class="{{ $input }}"></textarea>
        <div>
          <label class="text-xs text-slate-600">Target Kelas (opsional)</label>
          <select name="kelas_id" class="{{ $input }} mt-1">
            <option value="">Semua (Umum)</option>
            @foreach($kelass as $k)
              <option value="{{ $k->id }}">Kelas {{ $k->nama_kelas }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="w-full {{ $btnPri }}">Publikasikan</button>
      </form>

      <div class="lg:col-span-2 space-y-3">
        @forelse($pengumumans as $p)
          <div class="{{ $card }} p-4 space-y-2">
            <div class="flex justify-between items-start gap-2">
              <div>
                <p class="font-bold text-slate-900">{{ $p->judul }}</p>
                <p class="text-[11px] text-slate-500">
                  Oleh: {{ $p->user->name ?? '-' }}
                  • {{ $p->created_at->format('d M Y H:i') }}
                  • {{ $p->kelas ? 'Kelas '.$p->kelas->nama_kelas : 'Umum' }}
                </p>
              </div>
              <form method="POST" action="{{ route('admin.pengumuman.destroy', $p) }}" onsubmit="{{ $confirmHapus }}">
                @csrf @method('DELETE')
                <button class="{{ $btnDel }}">Hapus</button>
              </form>
            </div>
            <p class="text-sm text-slate-700 whitespace-pre-line">{{ $p->isi }}</p>
          </div>
        @empty
          <div class="{{ $card }} p-6 text-sm text-slate-500 text-center">Belum ada pengumuman.</div>
        @endforelse
      </div>
    </div>

  {{-- ---------- RESET PASSWORD USER ---------- --}}
  @elseif($tab === 'users')
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Manajemen User & Reset Password</h3>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">Username</th>
              <th class="{{ $th }}">Nama</th>
              <th class="{{ $th }}">Peran</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @forelse($users as $u)
              <tr>
                <td class="{{ $td }} font-semibold">{{ $u->username }}</td>
                <td class="{{ $td }}">{{ $u->name }}</td>
                <td class="{{ $td }} uppercase text-xs">{{ $u->role }}</td>
                <td class="{{ $td }}">
                  <form method="POST" action="{{ route('admin.users.resetPassword', $u) }}"
                        onsubmit="return confirm('Reset password {{ $u->username }} menjadi 123456?')">
                    @csrf
                    <button class="text-xs bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1 rounded-lg">Reset Password (123456)</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="p-4 text-center text-slate-500">Belum ada user.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  @endif

@endsection