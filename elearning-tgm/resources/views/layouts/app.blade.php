<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <title>@yield('title', 'SPADA SMA Taruna Gajah Mada Metro')</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          brand: {
            50:'#FCEEEE',100:'#F9DCDD',200:'#F3BEBF',300:'#EB8F91',400:'#EC4649',
            500:'#DA161A',600:'#B91316',700:'#990F12',800:'#790C0E',900:'#58090A'
          },
          gold: { DEFAULT:'#F8D60B', ink:'#3A2E00' },
          success: {
            50:'#F1F9F2',100:'#E3F3E5',700:'#2E7B37',800:'#24612B',900:'#1A4720'
          },
          paper: '#FAF8F5'
        }
      }
    }
  }
</script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/filepond@4.31.1/dist/filepond.min.css" />
  <style type="text/tailwindcss">
    @layer components {
      .card { background:#fff; border:1px solid #E7E5E4; border-radius:12px; box-shadow:0 1px 2px rgba(28,25,23,.05); }
      /* judul kartu menjadi strip header */
      .card.p-5 > h3:first-child { margin:-1.25rem -1.25rem .25rem; padding:1rem 1.25rem; border-bottom:1px solid #E7E5E4; font-size:1rem; }
      .card.p-4 > h4:first-child { margin:-1rem -1rem .25rem; padding:.875rem 1rem; border-bottom:1px solid #E7E5E4; }
      .btn-primary { @apply inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold transition; }
      .btn-primary.btn-sm { @apply min-h-[36px] px-3 text-xs; }
      .btn-danger-ghost { @apply inline-flex items-center min-h-[36px] px-3 rounded-lg border border-brand-200 text-brand-700 text-xs font-semibold hover:bg-brand-50 transition; }
      .btn-ghost { @apply inline-flex items-center justify-center min-h-[44px] px-4 rounded-lg border border-stone-300 text-stone-700 text-sm font-semibold hover:bg-stone-50 transition; }

      body { font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif; }
      .no-scrollbar { scrollbar-width: none; }
      .no-scrollbar::-webkit-scrollbar { display: none; }

      /* Pill sub-navigasi (pola yang sama di semua role, seperti halaman Siswa) */
      .pill-nav { @apply inline-flex items-center min-h-[36px] px-4 rounded-full text-xs font-semibold whitespace-nowrap transition; }
      .pill-nav-active { @apply bg-brand-600 text-white; }
      .pill-nav-idle { @apply border border-stone-200 bg-white text-stone-700 hover:bg-stone-50; }

      main table { width:100%; border-collapse:collapse; font-size:.875rem; min-width:36rem; }
      main thead { background:#FAF9F7; }
      main th { padding:.75rem 1rem; text-align:left; font-size:.75rem; font-weight:600; text-transform:uppercase; letter-spacing:.04em; color:#57534E; white-space:nowrap; }
      main td { padding:.75rem 1rem; vertical-align:middle; }
      main tbody tr:hover { background:#FAF9F7; }

      main :is(input,select,textarea):not([type=checkbox],[type=radio],[type=file],[type=hidden],[type=submit]):not(td *, details *) {
        min-height:44px; padding-left:.75rem; padding-right:.75rem; border:1px solid #D6D3D1; border-radius:.5rem; background:#fff; font-size:.875rem; }
      main textarea:not(td *, details *) { padding-top:.625rem; padding-bottom:.625rem; }
      main :is(input,select,textarea):focus { outline:2px solid #B91316; outline-offset:0; border-color:#B91316; }
      main input[type=file] { font-size:.8125rem; }

      main details > summary { display:inline-flex; align-items:center; min-height:36px; padding:0 .75rem; border:1px solid #F3BEBF; border-radius:.5rem; background:#FCEEEE; color:#990F12; font-size:.75rem; font-weight:600; cursor:pointer; list-style:none; }
      main details > summary::-webkit-details-marker { display:none; }
    }
  </style>
  <style>
    /* FilePond disesuaikan dengan gaya form aplikasi */
    .filepond--root { margin-bottom: 0; font-family: inherit; }
    .filepond--panel-root { background-color: #FAF9F7; border: 1px dashed #D6D3D1; border-radius: .5rem; }
    .filepond--drop-label { min-height: 72px; padding: .5rem .75rem; color: #57534E; font-size: .75rem; }
    .filepond--drop-label label { cursor: pointer; }
    .filepond--label-action { color: #990F12; font-weight: 600; text-decoration: none; }
    .filepond--label-action:hover { text-decoration: underline; }
    .filepond--root:hover .filepond--panel-root { border-color: #B91316; }
    .filepond--item-panel { background-color: #57534E; border-radius: .5rem; }
    .filepond--file { font-size: .75rem; }
    .filepond--list-scroller { margin-top: 0; }
  </style>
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

  {{-- Ikon Lucide (versi di-pin) --}}
  <script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js"></script>
  <script>
    (function () {
      function renderIcons() {
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
          window.lucide.createIcons();
        }
      }
      window.renderIcons = renderIcons;
      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', renderIcons);
      } else {
        renderIcons();
      }
    })();
  </script>

  {{-- Unggah berkas: FilePond + validasi tipe & ukuran (5MB) --}}
  <script src="https://cdn.jsdelivr.net/npm/filepond@4.31.1/dist/filepond.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/filepond-plugin-file-validate-type@1.2.9/dist/filepond-plugin-file-validate-type.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/filepond-plugin-file-validate-size@2.2.8/dist/filepond-plugin-file-validate-size.min.js"></script>
  <script>
    (function () {
      if (!window.FilePond) return;

      FilePond.registerPlugin(FilePondPluginFileValidateType, FilePondPluginFileValidateSize);

      var mimeByExt = {
        pdf: 'application/pdf',
        doc: 'application/msword',
        docx: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ppt: 'application/vnd.ms-powerpoint',
        pptx: 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        jpg: 'image/jpeg',
        jpeg: 'image/jpeg',
        png: 'image/png'
      };

      var tipeMateri = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'image/jpeg',
        'image/png'
      ];

      var tipeTugas = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg',
        'image/png'
      ];

      FilePond.setOptions({
        storeAsFile: true,
        allowMultiple: false,
        maxFiles: 1,
        maxFileSize: '5MB',
        credits: false,
        labelIdle: 'Tarik & lepas berkas atau <span class="filepond--label-action">pilih berkas</span>',
        labelFileTypeNotAllowed: 'Format berkas tidak didukung',
        fileValidateTypeLabelExpectedTypes: 'Gunakan: {allTypes}.',
        fileValidateTypeLabelExpectedTypesMap: {
          'application/pdf': 'PDF',
          'application/msword': 'DOC',
          'application/vnd.openxmlformats-officedocument.wordprocessingml.document': 'DOCX',
          'application/vnd.ms-powerpoint': 'PPT',
          'application/vnd.openxmlformats-officedocument.presentationml.presentation': 'PPTX',
          'image/jpeg': 'JPG',
          'image/png': 'PNG'
        },
        labelMaxFileSizeExceeded: 'Ukuran berkas terlalu besar',
        labelMaxFileSize: 'Ukuran maksimal {filesize}',
        labelFileWaitingForSize: 'Menghitung ukuran...',
        labelFileSizeNotAvailable: 'Ukuran tidak tersedia',
        labelFileProcessing: 'Mengunggah',
        labelFileProcessingComplete: 'Selesai',
        labelFileProcessingError: 'Terjadi kesalahan saat mengunggah',
        labelTapToCancel: 'ketuk untuk batal',
        fileValidateTypeDetectType: function (source, type) {
          if (type) return Promise.resolve(type);
          var ext = (source.name.split('.').pop() || '').toLowerCase();
          return Promise.resolve(mimeByExt[ext] || type);
        }
      });

      function pasangFilePond() {
        document.querySelectorAll('input[type="file"][data-filepond]').forEach(function (input) {
          if (input.filepond) return;

          var jenis = input.getAttribute('data-filepond') || 'tugas';
          var accepted = jenis === 'materi' ? tipeMateri : tipeTugas;
          var wajib = input.hasAttribute('data-filepond-required');
          var pesan = document.createElement('p');
          pesan.className = 'mt-1 text-[11px] font-medium text-red-600 hidden';
          pesan.textContent = 'Pilih berkas terlebih dahulu.';

          var pond = FilePond.create(input, {
            acceptedFileTypes: accepted,
            onaddfile: function () {
              pesan.classList.add('hidden');
            },
            onremovefile: function () {
              if (wajib && (!input.files || input.files.length === 0)) {
                pesan.classList.remove('hidden');
              }
            }
          });

          if (pond.element && pond.element.parentNode) {
            pond.element.parentNode.insertBefore(pesan, pond.element.nextSibling);
          }

          if (wajib) {
            var form = input.closest('form');
            if (form) {
              form.addEventListener('submit', function (e) {
                if (!input.files || input.files.length === 0) {
                  e.preventDefault();
                  pesan.classList.remove('hidden');
                  if (pond.element && pond.element.scrollIntoView) {
                    pond.element.scrollIntoView({ block: 'nearest' });
                  }
                }
              });
            }
          }
        });
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', pasangFilePond);
      } else {
        pasangFilePond();
      }
    })();
  </script>
</body>
</html>
