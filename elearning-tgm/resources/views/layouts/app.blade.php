<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'SPADA SMA Taruna Gajah Mada Metro')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style type="text/tailwindcss">
    @layer components {
      .card { background:#fff; border:1px solid #E2E8F0; border-radius:12px; box-shadow:0 1px 2px rgba(15,23,42,.04); }
      /* judul kartu menjadi strip header */
      .card.p-5 > h3:first-child { margin:-1.25rem -1.25rem .25rem; padding:1rem 1.25rem; border-bottom:1px solid #E2E8F0; font-size:1rem; }
      .card.p-4 > h4:first-child { margin:-1rem -1rem .25rem; padding:.875rem 1rem; border-bottom:1px solid #E2E8F0; }
      .btn-primary { @apply inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition; }
      .btn-primary.btn-sm { @apply min-h-[36px] px-3 text-xs; }
      .btn-danger-ghost { @apply inline-flex items-center min-h-[36px] px-3 rounded-lg border border-red-200 text-red-700 text-xs font-semibold hover:bg-red-50 transition; }
      .btn-ghost { @apply inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg border border-slate-300 text-slate-700 text-sm font-semibold hover:bg-slate-50 transition; }

      body { font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; }
      .no-scrollbar { scrollbar-width: none; }
      .no-scrollbar::-webkit-scrollbar { display: none; }

      /* Pill sub-navigasi (pola yang sama di semua role, seperti halaman Siswa) */
      .pill-nav { @apply inline-flex items-center min-h-[36px] px-4 rounded-full text-xs font-semibold whitespace-nowrap transition; }
      .pill-nav-active { @apply bg-indigo-600 text-white; }
      .pill-nav-idle { @apply border border-slate-200 bg-white text-slate-700 hover:bg-slate-50; }

      main table { width:100%; border-collapse:collapse; font-size:.875rem; min-width:36rem; }
      main thead { background:#F8FAFC; }
      main th { padding:.75rem 1rem; text-align:left; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.04em; color:#64748B; white-space:nowrap; }
      main td { padding:.75rem 1rem; vertical-align:middle; }
      main tbody tr:hover { background:#F8FAFC; }

      main :is(input,select,textarea):not([type=checkbox],[type=radio],[type=file],[type=hidden],[type=submit]):not(td *, details *) {
        min-height:44px; padding-left:.75rem; padding-right:.75rem; border:1px solid #CBD5E1; border-radius:.5rem; background:#fff; font-size:.875rem; }
      main textarea:not(td *, details *) { padding-top:.625rem; padding-bottom:.625rem; }
      main :is(input,select,textarea):focus { outline:2px solid #4F46E5; outline-offset:0; border-color:#4F46E5; }
      main input[type=file] { font-size:.8125rem; }

      main details > summary { display:inline-flex; align-items:center; min-height:36px; padding:0 .75rem; border:1px solid #C7D2FE; border-radius:.5rem; background:#EEF2FF; color:#4338CA; font-size:.75rem; font-weight:600; cursor:pointer; list-style:none; }
      main details > summary::-webkit-details-marker { display:none; }
    }
  </style>
</head>
<body class="bg-[#F5F6FA] text-slate-800 min-h-screen flex flex-col">

  @php
    $user = auth()->user();
    $role = $user->role;

    $dashUrl = \Illuminate\Support\Facades\Route::has($role . '.dashboard')
        ? route($role . '.dashboard')
        : url('/');

    // Tab Profil & Pengaturan (satu halaman di semua role)
    $profilUrl = $dashUrl . '?tab=pengaturan';

    // Inisial avatar dari dua kata pertama nama user
    $inisialUser = collect(preg_split('/\s+/', trim((string) $user->name)))->filter()->take(2)
        ->map(fn ($kata) => strtoupper(substr($kata, 0, 1)))->implode('') ?: '?';

    $tabAktif = $tab ?? request('tab', 'dashboard');

    // Menu navbar: teks polos, menu aktif cukup ditebalkan (tanpa garis bawah/pill)
    $navLinkCls = fn (bool $active) => $active
        ? 'flex items-center text-[15px] font-bold text-slate-900 whitespace-nowrap transition'
        : 'flex items-center text-[15px] font-medium text-slate-500 hover:text-slate-900 whitespace-nowrap transition';

    // Menu navbar dipisah ke layouts/navbar/{admin,guru,siswa}.blade.php sesuai role user.
@endphp

  {{-- Navbar dipisah per role user: admin, guru, siswa (logika menu ada di file masing-masing) --}}
  @if($role === 'admin')
    @include('layouts.navbar.admin')
  @elseif($role === 'guru')
    @include('layouts.navbar.guru')
  @elseif($role === 'siswa')
    @include('layouts.navbar.siswa')
  @endif

  <!-- Subnav opsional dari halaman -->
  @yield('subnav')

  <!-- Banner + judul halaman -->
  <div class="bg-indigo-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-5 pb-24 sm:pb-28">
      <nav class="text-sm font-medium text-indigo-100 flex flex-wrap items-center gap-x-2" aria-label="Breadcrumb">
        <a href="{{ $dashUrl }}" class="hover:underline">Dasbor</a>
        <span aria-hidden="true">/</span>
        <span>@yield('breadcrumb', ucfirst($role))</span>
      </nav>
      <h1 class="mt-3 text-2xl sm:text-3xl font-bold text-white">@yield('page_title', 'Dasbor ' . ucfirst($role))</h1>
      @hasSection('page_subtitle')
        <p class="mt-1 text-sm text-indigo-100">@yield('page_subtitle')</p>
      @endif
    </div>
  </div>

  <!-- Konten menumpang di atas banner -->
  <div class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 -mt-16 sm:-mt-20 relative z-10 pb-6">
    <main class="min-w-0 space-y-5">
      @if(session('success'))
        <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm shadow-sm">
          {{ session('success') }}
        </div>
      @endif
      @if($errors->any())
        <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm shadow-sm">
          {{ $errors->first() }}
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <footer class="bg-white border-t border-slate-200 py-4 px-4 sm:px-6">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
      <span><strong class="text-slate-700">SPADA SMA Taruna Gajah Mada Metro</strong></span>
      <span>© 2026 • Sistem E-Learning Akademik</span>
    </div>
  </footer>
</body>
</html>
