<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login • SPADA SMA Taruna Gajah Mada Metro</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-[#0d3b66] via-[#144d82] to-[#0a2a4a]">
  <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2 border border-slate-200">
    <div class="bg-[#0d3b66] text-white p-7 sm:p-9 flex flex-col justify-between">
      <div class="space-y-4">
        <div class="flex items-center gap-3.5">
          <div class="w-12 h-12 bg-white text-[#0d3b66] rounded-xl flex items-center justify-center font-extrabold text-lg">TGM</div>
          <div>
            <span class="text-[11px] uppercase tracking-widest text-amber-300 font-bold">SPADA E-Learning</span>
            <h1 class="text-lg font-extrabold leading-snug">SMA TARUNA GAJAH MADA METRO</h1>
          </div>
        </div>
        <p class="text-xs sm:text-sm text-blue-100 leading-relaxed border-t border-white/15 pt-4">
          Sistem Pembelajaran Daring Terpadu untuk Admin, Guru, Wali Kelas, dan Siswa.
        </p>
      </div>
      <p class="text-[11px] text-blue-200/80 mt-6">© 2026 SMA Taruna Gajah Mada Metro</p>
    </div>

    <div class="p-7 sm:p-9 flex flex-col justify-center bg-white">
      <h2 class="text-xl font-bold text-slate-900">Masuk ke Sistem</h2>
      <p class="text-xs text-slate-500 mt-1 mb-4">Gunakan Username, NIS, atau Kode Guru.</p>

      <div class="mb-5">
        <p class="text-[11px] font-semibold text-slate-500 mb-2">Login cepat:</p>
        <div class="grid grid-cols-3 gap-2">
          @foreach($quickLogins as $quick)
            @if($quick['username'] !== '')
              <button type="button" class="quick-login border border-slate-300 hover:bg-slate-50 rounded-lg py-2 text-xs font-semibold text-slate-700 transition"
                      data-username="{{ $quick['username'] }}" data-password="{{ $quick['password'] }}">
                {{ $quick['label'] }}
              </button>
            @endif
          @endforeach
        </div>
        <p class="text-[10px] text-slate-400 mt-1.5">Klik salah satu untuk mengisi otomatis, lalu tekan Masuk.</p>
      </div>

      @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs">
          {{ $errors->first() }}
        </div>
      @endif

      <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Username / NIS / Kode Guru</label>
          <input id="username" type="text" name="username" value="{{ old('username') }}" placeholder="mis. admin / NIS / kode guru" required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d3b66]" />
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi</label>
          <div class="relative">
            <input id="password" type="password" name="password" value="" required
              class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 pr-11 text-sm focus:outline-none focus:ring-2 focus:ring-[#0d3b66]" />
            <button type="button" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false"
              class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-500 hover:text-slate-700">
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
        <button type="submit" class="w-full bg-[#0d3b66] hover:bg-[#144d82] text-white font-bold py-2.5 rounded-lg transition">
          Masuk
        </button>
      </form>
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
            b.classList.remove('border-[#0d3b66]', 'bg-blue-50');
          });
          button.classList.add('border-[#0d3b66]', 'bg-blue-50');
        });
      });
    })();
  </script>
</body>
</html>
