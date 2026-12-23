<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Masuk • SPADA SMA Taruna Gajah Mada Metro</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              50: '#FCEEEE', 100: '#F9DCDD', 200: '#F3BEBF', 300: '#EB8F91', 400: '#EC4649',
              500: '#DA161A', 600: '#B91316', 700: '#990F12', 800: '#790C0E', 900: '#58090A', 950: '#3A0506'
            },
            gold: { DEFAULT: '#F8D60B', ink: '#3A2E00' },
            paper: '#FAF8F5'
          }
        }
      }
    };
  </script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    html {
      min-height: 100%;
    }

    body {
      min-height: 100vh;
      min-height: 100dvh;
      overflow: hidden;
      font-family: 'Inter', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
    }

    main {
      height: 100vh;
      height: 100dvh;
      min-height: 0 !important;
      overflow: hidden;
    }

    .login-card {
      height: min(720px, calc(100dvh - 32px));
      min-height: 0;
    }

    .login-form-panel {
      min-height: 0;
      overflow: hidden;
    }

    @media (max-height: 760px) {
      .login-form-panel {
        padding-top: 1.25rem !important;
        padding-bottom: 1.25rem !important;
      }

      .login-mobile-brand {
        margin-bottom: 1rem !important;
      }

      .login-heading {
        margin-bottom: 1rem !important;
      }

      .login-form {
        gap: 0.75rem !important;
      }

      .login-quick {
        margin-top: 1rem !important;
      }

      .login-footer {
        margin-top: 1rem !important;
        padding-top: 0.75rem !important;
      }
    }

    @media (max-height: 620px) {
      .login-card {
        height: calc(100dvh - 16px);
      }

      .login-form-panel {
        padding-top: 0.75rem !important;
        padding-bottom: 0.75rem !important;
      }

      .login-mobile-brand {
        margin-bottom: 0.5rem !important;
      }

      .login-heading {
        margin-bottom: 0.75rem !important;
      }

      .login-quick {
        margin-top: 0.75rem !important;
      }

      .login-footer {
        margin-top: 0.75rem !important;
      }
    }

    @media (max-width: 1023px) {
      .login-card {
        max-width: 520px;
      }
    }

    /* Tombol login cepat yang dipilih */
    .quick-login.is-active,
    .quick-login.is-active:hover {
      border-color: #B91316;
      background-color: #FCEEEE;
      color: #790C0E;
      box-shadow: inset 0 0 0 1px #B91316;
    }

    /* Teks di atas foto latar panel kiri */
    .login-hero-copy {
      text-shadow: 0 1px 2px rgba(30, 4, 4, 0.65), 0 6px 24px rgba(30, 4, 4, 0.45);
    }
  </style>
