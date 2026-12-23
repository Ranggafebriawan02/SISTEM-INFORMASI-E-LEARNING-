@php
    // Menu navbar Admin (dipisah dari layouts/app.blade.php, isi sama persis)
    $menuItems = [
        ['label' => 'Ringkasan', 'tab' => 'ringkasan', 'icon' => 'layout-dashboard'],
        ['label' => 'Data Guru', 'tab' => 'guru', 'icon' => 'user-check'],
        ['label' => 'Data Siswa', 'tab' => 'siswa', 'icon' => 'users'],
        ['label' => 'Kelas & Wali Kelas', 'tab' => 'kelas', 'icon' => 'school'],
        ['label' => 'Mata Pelajaran', 'tab' => 'mapel', 'icon' => 'book-open'],
        ['label' => 'Pembagian Mengajar', 'tab' => 'pengajaran', 'icon' => 'layers'],
    ];
@endphp

  <!-- Navbar atas: kiri logo + nama sekolah, tengah menu sesuai role, kanan user yang login -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-[72px] flex items-center gap-4 xl:gap-6">

      {{-- Kiri: tombol menu mobile + logo sekolah --}}
      <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <button type="button"
          onclick="document.getElementById('mobile-nav')?.classList.toggle('hidden');"
          class="md:hidden w-11 h-11 -ml-2 flex items-center justify-center rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Buka menu">
          <i data-lucide="menu" class="w-6 h-6" aria-hidden="true"></i>
        </button>

        <a href="{{ $dashUrl }}" class="flex items-center gap-3 shrink-0">
          <img src="{{ asset('images/logotgm.png') }}" alt="Logo SMA Taruna Gajah Mada" width="128" height="128" decoding="async"
               class="w-11 h-11 sm:w-12 sm:h-12 shrink-0 object-contain drop-shadow-sm">
          <span class="hidden sm:block leading-tight min-w-0">
            <span class="block font-bold text-sm text-slate-900 whitespace-nowrap">SMA Taruna Gajah Mada</span>
            <span class="block text-[11px] text-slate-500 whitespace-nowrap">SPADA &mdash; Sistem E-Learning</span>
          </span>
        </a>
      </div>

      {{-- Tengah: menu menyesuaikan role user yang login --}}
      <nav class="hidden md:block flex-1 min-w-0 self-stretch overflow-x-auto no-scrollbar"
           aria-label="Navigasi utama">
        <div class="flex items-center gap-5 lg:gap-7 xl:gap-9 w-max max-w-none mx-auto h-full px-2">
          @foreach($menuItems as $item)
            <a href="{{ $dashUrl }}?tab={{ $item['tab'] }}"
               class="{{ $navLinkCls($tabAktif === $item['tab']) }}">
              <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 mr-1.5" aria-hidden="true"></i>
              {{ $item['label'] }}
            </a>
          @endforeach
        </div>
      </nav>

      {{-- Kanan: nama user yang sedang login, klik untuk menu bawahnya --}}
      <span class="hidden lg:block w-px h-6 bg-slate-200 shrink-0" aria-hidden="true"></span>
      <div class="relative ml-auto md:ml-0 shrink-0">
        <button type="button" id="user-menu-btn" aria-haspopup="true" aria-expanded="false" aria-label="Menu akun {{ $user->name }}"
          class="flex items-center justify-center gap-1 sm:gap-2.5 min-h-[44px] min-w-[44px] p-1.5 sm:py-0 sm:pl-1.5 sm:pr-2.5 rounded-full hover:bg-slate-50 transition">
          <span class="w-9 h-9 rounded-full bg-brand-600 text-white flex items-center justify-center font-semibold text-xs shrink-0">
            {{ $inisialUser }}
          </span>
          <span class="hidden md:block leading-tight text-left min-w-0">
            <span class="block text-sm font-semibold text-slate-900 truncate max-w-[150px]">{{ $user->name }}</span>
            <span class="hidden sm:block text-[11px] text-slate-500">{{ ucfirst($role) }}</span>
          </span>
          <span id="user-menu-chevron" class="inline-flex shrink-0 text-slate-500 transition-transform" aria-hidden="true">
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
          </span>
        </button>

        <div id="user-menu" class="hidden absolute right-0 top-full mt-1.5 sm:mt-2 w-56 sm:w-64 bg-white border border-slate-200 rounded-xl shadow-lg shadow-slate-900/5 py-1.5 sm:py-2 z-50">
          <div class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-slate-100 flex items-center gap-2.5 sm:gap-3">
            <span class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-brand-600 text-white flex items-center justify-center font-semibold text-[11px] sm:text-xs shrink-0">
              {{ $inisialUser }}
            </span>
            <span class="min-w-0 leading-tight">
              <span class="block text-[13px] sm:text-sm font-semibold text-slate-900 truncate">{{ $user->name }}</span>
              <span class="block text-[11px] text-slate-500 truncate">{{ ucfirst($role) }}</span>
              @if(!empty($user->email ?? $user->username))
                <span class="block text-[11px] text-slate-400 truncate">{{ $user->email ?? $user->username }}</span>
              @endif
            </span>
          </div>
          <div class="py-1">
            <a href="{{ $profilUrl }}"
               class="flex items-center gap-2.5 px-3 sm:px-4 py-2 sm:py-2.5 text-[13px] sm:text-sm font-medium transition {{ $tabAktif === 'pengaturan' ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
              <i data-lucide="user" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
              Profil
            </a>
            <a href="{{ $profilUrl }}"
               class="flex items-center gap-2.5 px-3 sm:px-4 py-2 sm:py-2.5 text-[13px] sm:text-sm font-medium transition {{ $tabAktif === 'pengaturan' ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
              <i data-lucide="settings" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
              Pengaturan
            </a>
          </div>
          <div class="border-t border-slate-100 pt-1">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="w-full flex items-center gap-2.5 text-left px-3 sm:px-4 py-2 sm:py-2.5 text-[13px] sm:text-sm font-medium text-brand-700 hover:bg-brand-50 transition">
                <i data-lucide="log-out" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
                Keluar
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Menu mobile -->
    <nav id="mobile-nav"
      class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-2 flex flex-col gap-1"
      aria-label="Navigasi mobile">

      @foreach($menuItems as $item)
        <a href="{{ $dashUrl }}?tab={{ $item['tab'] }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold
           {{ $tabAktif === $item['tab']
                ? 'bg-slate-100 font-bold text-slate-900'
                : 'text-slate-600 hover:bg-slate-50' }}">
            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            {{ $item['label'] }}
        </a>
      @endforeach

      <div class="border-t border-slate-200 mt-1 pt-2 flex flex-col gap-1">
        <a href="{{ $profilUrl }}"
           class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg text-sm font-semibold {{ $tabAktif === 'pengaturan' ? 'bg-slate-100 font-bold text-slate-900' : 'text-slate-600 hover:bg-slate-50' }}">
          <i data-lucide="user" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
          Profil
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full flex items-center gap-2.5 text-left px-3 py-2.5 rounded-lg text-sm font-semibold text-brand-700 hover:bg-brand-50">
            <i data-lucide="log-out" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
            Keluar
          </button>
        </form>
      </div>
    </nav>

    <script>
      (function () {
        var btn = document.getElementById('user-menu-btn');
        var menu = document.getElementById('user-menu');
        var chevron = document.getElementById('user-menu-chevron');
        if (!btn || !menu) return;
        function closeMenu() {
          menu.classList.add('hidden');
          chevron && chevron.classList.remove('rotate-180');
          btn.setAttribute('aria-expanded', 'false');
        }
        btn.addEventListener('click', function (e) {
          e.stopPropagation();
          var isOpen = menu.classList.toggle('hidden') === false;
          chevron && chevron.classList.toggle('rotate-180', isOpen);
          btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
        document.addEventListener('click', function (e) {
          if (!menu.contains(e.target)) closeMenu();
        });
        document.addEventListener('keydown', function (e) {
          if (e.key === 'Escape') closeMenu();
        });
      })();
    </script>
  </header>
