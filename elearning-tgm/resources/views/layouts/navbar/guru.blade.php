@php
    // Menu navbar Guru (dipisah dari layouts/app.blade.php, isi sama persis)
    $menuItems = [
        ['label' => 'Dashboard', 'tab' => 'dashboard', 'icon' => 'layout-dashboard'],
        ['label' => 'Wali Kelas', 'tab' => 'wali-kelas', 'icon' => 'user-check'],
        ['label' => 'Kelas', 'tab' => 'kelas', 'icon' => 'school'],
        ['label' => 'Data Siswa', 'tab' => 'siswa', 'icon' => 'users'],
        ['label' => 'Nilai', 'tab' => 'nilai', 'icon' => 'clipboard-list'],
        ['label' => 'Remedial', 'tab' => 'remedial', 'icon' => 'clipboard-check'],
    ];

    // Menu Wali Kelas hanya untuk guru yang ditunjuk Admin sebagai wali kelas.
    // Satu guru hanya memegang satu kelas perwalian (kelas.wali_kelas_id).
    if ($role === 'guru') {
        $menuItems = array_values(array_filter($menuItems, fn ($m) => $m['tab'] !== 'wali-kelas'));
        $guruIdLogin = $user->guru?->id;
        if ($guruIdLogin && \App\Models\Kelas::where('wali_kelas_id', $guruIdLogin)->exists()) {
            array_splice($menuItems, 1, 0, [['label' => 'Wali Kelas', 'tab' => 'wali-kelas', 'icon' => 'user-check']]);
        }
    }
@endphp

  <!-- Navbar atas: kiri logo + nama sekolah, tengah menu sesuai role, kanan user yang login -->
  <header class="bg-white border-b border-stone-200 sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 md:h-[72px] flex items-center gap-4 xl:gap-6">

      {{-- Kiri: logo sekolah --}}
      <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        <a href="{{ $dashUrl }}" class="flex items-center gap-3 shrink-0">
          <img src="{{ asset('images/logotgm.png') }}" alt="Logo SMA Taruna Gajah Mada" width="128" height="128" decoding="async"
               class="w-11 h-11 sm:w-12 sm:h-12 shrink-0 object-contain drop-shadow-sm">
          <span class="hidden sm:block leading-tight min-w-0">
            <span class="block font-bold text-sm text-stone-900 whitespace-nowrap">SMA Taruna Gajah Mada</span>
            <span class="block text-[11px] text-stone-500 whitespace-nowrap">SPADA &mdash; Sistem E-Learning</span>
          </span>
        </a>
      </div>

      {{-- Tengah: menu menyesuaikan role user yang login --}}
      <nav class="hidden md:block flex-1 min-w-0 self-stretch overflow-x-auto no-scrollbar"
           aria-label="Navigasi utama">
        <div class="flex items-center gap-5 lg:gap-7 xl:gap-9 w-max max-w-none mx-auto h-full px-2">
          @foreach($menuItems as $item)
            @php $menuAktif = $tabAktif === $item['tab']; @endphp
            <a href="{{ $dashUrl }}?tab={{ $item['tab'] }}"
               @if($menuAktif) aria-current="page" @endif
               class="{{ $navLinkCls($menuAktif) }}{{ $menuAktif ? ' underline decoration-brand-600 decoration-2 underline-offset-[10px]' : '' }}">
              <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0 mr-1.5" aria-hidden="true"></i>
              {{ $item['label'] }}
            </a>
          @endforeach
        </div>
      </nav>

      {{-- Kanan: nama user yang sedang login, klik untuk menu bawahnya --}}
      <span class="hidden lg:block w-px h-6 bg-stone-200 shrink-0" aria-hidden="true"></span>
      <div class="relative ml-auto md:ml-0 shrink-0">
        <button type="button" id="user-menu-btn" aria-haspopup="true" aria-expanded="false" aria-label="Menu akun {{ $user->name }}"
          class="flex items-center justify-center gap-1 sm:gap-2.5 min-h-[44px] min-w-[44px] p-1.5 sm:py-0 sm:pl-1.5 sm:pr-2.5 rounded-full hover:bg-stone-50 transition">
          <span class="w-9 h-9 rounded-full bg-brand-600 text-white flex items-center justify-center font-semibold text-xs shrink-0">
            {{ $inisialUser }}
          </span>
          <span class="hidden md:block leading-tight text-left min-w-0">
            <span class="block text-sm font-semibold text-stone-900 truncate max-w-[170px]">{{ $user->name }}</span>
            <span class="hidden sm:block text-[11px] text-stone-500">{{ ucfirst($role) }}</span>
          </span>
          <span id="user-menu-chevron" class="inline-flex shrink-0 text-stone-500 transition-transform" aria-hidden="true">
            <i data-lucide="chevron-down" class="w-3.5 h-3.5 sm:w-4 sm:h-4"></i>
          </span>
        </button>

        <div id="user-menu" class="hidden absolute right-0 top-full mt-1.5 sm:mt-2 w-56 sm:w-64 bg-white border border-stone-200 rounded-xl shadow-lg shadow-stone-900/5 py-1.5 sm:py-2 z-50">
          <div class="px-3 py-2.5 sm:px-4 sm:py-3 border-b border-stone-100 flex items-center gap-2.5 sm:gap-3">
            <span class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-brand-600 text-white flex items-center justify-center font-semibold text-[11px] sm:text-xs shrink-0">
              {{ $inisialUser }}
            </span>
            <span class="min-w-0 leading-tight">
              <span class="block text-[13px] sm:text-sm font-semibold text-stone-900 truncate">{{ $user->name }}</span>
              <span class="block text-[11px] text-stone-500 truncate">{{ ucfirst($role) }}</span>
              @if(!empty($user->email ?? $user->username))
                <span class="block text-[11px] text-stone-400 truncate">{{ $user->email ?? $user->username }}</span>
              @endif
            </span>
          </div>
          <div class="py-1">
            <a href="{{ $profilUrl }}"
               class="flex items-center gap-2.5 px-3 sm:px-4 py-2 sm:py-2.5 text-[13px] sm:text-sm font-medium transition {{ $tabAktif === 'pengaturan' ? 'bg-brand-50 text-brand-700' : 'text-stone-700 hover:bg-stone-50 hover:text-stone-900' }}">
              <i data-lucide="user" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
              Profil
            </a>
            <a href="{{ $profilUrl }}"
               class="flex items-center gap-2.5 px-3 sm:px-4 py-2 sm:py-2.5 text-[13px] sm:text-sm font-medium transition {{ $tabAktif === 'pengaturan' ? 'bg-brand-50 text-brand-700' : 'text-stone-700 hover:bg-stone-50 hover:text-stone-900' }}">
              <i data-lucide="settings" class="w-4 h-4 shrink-0" aria-hidden="true"></i>
              Pengaturan
            </a>
          </div>
          <div class="border-t border-stone-100 pt-1">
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

  {{-- Navigasi utama saat dibuka di HP: bar bawah yang mudah dijangkau --}}
  @include('layouts.navbar.bottom')

