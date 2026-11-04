@extends('layouts.app')

@section('title', 'Login Pengguna - Modul Manajemen Siswa YASPIA')

@section('content')
<div class="min-h-[calc(100vh-280px)] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6">
        
        <!-- Header -->
        <div class="text-center">
            <div class="inline-flex w-16 h-16 rounded-2xl bg-gradient-to-br from-yaspia-700 to-yaspia-900 text-white items-center justify-center text-3xl shadow-lg mb-3">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Portal Masuk Sistem</h2>
            <p class="text-xs text-gray-500 mt-1 font-medium">
                Pilih peran Anda untuk masuk ke sistem data diri Yayasan YASPIA
            </p>
        </div>

        <!-- Role Selector Tabs -->
        <div class="bg-gray-200/80 p-1 rounded-2xl grid grid-cols-3 gap-1 text-xs font-bold text-center">
            <button type="button" onclick="setRole('siswa', 'Login Siswa')" id="tab-siswa" 
                    class="role-tab py-2.5 rounded-xl transition {{ $activeRole === 'siswa' ? 'bg-white text-yaspia-900 shadow-xs' : 'text-gray-600 hover:text-gray-900' }}">
                <i class="fa-solid fa-user-graduate block text-sm mb-0.5"></i> Siswa
            </button>
            <button type="button" onclick="setRole('guru', 'Login Guru')" id="tab-guru" 
                    class="role-tab py-2.5 rounded-xl transition {{ $activeRole === 'guru' ? 'bg-white text-yaspia-900 shadow-xs' : 'text-gray-600 hover:text-gray-900' }}">
                <i class="fa-solid fa-chalkboard-user block text-sm mb-0.5"></i> Guru
            </button>
            <button type="button" onclick="setRole('admin_yayasan', 'Login Admin Yayasan')" id="tab-admin_yayasan" 
                    class="role-tab py-2.5 rounded-xl transition {{ $activeRole === 'admin_yayasan' ? 'bg-white text-yaspia-900 shadow-xs' : 'text-gray-600 hover:text-gray-900' }}">
                <i class="fa-solid fa-shield-halved block text-sm mb-0.5"></i> Yayasan
            </button>
        </div>

        <!-- Sub Tabs for Admin Unit (MI, MTs, MA) -->
        <div class="flex items-center justify-center gap-1.5 text-[11px] font-semibold text-gray-500 bg-emerald-50/70 p-1.5 rounded-xl border border-emerald-100">
            <span class="text-emerald-800 font-bold px-1.5">Admin Unit:</span>
            <button type="button" onclick="setRole('admin_mi', 'Login Admin MI')" id="tab-admin_mi" class="role-tab px-2.5 py-1 rounded-lg {{ $activeRole === 'admin_mi' ? 'bg-yaspia-700 text-white' : 'hover:bg-white text-emerald-900' }}">
                MI
            </button>
            <button type="button" onclick="setRole('admin_mts', 'Login Admin MTs')" id="tab-admin_mts" class="role-tab px-2.5 py-1 rounded-lg {{ $activeRole === 'admin_mts' ? 'bg-yaspia-700 text-white' : 'hover:bg-white text-emerald-900' }}">
                MTs
            </button>
            <button type="button" onclick="setRole('admin_ma', 'Login Admin MA')" id="tab-admin_ma" class="role-tab px-2.5 py-1 rounded-lg {{ $activeRole === 'admin_ma' ? 'bg-yaspia-700 text-white' : 'hover:bg-white text-emerald-900' }}">
                MA
            </button>
        </div>

        <!-- Main Login Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 shadow-xl border border-gray-200">
            
            <div class="mb-5 pb-3 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-yaspia-700" id="roleBadge">Peran Terpilih</span>
                    <h3 class="font-extrabold text-gray-900 text-base" id="roleTitle">
                        {{ match($activeRole) {
                            'siswa' => 'Login Siswa',
                            'guru' => 'Login Guru',
                            'admin_yayasan' => 'Login Admin Yayasan',
                            'admin_mi' => 'Login Admin MI',
                            'admin_mts' => 'Login Admin MTs',
                            'admin_ma' => 'Login Admin MA',
                            default => 'Masuk ke Akun',
                        } }}
                    </h3>
                </div>
                <div class="w-8 h-8 rounded-full bg-yaspia-50 text-yaspia-700 flex items-center justify-center text-sm" id="roleIcon">
                    <i class="fa-solid fa-user-check"></i>
                </div>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="role" id="roleInput" value="{{ old('role', $activeRole) }}">

                <!-- Username -->
                <div>
                    <label for="username" class="block text-xs font-bold text-gray-700 mb-1">
                        Username / Identitas Login
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-user text-sm"></i>
                        </div>
                        <input type="text" name="username" id="username" required value="{{ old('username') }}"
                               placeholder="Masukkan username akun..." 
                               class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 mb-1">
                        Kata Sandi (Password)
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                            <i class="fa-solid fa-key text-sm"></i>
                        </div>
                        <input type="password" name="password" id="password" required
                               placeholder="Masukkan password..." 
                               class="w-full pl-10 pr-10 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <i class="fa-solid fa-eye" id="passwordToggleIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center text-gray-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded text-yaspia-700 focus:ring-yaspia-500 border-gray-300">
                        <span class="ml-2">Ingat sesi saya</span>
                    </label>
                    <span class="text-gray-400 text-[11px]">Sistem Terenkripsi Aman</span>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3 bg-gradient-to-r from-yaspia-700 to-yaspia-900 hover:from-yaspia-800 hover:to-yaspia-950 text-white font-bold text-sm rounded-xl transition duration-150 shadow-md flex items-center justify-center gap-2">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    <span>Masuk ke Dashboard</span>
                </button>
            </form>
        </div>

        <!-- Demo Quick Accounts Box -->
        <div class="bg-white/80 backdrop-blur-xs rounded-2xl p-4 border border-yaspia-200 shadow-sm text-xs">
            <div class="flex items-center justify-between font-bold text-gray-700 mb-2">
                <span class="flex items-center gap-1.5 text-yaspia-800">
                    <i class="fa-solid fa-wand-magic-sparkles text-emerald-600"></i> Akun Cepat Pengujian (1-Klik Isi)
                </span>
                <span class="text-[10px] text-gray-400">Password: password</span>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5 text-[11px]">
                <button type="button" onclick="fillDemo('siswa_mi', 'password', 'siswa', 'Login Siswa (MI)')" class="px-2.5 py-1.5 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-800 border border-gray-200 rounded-lg text-left transition truncate">
                    <span class="font-bold block text-gray-800">siswa_mi</span>
                    <span class="text-[10px] text-gray-500">Siswa MI</span>
                </button>
                <button type="button" onclick="fillDemo('guru_mi', 'password', 'guru', 'Login Guru (MI)')" class="px-2.5 py-1.5 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-800 border border-gray-200 rounded-lg text-left transition truncate">
                    <span class="font-bold block text-gray-800">guru_mi</span>
                    <span class="text-[10px] text-gray-500">Guru MI</span>
                </button>
                <button type="button" onclick="fillDemo('admin_yayasan', 'password', 'admin_yayasan', 'Login Admin Yayasan')" class="px-2.5 py-1.5 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-800 border border-gray-200 rounded-lg text-left transition truncate">
                    <span class="font-bold block text-gray-800">admin_yayasan</span>
                    <span class="text-[10px] text-gray-500">Admin Yayasan</span>
                </button>
                <button type="button" onclick="fillDemo('admin_mi', 'password', 'admin_mi', 'Login Admin MI')" class="px-2.5 py-1.5 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-800 border border-gray-200 rounded-lg text-left transition truncate">
                    <span class="font-bold block text-gray-800">admin_mi</span>
                    <span class="text-[10px] text-gray-500">Admin MI</span>
                </button>
                <button type="button" onclick="fillDemo('admin_mts', 'password', 'admin_mts', 'Login Admin MTs')" class="px-2.5 py-1.5 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-800 border border-gray-200 rounded-lg text-left transition truncate">
                    <span class="font-bold block text-gray-800">admin_mts</span>
                    <span class="text-[10px] text-gray-500">Admin MTs</span>
                </button>
                <button type="button" onclick="fillDemo('admin_ma', 'password', 'admin_ma', 'Login Admin MA')" class="px-2.5 py-1.5 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-800 border border-gray-200 rounded-lg text-left transition truncate">
                    <span class="font-bold block text-gray-800">admin_ma</span>
                    <span class="text-[10px] text-gray-500">Admin MA</span>
                </button>
            </div>
        </div>

        <div class="text-center text-xs text-gray-500">
            <a href="{{ route('home') }}" class="text-yaspia-700 hover:text-yaspia-900 font-semibold flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard Depan
            </a>
        </div>
    </div>
