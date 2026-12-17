<section class="space-y-6">
  <div>
    <h3 class="font-bold text-slate-900 text-lg">Dashboard Admin / Guru TIK — Data Master</h3>
    <p class="text-xs sm:text-sm text-slate-500">Pengelolaan guru, siswa, kelas, mata pelajaran, tahun ajaran, dan mapping pengampu.</p>
  </div>

  <!-- Ringkasan Statistik -->
  <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
      <p class="text-xs text-slate-500">Tenaga Pendidik</p>
      <p class="text-lg sm:text-2xl font-bold text-blue-600 mt-1">{{ $totalGuru }} Guru</p>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
      <p class="text-xs text-slate-500">Siswa Terdaftar</p>
      <p class="text-lg sm:text-2xl font-bold text-emerald-600 mt-1">{{ $totalSiswa }} Siswa</p>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
      <p class="text-xs text-slate-500">Mata Pelajaran</p>
      <p class="text-lg sm:text-2xl font-bold text-purple-600 mt-1">{{ $totalMapel }} Mapel</p>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
      <p class="text-xs text-slate-500">Kelas</p>
      <p class="text-lg sm:text-2xl font-bold text-amber-600 mt-1">{{ $totalKelas }} Kelas</p>
    </div>
  </div>

  <!-- Kelola Tahun Ajaran & Semester (Ganjil / Genap) -->
  <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
      <div>
        <h4 class="font-bold text-slate-800 text-sm">Pengaturan Tahun Ajaran & Semester (Ganjil / Genap)</h4>
        <p class="text-xs text-slate-500">Periode aktif saat ini: <strong>{{ $aktifTa ? $aktifTa->tahun_ajaran . ' • Semester ' . $aktifTa->semester : 'Belum diatur' }}</strong></p>
      </div>
      <form method="POST" action="{{ route('admin.tambahTahunAjaran') }}" class="flex w-full flex-wrap items-center gap-2 sm:w-auto">
        @csrf
        <input type="text" name="tahun_ajaran" placeholder="2027/2028" required class="min-h-[40px] min-w-0 flex-1 text-xs border border-slate-300 rounded-xl px-3 py-2 sm:w-28 sm:flex-none" />
        <select name="semester" class="min-h-[40px] flex-1 text-xs border border-slate-300 rounded-xl px-3 py-2 sm:flex-none">
          <option value="Ganjil">Ganjil</option>
          <option value="Genap">Genap</option>
        </select>
        <button type="submit" class="min-h-[40px] w-full bg-blue-600 hover:bg-blue-700 text-white text-xs px-3.5 py-2 rounded-xl font-semibold sm:w-auto">+ Tambah Periode</button>
      </form>
    </div>
    <div class="flex flex-wrap gap-2">
      @forelse($tahunAjaranList as $ta)
        <form method="POST" action="{{ route('admin.aktifkanTahunAjaran') }}">
          @csrf
          <input type="hidden" name="id_tahun_ajaran" value="{{ $ta->id_tahun_ajaran }}" />
          <button type="submit" class="text-xs px-3 py-1.5 rounded-xl border font-semibold transition {{ $ta->is_active ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-50 text-slate-700 border-slate-300 hover:bg-slate-100' }}">
            {{ $ta->tahun_ajaran }} — {{ $ta->semester }} {{ $ta->is_active ? '✓ Aktif' : '(Aktifkan)' }}
          </button>
        </form>
      @empty
        <p class="text-xs text-slate-400">Belum ada periode. Tambahkan tahun ajaran terlebih dahulu.</p>
      @endforelse
    </div>
  </div>

  <!-- Form Data Master -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <form method="POST" action="{{ route('admin.tambahSiswa') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
      @csrf
      <h4 class="font-bold text-slate-800 text-sm">Tambah Data Siswa Baru</h4>
      <input type="text" name="nis" value="{{ old('nis') }}" placeholder="NIS (digunakan sebagai username login)" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2" />
      <input type="text" name="nama_siswa" value="{{ old('nama_siswa') }}" placeholder="Nama Lengkap Siswa" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2" />
      <select name="id_kelas" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2">
        @foreach($kelass as $k)
          <option value="{{ $k->id_kelas }}">Kelas {{ $k->nama_kelas }}</option>
        @endforeach
      </select>
      <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm py-2.5 rounded-xl font-semibold">Simpan Siswa</button>
    </form>

    <form method="POST" action="{{ route('admin.tambahGuru') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
      @csrf
      <h4 class="font-bold text-slate-800 text-sm">Tambah Data Guru Baru</h4>
      <input type="text" name="kode_guru" value="{{ old('kode_guru') }}" placeholder="Kode Guru (username login, mis. 26X)" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2" />
      <input type="text" name="nama_guru" value="{{ old('nama_guru') }}" placeholder="Nama Lengkap Guru" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2" />
      <input type="text" name="tugas_tambahan" value="{{ old('tugas_tambahan') }}" placeholder="Tugas Tambahan (opsional, mis. Wali Kelas X.1)" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2" />
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm py-2.5 rounded-xl font-semibold">Simpan Guru</button>
    </form>

    <form method="POST" action="{{ route('admin.tambahKelas') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
      @csrf
      <h4 class="font-bold text-slate-800 text-sm">Tambah Kelas Baru</h4>
      <input type="text" name="nama_kelas" value="{{ old('nama_kelas') }}" placeholder="Nama Kelas (mis. XI.2)" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2" />
      <select name="id_wali_kelas" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2">
        <option value="">— Tanpa Wali Kelas —</option>
        @foreach($gurus as $g)
          <option value="{{ $g->id_guru }}">{{ $g->kode_guru }} — {{ $g->nama_guru }}</option>
        @endforeach
      </select>
      <button type="submit" class="w-full bg-amber-600 hover:bg-amber-700 text-white text-xs sm:text-sm py-2.5 rounded-xl font-semibold">Simpan Kelas</button>
    </form>

    <form method="POST" action="{{ route('admin.tambahMapel') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
      @csrf
      <h4 class="font-bold text-slate-800 text-sm">Tambah Mata Pelajaran Baru</h4>
      <input type="text" name="nama_mapel" value="{{ old('nama_mapel') }}" placeholder="Nama Mata Pelajaran" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2" />
      <input type="number" name="kkm_default" value="75" min="0" max="100" placeholder="KKM Default" required class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2" />
      <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white text-xs sm:text-sm py-2.5 rounded-xl font-semibold">Simpan Mapel</button>
    </form>

    <form method="POST" action="{{ route('admin.tambahPengampu') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3 lg:col-span-2">
      @csrf
      <h4 class="font-bold text-slate-800 text-sm">Mapping Pengampu (Guru ↔ Mapel ↔ Kelas ↔ Semester)</h4>
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <select name="id_tahun_ajaran" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2">
          @foreach($tahunAjaranList as $ta)
            <option value="{{ $ta->id_tahun_ajaran }}" {{ $ta->is_active ? 'selected' : '' }}>
              TA {{ $ta->tahun_ajaran }} — Semester {{ $ta->semester }}
            </option>
          @endforeach
        </select>
        <select name="id_guru" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2">
          @foreach($gurus as $g)
            <option value="{{ $g->id_guru }}">{{ $g->kode_guru }} — {{ $g->nama_guru }}</option>
          @endforeach
        </select>
        <select name="id_mapel" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2">
          @foreach($mapels as $m)
            <option value="{{ $m->id_mapel }}">{{ $m->nama_mapel }}</option>
          @endforeach
        </select>
        <select name="id_kelas" class="w-full text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2">
          @foreach($kelass as $k)
            <option value="{{ $k->id_kelas }}">Kelas {{ $k->nama_kelas }}</option>
          @endforeach
        </select>
      </div>
      <div class="flex flex-col sm:flex-row gap-3">
        <input type="number" name="kkm" value="75" min="0" max="100" placeholder="KKM Awal" required class="w-full sm:w-40 text-xs sm:text-sm border border-slate-300 rounded-xl px-3 py-2" />
        <button type="submit" class="w-full sm:flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm py-2.5 rounded-xl font-semibold">Simpan Mapping</button>
      </div>
    </form>
  </div>

  <!-- Daftar Pengampu -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-4 border-b border-slate-200">
      <h4 class="font-bold text-slate-800 text-sm">Daftar Mapping Pengampu ({{ $pengampus->count() }})</h4>
    </div>
    <div class="hidden overflow-x-auto lg:block">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200">
          <tr>
            <th class="px-4 py-2.5">Periode</th>
            <th class="px-4 py-2.5">Guru</th>
            <th class="px-4 py-2.5">Mata Pelajaran</th>
            <th class="px-4 py-2.5">Kelas</th>
            <th class="px-4 py-2.5 text-center">KKM</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($pengampus as $p)
            <tr>
              <td class="px-4 py-2 text-xs text-slate-500">{{ $p->tahun_ajaran }} ({{ $p->semester }})</td>
              <td class="px-4 py-2">{{ $p->nama_guru }} <span class="text-xs text-slate-400">({{ $p->kode_guru }})</span></td>
              <td class="px-4 py-2">{{ $p->nama_mapel }}</td>
              <td class="px-4 py-2">{{ $p->nama_kelas }}</td>
              <td class="px-4 py-2 text-center font-semibold">{{ $p->kkm }}</td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-4 py-4 text-center text-slate-400">Belum ada mapping pengampu.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="divide-y divide-slate-100 lg:hidden">
      @forelse($pengampus as $p)
        <div class="p-4 text-xs space-y-1">
          <p class="font-semibold text-slate-800">{{ $p->nama_mapel }} — Kelas {{ $p->nama_kelas }}</p>
          <p class="text-slate-500">{{ $p->nama_guru }} ({{ $p->kode_guru }}) • {{ $p->tahun_ajaran }} {{ $p->semester }} • KKM {{ $p->kkm }}</p>
        </div>
      @empty
        <p class="p-4 text-center text-xs text-slate-400">Belum ada mapping pengampu.</p>
      @endforelse
    </div>
  </div>

  <!-- Daftar Guru -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-4 border-b border-slate-200">
      <h4 class="font-bold text-slate-800 text-sm">Daftar Tenaga Pendidik ({{ $totalGuru }} Guru)</h4>
    </div>
    <!-- Desktop: tabel -->
    <div class="hidden overflow-x-auto max-h-72 lg:block">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 sticky top-0">
          <tr>
            <th class="px-4 py-2.5">Kode</th>
            <th class="px-4 py-2.5">Nama Guru</th>
            <th class="px-4 py-2.5">Tugas Tambahan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @foreach($gurus as $g)
            <tr>
              <td class="px-4 py-2 font-semibold">{{ $g->kode_guru }}</td>
              <td class="px-4 py-2">{{ $g->nama_guru }}</td>
              <td class="px-4 py-2 text-slate-500">{{ $g->tugas_tambahan ?? '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <!-- Mobile/Tablet: kartu -->
    <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto lg:hidden">
      @foreach($gurus as $g)
        <div class="flex items-start justify-between gap-3 p-4">
          <div class="min-w-0">
            <p class="truncate font-semibold text-slate-800">{{ $g->nama_guru }}</p>
            <p class="text-xs text-slate-500">Kode: {{ $g->kode_guru }}</p>
          </div>
          <span class="max-w-[45%] shrink-0 truncate rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">{{ $g->tugas_tambahan ?? 'Guru Mapel' }}</span>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Daftar Siswa -->
  <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="p-4 border-b border-slate-200">
      <h4 class="font-bold text-slate-800 text-sm">Daftar Siswa ({{ $totalSiswa }} Siswa)</h4>
    </div>
    <div class="hidden overflow-x-auto max-h-72 lg:block">
      <table class="w-full text-left text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 sticky top-0">
          <tr>
            <th class="px-4 py-2.5">NIS</th>
            <th class="px-4 py-2.5">Nama Siswa</th>
            <th class="px-4 py-2.5">Kelas</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          @forelse($siswas as $s)
            <tr>
              <td class="px-4 py-2 font-semibold">{{ $s->nis }}</td>
              <td class="px-4 py-2">{{ $s->nama_siswa }}</td>
              <td class="px-4 py-2 text-slate-500">{{ $s->nama_kelas }}</td>
            </tr>
          @empty
            <tr><td colspan="3" class="px-4 py-4 text-center text-slate-400">Belum ada data siswa.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="divide-y divide-slate-100 max-h-80 overflow-y-auto lg:hidden">
      @forelse($siswas as $s)
        <div class="flex items-center justify-between gap-3 p-4">
          <div class="min-w-0">
            <p class="truncate font-semibold text-slate-800">{{ $s->nama_siswa }}</p>
            <p class="text-xs text-slate-500">NIS {{ $s->nis }}</p>
          </div>
          <span class="shrink-0 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">{{ $s->nama_kelas }}</span>
        </div>
      @empty
        <p class="p-4 text-center text-xs text-slate-400">Belum ada data siswa.</p>
      @endforelse
    </div>
  </div>

  <!-- Daftar Kelas & Mapel -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="p-4 border-b border-slate-200">
        <h4 class="font-bold text-slate-800 text-sm">Daftar Kelas ({{ $totalKelas }})</h4>
      </div>
      <div class="divide-y divide-slate-100">
        @forelse($kelass as $k)
          <div class="flex items-center justify-between gap-3 p-4 text-sm">
            <span class="font-semibold text-slate-800">Kelas {{ $k->nama_kelas }}</span>
            <span class="text-xs text-slate-500">Wali: {{ $k->wali_kelas ?? '-' }}</span>
          </div>
        @empty
          <p class="p-4 text-center text-xs text-slate-400">Belum ada kelas.</p>
        @endforelse
      </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
      <div class="p-4 border-b border-slate-200">
        <h4 class="font-bold text-slate-800 text-sm">Daftar Mata Pelajaran ({{ $totalMapel }})</h4>
      </div>
      <div class="divide-y divide-slate-100">
        @forelse($mapels as $m)
          <div class="flex items-center justify-between gap-3 p-4 text-sm">
            <span class="font-semibold text-slate-800">{{ $m->nama_mapel }}</span>
            <span class="text-xs text-slate-500">KKM default: {{ $m->kkm_default }}</span>
          </div>
        @empty
          <p class="p-4 text-center text-xs text-slate-400">Belum ada mata pelajaran.</p>
        @endforelse
      </div>
    </div>
  </div>
</section>
