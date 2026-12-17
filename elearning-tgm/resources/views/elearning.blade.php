<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SPADA SMA Taruna Gajah Mada Metro — E-Learning</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-[#f4f6f9] text-slate-800 min-h-screen flex flex-col">

@if(!$user)
  <!-- ==================== HALAMAN LOGIN BERGAYA SPADA ==================== -->
  <div class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-[#0d3b66] via-[#144d82] to-[#0a2a4a]">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2 border border-slate-200">
      <!-- Panel Kiri: Identitas SPADA Sekolah -->
      <div class="bg-[#0d3b66] text-white p-7 sm:p-9 flex flex-col justify-between relative overflow-hidden">
        <div class="absolute -right-12 -top-12 w-48 h-48 bg-amber-400/10 rounded-full"></div>
        <div class="relative z-10 space-y-5">
          <div class="flex items-center gap-3.5">
            <div class="w-14 h-14 shrink-0 bg-white text-[#0d3b66] rounded-xl flex items-center justify-center shadow-lg font-extrabold text-xl">
              TGM
            </div>
            <div>
              <span class="text-[11px] uppercase tracking-widest text-amber-300 font-bold">SPADA E-Learning</span>
              <h1 class="text-lg sm:text-xl font-extrabold leading-snug">SMA TARUNA GAJAH MADA METRO</h1>
            </div>
          </div>

          <p class="text-xs sm:text-sm text-blue-100 leading-relaxed border-t border-white/15 pt-4">
            Sistem Pembelajaran Daring Terpadu untuk Guru dan Siswa SMA Taruna Gajah Mada Metro. Akses materi, tugas, kuis online, dan rekap nilai rapor secara otomatis.
          </p>

          <div class="bg-white/10 border border-white/15 rounded-xl p-3.5 text-xs space-y-1 text-blue-100">
            <p><strong class="text-amber-300">Alamat:</strong> Kec. Metro Barat, Kota Metro, Lampung</p>
            <p><strong class="text-amber-300">Kepala Sekolah:</strong> Zaenudin, M.Pd.I</p>
          </div>
        </div>

        <p class="relative z-10 text-[11px] text-blue-200/80 mt-6">
          © 2026 SPADA SMA Taruna Gajah Mada Metro
        </p>
      </div>

      <!-- Panel Kanan: Form Login -->
      <div class="p-7 sm:p-9 flex flex-col justify-center bg-white">
        <div class="mb-5">
          <h2 class="text-xl font-bold text-slate-900">Masuk ke SPADA</h2>
          <p class="text-xs text-slate-500 mt-1">Gunakan NIS (Siswa), Kode Guru, atau akun Admin/TU.</p>
        </div>

        @if($errors->any())
          <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
            {{ $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
          @csrf
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Username / NIS / Kode Guru</label>
            <input type="text" name="username" value="guru matematika" required
              class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d3b66]" />
          </div>
          <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
            <input type="password" name="password" value="123456" required
              class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d3b66]" />
          </div>
          <button type="submit"
            class="w-full bg-[#0d3b66] hover:bg-[#144d82] text-white font-bold py-2.5 rounded-lg transition shadow-sm">
            Masuk
          </button>
        </form>

        <div class="mt-5 p-3 bg-slate-50 rounded-lg border border-slate-200 text-xs text-slate-600 space-y-1">
          <p class="font-bold text-slate-700">Akun Uji Coba (Password: <code>123456</code>):</p>
          <p>• <strong>Guru:</strong> <code>guru matematika</code>, <code>guru informatika</code>, <code>guru kimia</code>, <code>guru bahasa indonesia</code>, <code>guru bahasa inggris</code></p>
          <p>• <strong>Siswa:</strong> <code>siswa</code> (Budi) | <code>siswa1</code> (Ahmad) | atau pakai NIS</p>
          <p>• <strong>Admin / Guru TIK:</strong> <code>admin</code></p>
        </div>
      </div>
    </div>
  </div>
@else
  <!-- ==================== NAVBAR ATAS BERGAYA SPADA / MOODLE ==================== -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
      <!-- Kiri: Toggle Sidebar Mobile + Logo -->
      <div class="flex items-center gap-3">
        <button onclick="document.getElementById('mobile-sidebar').classList.toggle('hidden')"
          class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Menu">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>

        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
          <div class="w-9 h-9 bg-[#0d3b66] text-amber-300 rounded-lg flex items-center justify-center font-extrabold text-sm shadow-sm">
            TGM
          </div>
          <div class="hidden sm:block">
            <span class="font-extrabold text-sm text-[#0d3b66] block leading-none">SPADA SMA TGM</span>
            <span class="text-[11px] text-slate-500">SMA Taruna Gajah Mada Metro</span>
          </div>
        </a>
      </div>

      <!-- Tengah: Info Periode Akademik -->
      @if($selectedTa)
        <div class="hidden md:flex items-center gap-2 bg-blue-50 border border-blue-200 text-[#0d3b66] px-3 py-1.5 rounded-full text-xs font-semibold">
          <span>📅 TA {{ $selectedTa->tahun_ajaran }} • Semester {{ $selectedTa->semester }}</span>
        </div>
      @endif

      <!-- Kanan: Profil User & Keluar -->
      <div class="flex items-center gap-3">
        <div class="text-right hidden sm:block">
          <p class="text-xs font-bold text-slate-800 leading-tight">{{ $user->name }}</p>
          <p class="text-[11px] text-slate-500">{{ $user->role === 'admin' ? 'Admin / Guru TIK' : ucfirst($user->role) }}</p>
        </div>
        <div class="w-9 h-9 rounded-full bg-[#0d3b66] text-white flex items-center justify-center font-bold text-xs">
          {{ strtoupper(substr($user->name, 0, 2)) }}
        </div>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="text-xs bg-red-50 hover:bg-red-100 text-red-700 font-semibold px-3 py-1.5 rounded-lg border border-red-200 transition">
            Keluar
          </button>
        </form>
      </div>
    </div>
  </header>

  <!-- ==================== BODY LAYOUT: SIDEBAR + KONTEN UTAMA ==================== -->
  <div class="flex-1 max-w-7xl w-full mx-auto flex flex-col lg:flex-row gap-6 p-4 sm:p-6">

    <!-- Sidebar Kiri (Desktop selalu tampil, Mobile toggleable) -->
    <aside id="mobile-sidebar" class="hidden lg:block w-full lg:w-64 shrink-0 space-y-4">
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 space-y-2">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-2">Navigasi SPADA</p>
        <a href="?tab=dashboard&id_tahun_ajaran={{ $selectedTa->id_tahun_ajaran ?? '' }}"
          class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'dashboard' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
          <span>🏠</span> Dashboard
        </a>
        @if($user->role !== 'admin')
          <a href="?tab=materi&id_tahun_ajaran={{ $selectedTa->id_tahun_ajaran ?? '' }}"
            class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'materi' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
            <span>📚</span> Materi & Literasi
          </a>
          <a href="?tab=tugas&id_tahun_ajaran={{ $selectedTa->id_tahun_ajaran ?? '' }}"
            class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'tugas' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
            <span>📝</span> Tugas
          </a>
          <a href="?tab=kuis&id_tahun_ajaran={{ $selectedTa->id_tahun_ajaran ?? '' }}"
            class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'kuis' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
            <span>⏱️</span> Kuis Online
          </a>
          @if($user->role === 'guru')
            <a href="?tab=siswa&id_tahun_ajaran={{ $selectedTa->id_tahun_ajaran ?? '' }}"
              class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'siswa' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
              <span>👥</span> Daftar Siswa
            </a>
          @endif
        @endif
        @if($user->role === 'siswa')
          <a href="?tab=nilai&id_tahun_ajaran={{ $selectedTa->id_tahun_ajaran ?? '' }}"
            class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium {{ $tab === 'nilai' ? 'bg-[#0d3b66] text-white' : 'text-slate-700 hover:bg-slate-100' }}">
            <span>📊</span> Nilai & Remedial
          </a>
        @endif
      </div>

      <!-- Info Sekolah Ringkas -->
      <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-4 text-xs text-slate-600 space-y-1.5">
        <p class="font-bold text-slate-800">SMA Taruna Gajah Mada</p>
        <p>Portal Pembelajaran Daring (SPADA) berbasis Laravel 12 & MySQL.</p>
      </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex-1 min-w-0 space-y-5">
      @if(session('success'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border-l-4 border-emerald-600 text-emerald-900 text-sm shadow-sm">
          {{ session('success') }}
        </div>
      @endif
      @if($errors->any())
        <div class="p-3.5 rounded-xl bg-red-50 border-l-4 border-red-600 text-red-800 text-sm shadow-sm">
          {{ $errors->first() }}
        </div>
      @endif

      @if($user->role === 'siswa')
        @include('partials.siswa')
      @elseif($user->role === 'guru')
        @include('partials.guru')
      @elseif($user->role === 'admin')
        @include('partials.admin')
      @endif
    </main>
  </div>

  <footer class="bg-white border-t border-slate-200 py-4 px-4 mt-8">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
      <span><strong>SPADA SMA Taruna Gajah Mada Metro</strong></span>
      <span>© 2026 • Tahun Ajaran {{ $aktifTa->tahun_ajaran ?? '2026/2027' }} ({{ $aktifTa->semester ?? 'Ganjil' }})</span>
    </div>
  </footer>
@endif

</body>
</html>
