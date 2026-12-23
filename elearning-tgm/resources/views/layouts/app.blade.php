<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>@yield('title', 'SPADA SMA Taruna Gajah Mada Metro')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
  // Guru & siswa memakai menu bawah di HP; beri ruang agar konten/footer tidak tertutup menu.
  $pakaiMenuBawah = in_array(auth()->user()?->role, ['guru', 'siswa'], true);
@endphp
<body class="bg-paper text-stone-800 min-h-screen flex flex-col {{ $pakaiMenuBawah ? 'pb-[calc(5rem+env(safe-area-inset-bottom))] md:pb-0' : '' }}">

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
        ? 'flex items-center text-[15px] font-bold text-stone-900 whitespace-nowrap transition'
        : 'flex items-center text-[15px] font-medium text-stone-500 hover:text-stone-900 whitespace-nowrap transition';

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

  <!-- Judul halaman: satu judul di atas latar paper, garis emas tipis di bawahnya -->
  <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 pt-6 sm:pt-8">
    <div class="border-b-2 border-gold pb-3">
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-stone-900">@yield('page_title', 'Dasbor ' . ucfirst($role))</h1>
      @hasSection('page_subtitle')
        <p class="mt-1 text-sm text-stone-600">@yield('page_subtitle')</p>
      @endif
    </div>
  </div>

  <!-- Subnav opsional dari halaman -->
  @yield('subnav')

  <!-- Konten -->
  <div class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 pt-5 pb-6">
    <main class="min-w-0 space-y-5">
      @if(session('success'))
        <div class="p-3.5 rounded-xl bg-success-50 border border-success-700/20 text-success-800 text-sm shadow-sm">
          {{ session('success') }}
        </div>
      @endif
      @if($errors->any())
        <div class="p-3.5 rounded-xl bg-brand-50 border border-brand-200 text-brand-700 text-sm shadow-sm">
          {{ $errors->first() }}
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <footer class="bg-white border-t border-stone-200 py-4 px-4 sm:px-6">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-stone-500">
      <span><strong class="text-stone-700">SPADA SMA Taruna Gajah Mada Metro</strong></span>
      <span>© 2026 • Sistem E-Learning Akademik</span>
    </div>
  </footer>

</body>
</html>