</head>
<body class="min-h-screen bg-paper text-stone-800 antialiased">
  <main class="flex min-h-screen items-center justify-center px-4 py-6 sm:px-6 sm:py-10">
    <div class="login-card grid w-full max-w-[1040px] overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-xl shadow-stone-900/10 lg:grid-cols-[1.05fr_0.95fr]">

      {{-- Panel identitas (kiri, tampil di layar lebar) --}}
      <section class="login-hero-copy relative hidden flex-col justify-between overflow-hidden bg-brand-900 p-10 text-white lg:flex xl:p-12" aria-label="Identitas SPADA">
        <div class="pointer-events-none absolute inset-0 bg-no-repeat" style="background-image: url('{{ asset('images/bgdisi.jpeg') }}'); background-size: auto 155%; background-position: 38% 100%;" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-brand-950 via-brand-950/70 to-brand-900/45" aria-hidden="true"></div>

        <div class="relative flex items-center gap-3.5">
          <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 shadow-sm">
            <img src="{{ asset('images/logotgm.png') }}" alt="Logo SMA Taruna Gajah Mada" class="h-full w-full object-contain" />
          </span>
          <div class="leading-tight">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-white">SPADA</p>
            <p class="mt-0.5 text-sm font-semibold text-white/90">Sistem E-Learning</p>
          </div>
        </div>

        <div class="relative max-w-md">
          <span class="block h-1 w-10 rounded-full bg-gold" aria-hidden="true"></span>
          <p class="mt-5 text-xs font-semibold uppercase tracking-[0.18em] text-white">SMA Taruna Gajah Mada Metro</p>
          <h1 class="mt-3 text-3xl font-bold leading-snug tracking-tight text-white xl:text-[2.1rem]">Satu ruang belajar untuk materi, tugas, kuis, dan nilai.</h1>
          <p class="mt-4 text-sm leading-relaxed text-white/90">Sistem Pembelajaran Daring Terpadu untuk Admin, Guru, Wali Kelas, dan Siswa.</p>
        </div>

        <div class="relative flex items-center gap-2 border-t border-white/25 pt-5 text-xs text-white/85">
          <span class="inline-block h-1.5 w-1.5 rounded-full bg-gold" aria-hidden="true"></span>
          <span>SPADA &mdash; Sistem Pembelajaran Daring Terpadu</span>
        </div>
      </section>

      {{-- Panel formulir (kanan) --}}
      <section class="login-form-panel flex flex-col justify-center px-5 py-7 sm:px-10 sm:py-10 lg:px-11 lg:py-11" aria-labelledby="judul-login">
        <div class="mx-auto w-full max-w-[420px]">

          {{-- Identitas ringkas untuk HP/tablet --}}
          <div class="login-mobile-brand mb-7 flex items-center gap-3 lg:hidden">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-stone-200 bg-white p-1">
              <img src="{{ asset('images/logotgm.png') }}" alt="Logo SMA Taruna Gajah Mada" class="h-full w-full object-contain" />
            </span>
            <div class="min-w-0 leading-tight">
              <p class="truncate text-sm font-bold text-stone-900">SMA Taruna Gajah Mada</p>
              <p class="mt-0.5 text-xs text-stone-500">SPADA &mdash; Sistem E-Learning</p>
            </div>
          </div>

          <div class="login-heading mb-7">
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-700">Portal SPADA</p>
            <h2 id="judul-login" class="mt-2 text-2xl font-bold tracking-tight text-stone-900">Masuk ke Sistem</h2>
            <p class="mt-1.5 text-sm text-stone-600">Gunakan Username, NIS, atau Kode Guru.</p>
          </div>

          @if($errors->any())
            <div id="login-error" role="alert" class="mb-5 flex items-start gap-2.5 rounded-lg border border-brand-200 bg-brand-50 px-3.5 py-3 text-sm text-brand-800">
              <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M10.29 3.86 1.82 18a1.5 1.5 0 0 0 1.29 2.25h17.78a1.5 1.5 0 0 0 1.29-2.25L13.71 3.86a1.5 1.5 0 0 0-2.58 0Z" />
              </svg>
              <span>{{ $errors->first() }}</span>
            </div>
          @endif

          <form method="POST" action="{{ route('login.post') }}" class="login-form space-y-5">
            @csrf
            <div>
              <label for="username" class="mb-2 block text-sm font-semibold text-stone-800">Username / NIS / Kode Guru</label>
              <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-stone-400" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                  </svg>
                </span>
                <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="mis. admin / NIS / kode guru" required autocomplete="username" autocapitalize="none" spellcheck="false"
                  @if($errors->any()) aria-invalid="true" aria-describedby="login-error" @endif
                  class="h-12 w-full rounded-lg border bg-white pl-11 pr-3.5 text-sm text-stone-900 placeholder:text-stone-500 transition focus:outline-none focus:ring-2 {{ $errors->any() ? 'border-brand-400 focus:border-brand-600 focus:ring-brand-600/20' : 'border-stone-300 hover:border-stone-400 focus:border-brand-600 focus:ring-brand-600/20' }}" />
              </div>
            </div>

            <div>
              <label for="password" class="mb-2 block text-sm font-semibold text-stone-800">Kata Sandi</label>
              <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-stone-400" aria-hidden="true">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                  </svg>
                </span>
                <input id="password" type="password" name="password" value="" placeholder="Masukkan kata sandi" required autocomplete="current-password"
                  @if($errors->any()) aria-invalid="true" aria-describedby="login-error" @endif
                  class="h-12 w-full rounded-lg border bg-white pl-11 pr-12 text-sm text-stone-900 placeholder:text-stone-500 transition focus:outline-none focus:ring-2 {{ $errors->any() ? 'border-brand-400 focus:border-brand-600 focus:ring-brand-600/20' : 'border-stone-300 hover:border-stone-400 focus:border-brand-600 focus:ring-brand-600/20' }}" />
                <button type="button" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false" title="Tampilkan kata sandi"
                  class="absolute inset-y-0 right-0 flex w-11 items-center justify-center rounded-r-lg text-stone-500 transition hover:text-stone-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-inset">
                  <svg id="iconEye" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  <svg id="iconEyeOff" xmlns="http://www.w3.org/2000/svg" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.477 10.49a3 3 0 004.243 4.243M9.88 5.09A9.953 9.953 0 0112 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639a10.02 10.02 0 01-4.132 5.411M6.228 6.228A10.02 10.02 0 002.036 11.683c-.07.207-.07.431 0 .639C3.423 16.49 7.36 19.5 12 19.5a9.96 9.96 0 004.472-1.043" />
                  </svg>
                </button>
              </div>
            </div>

            <button type="submit" class="inline-flex min-h-[48px] w-full items-center justify-center rounded-lg bg-brand-600 px-4 text-sm font-semibold text-white transition hover:bg-brand-700 active:bg-brand-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2">
              Masuk
            </button>
          </form>

          <div class="login-quick mt-7">
            <div class="mb-3 flex items-center gap-3" aria-hidden="true">
              <span class="h-px flex-1 bg-stone-200"></span>
              <span class="text-xs font-medium text-stone-500">Login cepat</span>
              <span class="h-px flex-1 bg-stone-200"></span>
            </div>
            <div class="grid grid-cols-3 gap-2" role="group" aria-label="Pilih akun login cepat">
              @foreach($quickLogins as $quick)
                @if($quick['username'] !== '')
                  <button type="button" class="quick-login inline-flex min-h-[44px] items-center justify-center rounded-lg border border-stone-300 bg-white px-2 text-sm font-semibold text-stone-700 transition hover:border-stone-400 hover:bg-stone-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-1" aria-pressed="false"
                          data-username="{{ $quick['username'] }}" data-password="{{ $quick['password'] }}">
                    {{ $quick['label'] }}
                  </button>
                @endif
              @endforeach
            </div>
            <p class="mt-2.5 text-center text-xs leading-relaxed text-stone-500">Pilih peran untuk mengisi otomatis, lalu tekan Masuk.</p>
          </div>

          <p class="login-footer mt-8 border-t border-stone-200 pt-5 text-center text-xs text-stone-500">&copy; 2026 SMA Taruna Gajah Mada Metro</p>
        </div>
      </section>
    </div>
  </main>

  <script>
    (function () {
      const username = document.getElementById('username');
      const password = document.getElementById('password');
      const toggle = document.getElementById('togglePassword');
      const eye = document.getElementById('iconEye');
      const eyeOff = document.getElementById('iconEyeOff');
      const quickButtons = Array.from(document.querySelectorAll('.quick-login'));

      function setPasswordVisible(visible) {
        if (!password || !toggle || !eye || !eyeOff) return;

        password.type = visible ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(visible));

        const label = visible
          ? 'Sembunyikan kata sandi'
          : 'Tampilkan kata sandi';

        toggle.setAttribute('aria-label', label);
        toggle.setAttribute('title', label);
        eye.classList.toggle('hidden', visible);
        eyeOff.classList.toggle('hidden', !visible);
      }

      function clearQuickSelection() {
        quickButtons.forEach(function (button) {
          button.classList.remove('is-active');
          button.setAttribute('aria-pressed', 'false');
        });
      }

      if (toggle && password) {
        toggle.addEventListener('click', function () {
          setPasswordVisible(password.type === 'password');
        });
      }

      quickButtons.forEach(function (button) {
        button.addEventListener('click', function () {
          if (!username || !password) return;

          username.value = button.dataset.username || '';
          password.value = button.dataset.password || '';

          setPasswordVisible(false);
          clearQuickSelection();

          button.classList.add('is-active');
          button.setAttribute('aria-pressed', 'true');
        });
      });

      [username, password].forEach(function (input) {
        if (!input) return;
        input.addEventListener('input', clearQuickSelection);
      });
    })();
  </script>
</body>
</html>