<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        $admin = User::where('role', 'admin')->first();
        $guru = Guru::with('user')->orderBy('id')->first();
        $siswa = Siswa::with('user')->orderBy('id')->first();

        $quickLogins = [
            ['label' => 'Admin', 'username' => $admin?->username ?? 'admin', 'password' => '123456'],
            ['label' => 'Guru', 'username' => $guru?->user?->username ?? 'zaenudin', 'password' => 'guru123'],
            ['label' => 'Siswa', 'username' => $siswa?->user?->username ?? '', 'password' => '123456'],
        ];

        return view('auth.login', compact('quickLogins'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'username.required' => 'Username / NIS / Kode Guru wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user()->role);
        }

        return back()->withErrors(['username' => 'Username atau kata sandi salah.'])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function redirectByRole(string $role)
    {
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'guru' => redirect()->route('guru.dashboard'),
            default => redirect()->route('siswa.dashboard'),
        };
    }
}
