<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman ini.');
        }

        $user = Auth::user();

        if (!in_array($user->role, $roles, true)) {
            // Check if user is inactive
            if ($user->status !== 'aktif') {
                Auth::logout();
                return redirect()->route('login')->with('error', 'Akun Anda berstatus non-aktif. Silakan hubungi administrator.');
            }

            // If user has a valid session but wrong role, redirect to their proper dashboard
            return match ($user->role) {
                'siswa' => redirect()->route('siswa.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.'),
                'guru' => redirect()->route('guru.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.'),
                'admin_yayasan' => redirect()->route('admin_yayasan.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.'),
                'admin_mi', 'admin_mts', 'admin_ma' => redirect()->route('admin_unit.dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.'),
                default => redirect()->route('home')->with('error', 'Akses ditolak.'),
            };
        }

        return $next($request);
    }
}
