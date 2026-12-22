{{-- Halaman: Reset Password User --}}
    <div class="{{ $card }} p-5 space-y-4">
      <h3 class="font-bold text-slate-800">Manajemen User & Reset Password</h3>
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
          <thead class="bg-slate-50 border-b">
            <tr>
              <th class="{{ $th }}">Username</th>
              <th class="{{ $th }}">Nama</th>
              <th class="{{ $th }}">Peran</th>
              <th class="{{ $th }}">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y">
            @forelse($users as $u)
              <tr>
                <td class="{{ $td }} font-semibold">{{ $u->username }}</td>
                <td class="{{ $td }}">{{ $u->name }}</td>
                <td class="{{ $td }} uppercase text-xs">{{ $u->role }}</td>
                <td class="{{ $td }}">
                  <form method="POST" action="{{ route('admin.users.resetPassword', $u) }}"
                        onsubmit="return confirm('Reset password {{ $u->username }} menjadi 123456?')">
                    @csrf
                    <button class="text-xs bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1 rounded-lg">Reset Password (123456)</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr><td colspan="4" class="p-4 text-center text-slate-500">Belum ada user.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
