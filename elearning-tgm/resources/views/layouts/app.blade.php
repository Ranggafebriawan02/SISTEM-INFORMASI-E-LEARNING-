<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'SPADA SMA Taruna Gajah Mada Metro')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-[#f4f6f9] text-slate-800 min-h-screen flex flex-col">

  <!-- Navbar Atas -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <button onclick="document.getElementById('mobile-sidebar')?.classList.toggle('hidden')"
          class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Menu">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>

        <div class="flex items-center gap-2.5">
          <div class="w-9 h-9 bg-[#0d3b66] text-amber-300 rounded-lg flex items-center justify-center font-extrabold text-sm shadow-sm">
            TGM
          </div>
          <div class="hidden sm:block">
            <span class="font-extrabold text-sm text-[#0d3b66] block leading-none">SPADA SMA TGM</span>
            <span class="text-[11px] text-slate-500">SMA Taruna Gajah Mada Metro</span>
          </div>
        </div>
      </div>

      <div class="flex items-center gap-3">
        <div class="text-right hidden sm:block">
          <p class="text-xs font-bold text-slate-800 leading-tight">{{ auth()->user()->name }}</p>
          <p class="text-[11px] text-slate-500">{{ ucfirst(auth()->user()->role) }}</p>
        </div>
        <div class="w-9 h-9 rounded-full bg-[#0d3b66] text-white flex items-center justify-center font-bold text-xs">
          {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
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

  <div class="flex-1 max-w-7xl w-full mx-auto flex flex-col lg:flex-row gap-6 p-4 sm:p-6">
    @yield('sidebar')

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

      @yield('content')
    </main>
  </div>

  <footer class="bg-white border-t border-slate-200 py-4 px-4 mt-8">
    <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-slate-500">
      <span><strong>SPADA SMA Taruna Gajah Mada Metro</strong></span>
      <span>© 2026 • Sistem E-Learning Akademik</span>
    </div>
  </footer>
</body>
</html>
