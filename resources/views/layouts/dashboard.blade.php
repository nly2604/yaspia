<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Pengguna - YASPIA Grobogan')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        yaspia: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                            950: '#052e16',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased flex flex-col min-h-screen">

    @php
        $user = Auth::user();
        $role = $user->role ?? 'tamu';
        
        $roleTitle = match($role) {
            'siswa' => 'Siswa',
            'guru' => 'Guru',
            'admin_yayasan' => 'Admin Yayasan',
            'admin_mi' => 'Admin MI',
            'admin_mts' => 'Admin MTs',
            'admin_ma' => 'Admin MA',
            default => 'Pengguna',
        };

        $roleBadgeBg = match($role) {
            'siswa' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'guru' => 'bg-teal-100 text-teal-800 border-teal-300',
            'admin_yayasan' => 'bg-green-100 text-green-900 border-green-300',
            'admin_mi' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
            'admin_mts' => 'bg-lime-100 text-lime-900 border-lime-300',
            'admin_ma' => 'bg-teal-100 text-teal-900 border-teal-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    @endphp

    <!-- Top App Bar -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-sm">
        <div class="px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Brand and Mobile Toggle -->
                <div class="flex items-center space-x-3">
                    <button onclick="document.getElementById('mobileSidebar').classList.toggle('hidden')" class="lg:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <a href="{{ route('home') }}" class="flex items-center space-x-2.5">
                        <div class="w-9 h-9 flex items-center justify-center">
                        <img src="{{ asset('images/logo-yaspia.png') }}" alt="Logo YASPIA"
                            class="w-full h-full object-contain">
                        </div>
                        <div class="hidden sm:block">
                            <span class="text-sm font-extrabold tracking-tight text-yaspia-900 block leading-tight">YASPIA</span>
                            <span class="text-[10px] text-gray-500 font-medium">Modul Manajemen Siswa</span>
                        </div>
                    </a>
                </div>

                <!-- Right Session Pill & Logout -->
                <div class="flex items-center space-x-3">
                    <div class="flex items-center space-x-3 pl-3 pr-4 py-1.5 rounded-full bg-gray-50 border border-gray-200">
                        <div class="w-8 h-8 rounded-full bg-yaspia-600 text-white flex items-center justify-center font-bold text-xs uppercase shadow-sm">
                            {{ substr($user->username ?? 'U', 0, 2) }}
                        </div>
                        <div class="text-left text-xs">
                            <span class="font-bold text-gray-800 block leading-tight">{{ $user->username }}</span>
                            <span class="inline-block px-1.5 py-0.2 rounded-full text-[10px] font-semibold border {{ $roleBadgeBg }}">
                                {{ $roleTitle }}
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('home') }}" target="_blank" class="hidden md:inline-flex items-center px-3 py-1.5 text-xs font-semibold text-gray-600 hover:text-yaspia-700 bg-white border border-gray-200 rounded-lg shadow-2xs hover:bg-gray-50 transition" title="Lihat Web Depan">
                        <i class="fa-solid fa-globe mr-1.5 text-yaspia-600"></i> Web Utama
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin keluar dari sistem?')" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 transition" title="Log Out">
                            <i class="fa-solid fa-arrow-right-from-bracket mr-1.5"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <div class="flex-grow flex flex-col lg:flex-row">
        <!-- Sidebar Navigation (Desktop) -->
        <aside class="hidden lg:block w-64 bg-white border-r border-gray-200 p-4 shrink-0 flex flex-col justify-between">
            <div class="space-y-6">
                <!-- User Status Card -->
                <div class="p-3.5 bg-gradient-to-br from-yaspia-50 to-emerald-50 rounded-xl border border-yaspia-100">
                    <div class="text-xs text-yaspia-800 font-semibold uppercase tracking-wider mb-1 flex items-center justify-between">
                        <span>Status Login</span>
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    </div>
                    <div class="text-sm font-bold text-gray-900">{{ $roleTitle }}</div>
                    <div class="text-xs text-gray-500 mt-0.5">Sesi aktif aman &bull; Yayasan YASPIA</div>
                </div>

                <!-- Navigation List Based On Role -->
                <nav class="space-y-1 text-sm font-medium">
                    @if ($role === 'siswa')
                        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider px-3 mb-2">Menu Siswa</div>
                        <a href="{{ route('siswa.dashboard') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('siswa.dashboard') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-gauge-high w-5 text-center mr-2.5 {{ request()->routeIs('siswa.dashboard') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Lihat Dashboard
                        </a>
                        <a href="{{ route('siswa.data_diri') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('siswa.data_diri') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-id-card w-5 text-center mr-2.5 {{ request()->routeIs('siswa.data_diri') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Lihat Data Diri
                        </a>
                        <a href="{{ route('siswa.data_diri.edit') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('siswa.data_diri.edit') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-user-pen w-5 text-center mr-2.5 {{ request()->routeIs('siswa.data_diri.edit') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Update Data Diri
                        </a>

                    @elseif ($role === 'guru')
                        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider px-3 mb-2">Menu Guru</div>
                        <a href="{{ route('guru.dashboard') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('guru.dashboard') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-gauge-high w-5 text-center mr-2.5 {{ request()->routeIs('guru.dashboard') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Lihat Dashboard
                        </a>
                        <a href="{{ route('guru.data_diri') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('guru.data_diri') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-address-card w-5 text-center mr-2.5 {{ request()->routeIs('guru.data_diri') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Lihat Data Diri
                        </a>
                        <a href="{{ route('guru.data_diri.edit') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('guru.data_diri.edit') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-user-pen w-5 text-center mr-2.5 {{ request()->routeIs('guru.data_diri.edit') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Update Data Diri
                        </a>

                    @elseif ($role === 'admin_yayasan')
                        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider px-3 mb-2">Menu Admin Yayasan</div>
                        <a href="{{ route('admin_yayasan.dashboard') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin_yayasan.dashboard') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-gauge-high w-5 text-center mr-2.5 {{ request()->routeIs('admin_yayasan.dashboard') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Lihat Dashboard
                        </a>
                        <a href="{{ route('admin_yayasan.data_anggota') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin_yayasan.data_anggota') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-users w-5 text-center mr-2.5 {{ request()->routeIs('admin_yayasan.data_anggota') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Lihat Data Anggota
                        </a>
                        <a href="{{ route('admin_yayasan.anggota.create', ['jenis' => 'siswa']) }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin_yayasan.anggota.create') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-user-plus w-5 text-center mr-2.5 {{ request()->routeIs('admin_yayasan.anggota.create') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Tambah Anggota
                        </a>

                    @elseif (in_array($role, ['admin_mi', 'admin_mts', 'admin_ma'], true))
                        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider px-3 mb-2">Menu {{ $roleTitle }}</div>
                        <a href="{{ route('admin_unit.dashboard') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin_unit.dashboard') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-gauge-high w-5 text-center mr-2.5 {{ request()->routeIs('admin_unit.dashboard') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Lihat Dashboard
                        </a>
                        <a href="{{ route('admin_unit.data_anggota') }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin_unit.data_anggota') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-users w-5 text-center mr-2.5 {{ request()->routeIs('admin_unit.data_anggota') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Lihat Data Anggota
                        </a>
                        <a href="{{ route('admin_unit.anggota.create', ['jenis' => 'siswa']) }}" 
                           class="flex items-center px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin_unit.anggota.create') ? 'bg-yaspia-700 text-white shadow-sm font-bold' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fa-solid fa-user-plus w-5 text-center mr-2.5 {{ request()->routeIs('admin_unit.anggota.create') ? 'text-white' : 'text-yaspia-600' }}"></i>
                            Tambah Anggota
                        </a>
                    @endif
                </nav>
            </div>

            <!-- Bottom Quick Logout -->
            <div class="pt-4 border-t border-gray-200">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin logout?')" class="w-full flex items-center justify-center px-3 py-2.5 rounded-xl text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 transition">
                        <i class="fa-solid fa-arrow-right-from-bracket mr-2"></i> Log Out {{ $roleTitle }}
                    </button>
                </form>
            </div>
        </aside>

        <!-- Mobile Drawer Navigation -->
        <div id="mobileSidebar" class="hidden fixed inset-0 z-50 bg-black/50 lg:hidden" onclick="this.classList.add('hidden')">
            <div class="w-64 bg-white h-full p-4 flex flex-col justify-between" onclick="event.stopPropagation()">
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-gray-200">
                        <span class="font-bold text-yaspia-900">Menu Navigasi</span>
                        <button onclick="document.getElementById('mobileSidebar').classList.add('hidden')" class="p-1 text-gray-500 hover:text-gray-700">
                            <i class="fa-solid fa-xmark text-lg"></i>
                        </button>
                    </div>

                    <nav class="space-y-1 text-sm font-medium">
                        @if ($role === 'siswa')
                            <a href="{{ route('siswa.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Lihat Dashboard</a>
                            <a href="{{ route('siswa.data_diri') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Lihat Data Diri</a>
                            <a href="{{ route('siswa.data_diri.edit') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Update Data Diri</a>
                        @elseif ($role === 'guru')
                            <a href="{{ route('guru.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Lihat Dashboard</a>
                            <a href="{{ route('guru.data_diri') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Lihat Data Diri</a>
                            <a href="{{ route('guru.data_diri.edit') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Update Data Diri</a>
                        @elseif ($role === 'admin_yayasan')
                            <a href="{{ route('admin_yayasan.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Lihat Dashboard</a>
                            <a href="{{ route('admin_yayasan.data_anggota') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Lihat Data Anggota</a>
                            <a href="{{ route('admin_yayasan.anggota.create') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Tambah Anggota</a>
                        @else
                            <a href="{{ route('admin_unit.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Lihat Dashboard</a>
                            <a href="{{ route('admin_unit.data_anggota') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Lihat Data Anggota</a>
                            <a href="{{ route('admin_unit.anggota.create') }}" class="block px-3 py-2 rounded-lg hover:bg-gray-100">Tambah Anggota</a>
                        @endif
                    </nav>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full py-2 bg-red-50 text-red-600 rounded-lg text-xs font-bold border border-red-200">
                        Logout
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content Area -->
        <main class="flex-grow p-4 sm:p-6 lg:p-8 overflow-x-hidden">
            <!-- Flash Message Alerts -->
            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-xl shadow-sm mb-6 flex items-center justify-between">
                    <div class="flex items-center space-x-3 text-emerald-800 text-sm font-medium">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-sm">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm mb-6 flex items-center justify-between">
                    <div class="flex items-center space-x-3 text-red-800 text-sm font-medium">
                        <i class="fa-solid fa-triangle-exclamation text-red-600 text-lg"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 text-sm">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm mb-6">
                    <div class="flex items-center space-x-2 text-red-800 text-sm font-bold mb-1">
                        <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                        <span>Harap perbaiki kesalahan berikut:</span>
                    </div>
                    <ul class="list-disc list-inside text-xs text-red-700 space-y-1">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

</body>
</html>
