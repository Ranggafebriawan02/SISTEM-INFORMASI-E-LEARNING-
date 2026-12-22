<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login • SPADA SMA Taruna Gajah Mada Metro</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-white text-slate-800">
  <div class="min-h-screen grid grid-cols-1 lg:grid-cols-[1fr_480px]">

    {{-- Kolom gambar (kiri, disembunyikan di HP) --}}
    <div class="hidden lg:flex lg:order-1 relative items-end p-14 overflow-hidden bg-slate-900">
      <img src="{{ asset('images/bgweb.jpeg') }}" alt="" class="absolute inset-0 w-full h-full object-cover" />
      <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/20 to-transparent"></div>

      <div class="relative text-white max-w-md">
        <img src="{{ asset('images/logogjahmada.jpeg') }}" alt="Logo SMA Taruna Gajah Mada" class="w-20 h-20 rounded-2xl object-contain bg-black ring-1 ring-white/40 shadow-lg mb-5" />
        <p class="text-xs font-semibold tracking-widest uppercase text-indigo-200">SPADA &mdash; Sistem E-Learning</p>
        <h2 class="text-3xl font-bold leading-snug mt-2">SMA Taruna Gajah Mada Metro</h2>
        <p class="text-slate-200 mt-3 leading-relaxed">Sistem Pembelajaran Daring Terpadu untuk Admin, Guru, Wali Kelas, dan Siswa.</p>
      </div>
    </div>

    {{-- Kolom formulir (kanan) --}}
    <div class="flex flex-col justify-center px-6 sm:px-14 py-10 lg:order-2">
      <div class="flex items-center gap-3 mb-8">
        <img src="{{ asset('images/logogjahmada.jpeg') }}" alt="Logo SMA Taruna Gajah Mada" class="w-12 h-12 rounded-xl object-contain bg-black ring-1 ring-slate-200" />
        <div class="leading-tight">
          <p class="font-bold text-slate-900">SMA Taruna Gajah Mada</p>
          <p class="text-xs text-slate-500">SPADA &mdash; Sistem E-Learning</p>
        </div>
      </div>

      <h1 class="text-2xl font-bold text-slate-900">Masuk ke Sistem</h1>
      <p class="text-sm text-slate-500 mt-1.5 mb-6">Gunakan Username, NIS, atau Kode Guru.</p>

      @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf
        <div>
          <label for="username" class="block text-sm font-semibold text-slate-700 mb-1.5">Username / NIS / Kode Guru</label>
          <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="mis. admin / NIS / kode guru" required autocomplete="username"
            class="w-full h-11 rounded-lg border border-slate-300 px-3.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600" />
        </div>
        <div>
          <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
          <div class="relative">
            <input id="password" type="password" name="password" value="" required autocomplete="current-password"
              class="w-full h-11 rounded-lg border border-slate-300 px-3.5 pr-12 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600" />
            <button type="button" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false"
              class="absolute inset-y-0 right-0 w-11 flex items-center justify-center text-slate-500 hover:text-slate-700">
              <svg id="iconEye" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              <svg id="iconEyeOff" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.477 10.49a3 3 0 004.243 4.243M9.88 5.09A9.953 9.953 0 0112 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639a10.02 10.02 0 01-4.132 5.411M6.228 6.228A10.02 10.02 0 002.036 11.683c-.07.207-.07.431 0 .639C3.423 16.49 7.36 19.5 12 19.5a9.96 9.96 0 004.472-1.043" />
              </svg>
            </button>
          </div>
        </div>
        <button type="submit" class="w-full min-h-[44px] bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition">
          Masuk
        </button>
      </form>

      <div class="mt-8">
        <div class="flex items-center gap-3 mb-3" aria-hidden="true">
          <span class="h-px flex-1 bg-slate-200"></span>
          <span class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Login cepat</span>
          <span class="h-px flex-1 bg-slate-200"></span>
        </div>
        <div class="grid grid-cols-3 gap-2">
          @foreach($quickLogins as $quick)
            @if($quick['username'] !== '')
              <button type="button" class="quick-login min-h-[44px] border border-slate-300 hover:bg-slate-50 rounded-lg text-sm font-semibold text-slate-700 transition"
                      data-username="{{ $quick['username'] }}" data-password="{{ $quick['password'] }}">
                {{ $quick['label'] }}
              </button>
            @endif
          @endforeach
        </div>
        <p class="text-xs text-slate-500 mt-2 text-center">Klik salah satu untuk mengisi otomatis, lalu tekan Masuk.</p>
      </div>

      <p class="text-xs text-slate-400 mt-8 text-center">&copy; 2026 SMA Taruna Gajah Mada Metro</p>
    </div>

  </div>

  <script>
    (function () {
      const input = document.getElementById('password');
      const btn = document.getElementById('togglePassword');
      const eye = document.getElementById('iconEye');
      const eyeOff = document.getElementById('iconEyeOff');
      if (!input || !btn) return;
      btn.addEventListener('click', function () {
        const hidden = input.type === 'password';
        input.type = hidden ? 'text' : 'password';
        btn.setAttribute('aria-pressed', String(hidden));
        btn.setAttribute('aria-label', hidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        eye.classList.toggle('hidden', hidden);
        eyeOff.classList.toggle('hidden', !hidden);
      });

      const usernameInput = document.getElementById('username');
      document.querySelectorAll('.quick-login').forEach(function (button) {
        button.addEventListener('click', function () {
          if (!usernameInput || !input) return;
          usernameInput.value = button.dataset.username || '';
          input.value = button.dataset.password || '';
          input.type = 'password';
          btn.setAttribute('aria-pressed', 'false');
          btn.setAttribute('aria-label', 'Tampilkan kata sandi');
          eye.classList.remove('hidden');
          eyeOff.classList.add('hidden');
          document.querySelectorAll('.quick-login').forEach(function (b) {
            b.classList.remove('border-indigo-600', 'bg-indigo-50');
          });
          button.classList.add('border-indigo-600', 'bg-indigo-50');
        });
      });
    })();
  </script>
</body>
</html>