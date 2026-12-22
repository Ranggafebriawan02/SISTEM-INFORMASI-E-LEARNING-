{{-- Halaman: Pengaturan (Profil & Kata Sandi) --}}
    {{-- ===== PENGATURAN ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <div class="card p-5 space-y-4">
        <h3 class="font-bold text-slate-800">Identitas Guru</h3>
        <dl class="space-y-3 text-sm">
          <div><dt class="text-xs text-slate-500">Kode Guru</dt><dd class="font-semibold text-slate-900">{{ $guru->kode_guru }}</dd></div>
          <div><dt class="text-xs text-slate-500">Nama</dt><dd class="font-semibold text-slate-900">{{ $guru->nama }}</dd></div>
          <div><dt class="text-xs text-slate-500">NIP</dt><dd class="font-medium text-slate-900">{{ $guru->nip ?? '-' }}</dd></div>
          <div><dt class="text-xs text-slate-500">Tugas Tambahan</dt><dd class="font-medium text-slate-900">{{ $guru->tugas_tambahan ?? '-' }}</dd></div>
          @if($waliKelas)
            <div><dt class="text-xs text-slate-500">Wali Kelas</dt><dd class="font-medium text-slate-900">{{ $waliKelas->nama_kelas }}</dd></div>
          @endif
        </dl>
      </div>

      <div class="lg:col-span-2 space-y-5">
        <div class="card p-5 space-y-4">
          <h3 class="font-bold text-slate-800">Ubah Informasi Akun</h3>
          <form method="POST" action="{{ route('guru.profil.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Nama</label>
              <input type="text" name="name" value="{{ old('name', $guru->nama) }}" required class="w-full" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
              <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">NIP</label>
                <input type="text" name="nip" value="{{ old('nip', $guru->nip) }}" class="w-full" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">No. Telepon / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $guru->no_hp ?? '') }}" class="w-full" />
              </div>
            </div>
            <button type="submit" class="btn-primary">Simpan Informasi Akun</button>
          </form>
        </div>

        <div class="card p-5 space-y-4">
          <h3 class="font-bold text-slate-800">Ubah Kata Sandi</h3>
          <form method="POST" action="{{ route('guru.password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Saat Ini</label>
              <input type="password" name="current_password" required class="w-full" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Baru</label>
                <input type="password" name="password" required class="w-full" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" required class="w-full" />
              </div>
            </div>
            <button type="submit" class="btn-primary">Perbarui Kata Sandi</button>
          </form>
        </div>

        <div class="card p-5 flex flex-wrap items-center justify-between gap-4">
          <div>
            <h3 class="font-bold text-slate-800">Logout</h3>
            <p class="text-xs text-slate-500">Keluar dari sesi akun guru.</p>
          </div>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-ghost border border-red-200 text-red-700 hover:bg-red-50">Logout</button>
          </form>
        </div>
      </div>
    </div>
