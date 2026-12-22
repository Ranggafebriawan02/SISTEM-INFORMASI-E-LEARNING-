@php
    // Menu navbar Guru (dipisah dari layouts/app.blade.php, isi sama persis)
    $menuItems = [
        ['label' => 'Dashboard', 'tab' => 'dashboard'],
        ['label' => 'Wali Kelas', 'tab' => 'wali-kelas'],
        ['label' => 'Kelas', 'tab' => 'kelas'],
        ['label' => 'Data Siswa', 'tab' => 'siswa'],
        ['label' => 'Nilai', 'tab' => 'nilai'],
        ['label' => 'Remedial', 'tab' => 'remedial'],
    ];

    // Menu Wali Kelas hanya untuk guru yang ditunjuk Admin sebagai wali kelas.
    // Satu guru hanya memegang satu kelas perwalian (kelas.wali_kelas_id).
    if ($role === 'guru') {
        $menuItems = array_values(array_filter($menuItems, fn ($m) => $m['tab'] !== 'wali-kelas'));
        $guruIdLogin = $user->guru?->id;
        if ($guruIdLogin && \App\Models\Kelas::where('wali_kelas_id', $guruIdLogin)->exists()) {
            array_splice($menuItems, 1, 0, [['label' => 'Wali Kelas', 'tab' => 'wali-kelas']]);
        }
    }
@endphp

  <!-- Navbar atas: kiri logo + nama sekolah, tengah menu sesuai role, kanan user yang login -->
  <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-[72px] flex items-center gap-4 xl:gap-6">

      {{-- Kiri: tombol menu mobile + logo sekolah --}}
      <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <button type="button"
          onclick="document.getElementById('mobile-nav')?.classList.toggle('hidden');"
          class="md:hidden w-11 h-11 -ml-2 flex items-center justify-center rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Buka menu">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>

        <a href="{{ $dashUrl }}" class="flex items-center gap-2.5 shrink-0">
          <img src="{{ asset('images/logogjahmada.jpeg') }}" alt="Logo SMA Taruna Gajah Mada"
               class="w-10 h-10 sm:w-11 sm:h-11 shrink-0 rounded-lg object-contain bg-black ring-1 ring-slate-200">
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
              {{ $item['label'] }}
            </a>
          @endforeach
        </div>
      </nav>

      {{-- Kanan: nama user yang sedang login, klik untuk menu bawahnya --}}
      <span class="hidden lg:block w-px h-6 bg-slate-200 shrink-0" aria-hidden="true"></span>
      <div class="relative ml-auto md:ml-0 shrink-0">
        <button type="button" id="user-menu-btn" aria-haspopup="true" aria-expanded="false"
          class="flex items-center gap-2.5 min-h-[44px] pl-1.5 pr-2 sm:pr-2.5 rounded-full hover:bg-slate-50 transition">
          <span class="w-9 h-9 rounded-full bg-indigo-600 text-white flex items-center justify-center font-semibold text-xs shrink-0">
            {{ $inisialUser }}
          </span>
          <span class="leading-tight text-left min-w-0">
            <span class="block text-sm font-semibold text-slate-900 truncate max-w-[90px] sm:max-w-[150px]">{{ $user->name }}</span>
            <span class="hidden sm:block text-[11px] text-slate-500">{{ ucfirst($role) }}</span>
          </span>
          <svg id="user-menu-chevron" class="w-4 h-4 shrink-0 text-slate-500 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
          </svg>
        </button>

        <div id="user-menu" class="hidden absolute right-0 top-full mt-2 w-64 bg-white border border-slate-200 rounded-xl shadow-lg shadow-slate-900/5 py-2 z-50">
          <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-3">
            <span class="w-10 h-10 rounded-full bg-indigo-600 text-white flex items-center justify-center font-semibold text-xs shrink-0">
              {{ $inisialUser }}
            </span>
            <span class="min-w-0 leading-tight">
              <span class="block text-sm font-semibold text-slate-900 truncate">{{ $user->name }}</span>
              <span class="block text-[11px] text-slate-500 truncate">{{ ucfirst($role) }}</span>
              @if(!empty($user->email ?? $user->username))
                <span class="block text-[11px] text-slate-400 truncate">{{ $user->email ?? $user->username }}</span>
              @endif
            </span>
          </div>
          <a href="{{ $profilUrl }}"
             class="flex items-center px-4 py-2.5 text-sm font-medium transition {{ $tabAktif === 'pengaturan' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
            Profil
          </a>
          <a href="{{ $profilUrl }}"
             class="flex items-center px-4 py-2.5 text-sm font-medium transition {{ $tabAktif === 'pengaturan' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
            Pengaturan
          </a>
          <div class="border-t border-slate-100 mt-1 pt-1">
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="w-full text-left px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 transition">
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
           class="px-3 py-2.5 rounded-lg text-sm font-semibold
           {{ $tabAktif === $item['tab']
                ? 'bg-slate-100 font-bold text-slate-900'
                : 'text-slate-600 hover:bg-slate-50' }}">
            {{ $item['label'] }}
        </a>
      @endforeach

      <div class="border-t border-slate-200 mt-1 pt-2 flex flex-col gap-1">
        <a href="{{ $profilUrl }}"
           class="px-3 py-2.5 rounded-lg text-sm font-semibold {{ $tabAktif === 'pengaturan' ? 'bg-slate-100 font-bold text-slate-900' : 'text-slate-600 hover:bg-slate-50' }}">
          Profil
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="w-full text-left px-3 py-2.5 rounded-lg text-sm font-semibold text-red-600 hover:bg-red-50">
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
