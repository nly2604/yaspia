<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan halaman login untuk semua role (Siswa, Guru, Admin Yayasan, Admin MI, Admin MTs, Admin MA)
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            return match ($user->role) {
                'siswa' => redirect()->route('siswa.dashboard'),
                'guru' => redirect()->route('guru.dashboard'),
                'admin_yayasan' => redirect()->route('admin_yayasan.dashboard'),
                'admin_mi', 'admin_mts', 'admin_ma' => redirect()->route('admin_unit.dashboard'),
                default => redirect()->route('home'),
            };
        }

        $activeRole = $request->query('role', 'siswa');
        return view('auth.login', compact('activeRole'));
    }

    /**
     * Proses autentikasi login pengguna
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'role' => 'nullable|string',
        ], [
            'username.required' => 'Username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $username = trim($request->input('username'));
        $password = $request->input('password');
        $expectedRole = $request->input('role');

        $akun = Akun::where('username', $username)->first();

        // Validasi keberadaan akun dan kecocokan password
        if (!$akun || !Hash::check($password, $akun->password_hash)) {
            return back()
                ->withInput($request->only('username', 'role'))
                ->with('error', 'Username atau password yang Anda masukkan salah!');
        }

        // Validasi status akun
        if ($akun->status !== 'aktif') {
            return back()
                ->withInput($request->only('username', 'role'))
                ->with('error', 'Akun Anda sedang nonaktif. Silakan hubungi Administrator Yayasan.');
        }

        // Jika form memilih peran tertentu, pastikan cocok
        if ($expectedRole && $akun->role !== $expectedRole) {
            // Jika kategori admin
            $isAdminRole = in_array($expectedRole, ['admin_yayasan', 'admin_mi', 'admin_mts', 'admin_ma'], true);
            $userIsAdmin = in_array($akun->role, ['admin_yayasan', 'admin_mi', 'admin_mts', 'admin_ma'], true);

            if (!$isAdminRole || !$userIsAdmin) {
                return back()
                    ->withInput($request->only('username', 'role'))
                    ->with('error', 'Akun tersebut bukan merupakan akun dengan peran yang dipilih.');
            }
        }

        Auth::login($akun, $request->boolean('remember'));
        $request->session()->regenerate();

        $roleLabel = match ($akun->role) {
            'siswa' => 'Siswa',
            'guru' => 'Guru',
            'admin_yayasan' => 'Admin Yayasan',
            'admin_mi' => 'Admin MI',
            'admin_mts' => 'Admin MTs',
            'admin_ma' => 'Admin MA',
            default => 'Pengguna',
        };

        return match ($akun->role) {
            'siswa' => redirect()->route('siswa.dashboard')->with('success', "Selamat datang kembali, $roleLabel! Login berhasil."),
            'guru' => redirect()->route('guru.dashboard')->with('success', "Selamat datang kembali, $roleLabel! Login berhasil."),
            'admin_yayasan' => redirect()->route('admin_yayasan.dashboard')->with('success', "Selamat datang di Panel Admin Yayasan YASPIA Grobogan."),
            'admin_mi', 'admin_mts', 'admin_ma' => redirect()->route('admin_unit.dashboard')->with('success', "Selamat datang di Panel $roleLabel YASPIA."),
            default => redirect()->route('home')->with('success', 'Login berhasil.'),
        };
    }

    /**
     * Proses logout
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Anda telah berhasil keluar (Logout).');
    }
}