</div>

<script>
    function setRole(role, title) {
        document.getElementById('roleInput').value = role;
        document.getElementById('roleTitle').innerText = title;
        
        // Reset styles for all tabs
        document.querySelectorAll('.role-tab').forEach(el => {
            el.classList.remove('bg-white', 'text-yaspia-900', 'shadow-xs', 'bg-yaspia-700', 'text-white');
            if (el.id.includes('admin_m')) {
                el.classList.add('text-emerald-900');
            } else {
                el.classList.add('text-gray-600');
            }
        });

        // Set active tab style
        const activeEl = document.getElementById('tab-' + role);
        if (activeEl) {
            if (role.startsWith('admin_m') && role !== 'admin_yayasan') {
                activeEl.classList.remove('text-emerald-900');
                activeEl.classList.add('bg-yaspia-700', 'text-white');
            } else {
                activeEl.classList.remove('text-gray-600');
                activeEl.classList.add('bg-white', 'text-yaspia-900', 'shadow-xs');
            }
        }
    }

    function fillDemo(username, password, role, title) {
        document.getElementById('username').value = username;
        document.getElementById('password').value = password;
        setRole(role, title);
    }

    function togglePasswordVisibility() {
        const input = document.getElementById('password');
        const icon = document.getElementById('passwordToggleIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
@endsection
