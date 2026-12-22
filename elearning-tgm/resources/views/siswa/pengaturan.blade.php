{{-- Halaman: Pengaturan --}}
        {{-- ===== PENGATURAN ===== --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="card p-5 sm:p-6 space-y-4">
                <h2 class="font-semibold text-lg text-slate-900">Identitas Siswa</h2>
                <dl class="space-y-3 text-sm">
                    <div><dt class="text-xs text-slate-500">NIS</dt><dd class="font-semibold text-slate-900">{{ $siswa->nis }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Nama</dt><dd class="font-semibold text-slate-900">{{ $siswa->nama }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Kelas</dt><dd class="font-semibold text-slate-900">{{ $siswa->kelas->nama_kelas }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Jenis Kelamin</dt><dd class="font-medium text-slate-900">{{ $siswa->jenis_kelamin ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-slate-500">Alamat</dt><dd class="font-medium text-slate-900">{{ $siswa->alamat ?? '-' }}</dd></div>
                </dl>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="card p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-slate-800">Ubah Informasi Akun</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Perbarui email, nomor telepon/WhatsApp, dan alamat.</p>
                    </div>
                    <button type="button" class="btn-primary" onclick="document.getElementById('dialog-profil').showModal()">Edit Informasi Akun</button>
                </div>

                <div class="card p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-slate-800">Ubah Kata Sandi</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Ganti kata sandi akun dengan yang baru.</p>
                    </div>
                    <button type="button" class="btn-primary" onclick="document.getElementById('dialog-password').showModal()">Ubah Kata Sandi</button>
                </div>

                <div class="card p-5 sm:p-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="font-bold text-slate-800">Logout</h3>
                        <p class="text-xs text-slate-500">Keluar dari sesi akun siswa.</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-ghost border border-red-200 text-red-700 hover:bg-red-50">Logout</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Popup mengambang: Edit Informasi Akun --}}
        <dialog id="dialog-profil" class="modal-popup rounded-2xl p-0 w-[min(92vw,28rem)] border-0 shadow-2xl backdrop:bg-slate-900/60">
            <div class="p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div>
                        <h3 class="font-bold text-slate-900">Ubah Informasi Akun</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Perbarui email, nomor telepon/WhatsApp, dan alamat Anda.</p>
                    </div>
                    <button type="button" onclick="this.closest('dialog').close()" aria-label="Tutup" class="w-9 h-9 shrink-0 flex items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('siswa.profil.update') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">No. Telepon / WhatsApp</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $siswa->no_hp ?? '') }}" class="w-full" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Alamat</label>
                        <textarea name="alamat" rows="2" class="w-full">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
                    </div>
                    <div class="flex flex-wrap justify-end gap-2 pt-1">
                        <button type="button" class="btn-ghost" onclick="this.closest('dialog').close()">Batal</button>
                        <button type="submit" class="btn-primary">Simpan Informasi Akun</button>
                    </div>
                </form>
            </div>
        </dialog>

        {{-- Popup mengambang: Ubah Kata Sandi --}}
        <dialog id="dialog-password" class="modal-popup rounded-2xl p-0 w-[min(92vw,28rem)] border-0 shadow-2xl backdrop:bg-slate-900/60">
            <div class="p-5 sm:p-6">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div>
                        <h3 class="font-bold text-slate-900">Ubah Kata Sandi</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Masukkan kata sandi saat ini, lalu kata sandi baru.</p>
                    </div>
                    <button type="button" onclick="this.closest('dialog').close()" aria-label="Tutup" class="w-9 h-9 shrink-0 flex items-center justify-center rounded-lg text-slate-500 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('siswa.password.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" required class="w-full" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Sandi Baru</label>
                        <input type="password" name="password" required class="w-full" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" required class="w-full" />
                    </div>
                    <div class="flex flex-wrap justify-end gap-2 pt-1">
                        <button type="button" class="btn-ghost" onclick="this.closest('dialog').close()">Batal</button>
                        <button type="submit" class="btn-primary">Perbarui Kata Sandi</button>
                    </div>
                </form>
            </div>
        </dialog>

        <script>
            document.querySelectorAll('dialog.modal-popup').forEach(function (dialog) {
                dialog.addEventListener('click', function (e) {
                    if (e.target === dialog) dialog.close();
                });
            });
        </script>
