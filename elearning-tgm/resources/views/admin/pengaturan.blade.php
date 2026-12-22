{{-- Halaman: Pengaturan (Profil & Kata Sandi) --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
      <div class="{{ $card }} p-5 space-y-4">
        <h3 class="font-bold text-slate-800">Identitas Admin</h3>
        <dl class="space-y-3 text-sm">
          <div><dt class="text-xs text-slate-500">Username</dt><dd class="font-semibold text-slate-900">{{ auth()->user()->username }}</dd></div>
          <div><dt class="text-xs text-slate-500">Nama</dt><dd class="font-semibold text-slate-900">{{ auth()->user()->name }}</dd></div>
          <div><dt class="text-xs text-slate-500">Email</dt><dd class="font-medium text-slate-900">{{ auth()->user()->email ?? '-' }}</dd></div>
          <div><dt class="text-xs text-slate-500">Role</dt><dd class="font-medium text-slate-900">{{ ucfirst(auth()->user()->role) }}</dd></div>
        </dl>
      </div>

      <div class="lg:col-span-2 space-y-5">
        <div class="{{ $card }} p-5 space-y-4">
          <h3 class="font-bold text-slate-800">Ubah Informasi Akun</h3>
          <form method="POST" action="{{ route('admin.profil.update') }}" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Nama</label>
              <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required class="{{ $input }}" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
              <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="{{ $input }}" />
            </div>
            <button type="submit" class="{{ $btnPri }}">Simpan Informasi Akun</button>
          </form>
        </div>

        <div class="{{ $card }} p-5 space-y-4">
          <h3 class="font-bold text-slate-800">Ubah Kata Sandi</h3>
          <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
              <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Saat Ini</label>
              <input type="password" name="current_password" required class="{{ $input }}" />
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Baru</label>
                <input type="password" name="password" required class="{{ $input }}" />
              </div>
              <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                <input type="password" name="password_confirmation" required class="{{ $input }}" />
              </div>
            </div>
            <button type="submit" class="{{ $btnPri }}">Perbarui Kata Sandi</button>
          </form>
        </div>

        <div class="{{ $card }} p-5 flex flex-wrap items-center justify-between gap-4">
          <div>
            <h3 class="font-bold text-slate-800">Logout</h3>
            <p class="text-xs text-slate-500">Keluar dari sesi akun admin.</p>
          </div>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-ghost border border-red-200 text-red-700 hover:bg-red-50">Logout</button>
          </form>
        </div>
      </div>
    </div>
