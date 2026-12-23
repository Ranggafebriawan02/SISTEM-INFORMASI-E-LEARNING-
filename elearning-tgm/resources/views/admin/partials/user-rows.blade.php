@forelse($users as $u)
  <tr>
    <td class="{{ $td }} font-semibold">{{ $u->username }}</td>
    <td class="{{ $td }}">{{ $u->name }}</td>
    <td class="{{ $td }}">{{ $u->siswa?->kelas?->nama_kelas ?? '-' }}</td>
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
  <tr><td colspan="5" class="p-4 text-center text-slate-500">Belum ada user.</td></tr>
@endforelse
