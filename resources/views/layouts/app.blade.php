<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Yayasan YASPIA Grobogan - Modul Manajemen Siswa')</title>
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
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- Top Announcement Bar -->
    <div class="bg-yaspia-900 text-white text-xs py-2 px-4 border-b border-yaspia-800">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center space-x-4">
                <span><i class="fa-solid fa-phone text-yaspia-300 mr-1.5"></i> (0292) 421589</span>
                <span><i class="fa-solid fa-envelope text-yaspia-300 mr-1.5"></i> info@yaspia-grobogan.sch.id</span>
            </div>
            <div class="flex items-center space-x-3">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yaspia-800 text-yaspia-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400 mr-1.5"></span> Unit: MI &bull; MTs &bull; MA
                </span>
                <span>Grobogan, Jawa Tengah</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Brand / Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3 group">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-yaspia-700 to-yaspia-900 flex items-center justify-center text-white text-2xl shadow-md group-hover:scale-105 transition-transform duration-200">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <div>
                        <div class="text-xl font-extrabold tracking-tight text-yaspia-900 flex items-center gap-2">
                            <span>YASPIA GROBOGAN</span>
                            <span class="text-[10px] uppercase font-bold tracking-wider bg-yaspia-100 text-yaspia-800 px-2 py-0.5 rounded-full border border-yaspia-200">Yayasan</span>
                        </div>
                        <p class="text-xs text-gray-500 font-medium">Modul Manajemen Data Diri & Siswa Terpadu</p>
                    </div>
                </a>

                <!-- Desktop Navigation Links -->
                <nav class="hidden md:flex items-center space-x-1 lg:space-x-2">
                    <a href="{{ route('home') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('home') ? 'bg-yaspia-50 text-yaspia-800 font-bold' : 'text-gray-600 hover:text-yaspia-800 hover:bg-gray-100' }}">
                        <i class="fa-solid fa-house mr-1.5 text-yaspia-600"></i> Dashboard
                    </a>
                    <a href="{{ route('pengunjung.anggota') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('pengunjung.anggota') ? 'bg-yaspia-50 text-yaspia-800 font-bold' : 'text-gray-600 hover:text-yaspia-800 hover:bg-gray-100' }}">
                        <i class="fa-solid fa-users mr-1.5 text-yaspia-600"></i> Daftar Anggota
                    </a>
                    <a href="{{ route('pengunjung.informasi') }}" 
                       class="px-4 py-2 rounded-lg text-sm font-semibold transition-colors {{ request()->routeIs('pengunjung.informasi') ? 'bg-yaspia-50 text-yaspia-800 font-bold' : 'text-gray-600 hover:text-yaspia-800 hover:bg-gray-100' }}">
                        <i class="fa-solid fa-circle-info mr-1.5 text-yaspia-600"></i> Informasi Yayasan
                    </a>
                </nav>

                <!-- Auth Action Button -->
                <div class="flex items-center space-x-3">
                    @auth
                        @php
                            $user = Auth::user();
                            $dashboardRoute = match($user->role) {
                                'siswa' => route('siswa.dashboard'),
                                'guru' => route('guru.dashboard'),
                                'admin_yayasan' => route('admin_yayasan.dashboard'),
                                'admin_mi', 'admin_mts', 'admin_ma' => route('admin_unit.dashboard'),
                                default => route('home'),
                            };
                            $roleLabel = match($user->role) {
                                'siswa' => 'Siswa',
                                'guru' => 'Guru',
                                'admin_yayasan' => 'Admin Yayasan',
                                'admin_mi' => 'Admin MI',
                                'admin_mts' => 'Admin MTs',
                                'admin_ma' => 'Admin MA',
                                default => 'Akun',
                            };
                        @endphp
                        <a href="{{ $dashboardRoute }}" class="inline-flex items-center px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-yaspia-700 hover:bg-yaspia-800 shadow-sm transition duration-150">
                            <i class="fa-solid fa-gauge-high mr-2"></i> Panel {{ $roleLabel }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-gray-500 hover:text-red-600 rounded-lg hover:bg-red-50 transition" title="Logout">
                                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-bold text-white bg-gradient-to-r from-yaspia-600 to-yaspia-800 hover:from-yaspia-700 hover:to-yaspia-900 shadow-md hover:shadow-lg transition-all duration-200">
                            <i class="fa-solid fa-right-to-bracket mr-2"></i> Masuk / Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div class="md:hidden border-t border-gray-100 bg-gray-50 px-4 py-2 flex justify-around text-xs font-semibold">
            <a href="{{ route('home') }}" class="py-2 px-3 rounded-lg text-center {{ request()->routeIs('home') ? 'text-yaspia-700 font-bold bg-white shadow-sm' : 'text-gray-600' }}">
                <i class="fa-solid fa-house block text-base mb-0.5"></i> Dashboard
            </a>
            <a href="{{ route('pengunjung.anggota') }}" class="py-2 px-3 rounded-lg text-center {{ request()->routeIs('pengunjung.anggota') ? 'text-yaspia-700 font-bold bg-white shadow-sm' : 'text-gray-600' }}">
                <i class="fa-solid fa-users block text-base mb-0.5"></i> Anggota
            </a>
            <a href="{{ route('pengunjung.informasi') }}" class="py-2 px-3 rounded-lg text-center {{ request()->routeIs('pengunjung.informasi') ? 'text-yaspia-700 font-bold bg-white shadow-sm' : 'text-gray-600' }}">
                <i class="fa-solid fa-circle-info block text-base mb-0.5"></i> Informasi
            </a>
        </div>
    </header>

    <!-- Notification Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if (session('success'))
            <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-xl shadow-sm mb-4 flex items-center justify-between">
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
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm mb-4 flex items-center justify-between">
                <div class="flex items-center space-x-3 text-red-800 text-sm font-medium">
                    <i class="fa-solid fa-triangle-exclamation text-red-600 text-lg"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700 text-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- Main Content Area -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-yaspia-950 text-white mt-16 border-t-4 border-yaspia-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Col 1 -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 rounded-lg bg-yaspia-700 flex items-center justify-center text-white text-xl">
                            <i class="fa-solid fa-graduation-cap"></i>
                        </div>
                        <span class="text-lg font-bold tracking-tight">YAYASAN YASPIA GROBOGAN</span>
                    </div>
                    <p class="text-gray-300 text-sm leading-relaxed max-w-md">
                        Sistem Informasi Manajemen Data Diri & Kesiswaan Yayasan Pendidikan Islam Al-Hikmah (YASPIA) Grobogan. Mengelola integrasi data siswa, tenaga pendidik, dan unit pendidikan MI, MTs, dan MA secara terpadu.
                    </p>
                    <div class="flex space-x-3 text-yaspia-300 text-base">
                        <span class="w-8 h-8 rounded-full bg-yaspia-900 border border-yaspia-800 flex items-center justify-center hover:bg-yaspia-800 transition"><i class="fa-brands fa-facebook-f"></i></span>
                        <span class="w-8 h-8 rounded-full bg-yaspia-900 border border-yaspia-800 flex items-center justify-center hover:bg-yaspia-800 transition"><i class="fa-brands fa-instagram"></i></span>
                        <span class="w-8 h-8 rounded-full bg-yaspia-900 border border-yaspia-800 flex items-center justify-center hover:bg-yaspia-800 transition"><i class="fa-brands fa-youtube"></i></span>
                        <span class="w-8 h-8 rounded-full bg-yaspia-900 border border-yaspia-800 flex items-center justify-center hover:bg-yaspia-800 transition"><i class="fa-brands fa-whatsapp"></i></span>
                    </div>
                </div>

                <!-- Col 2: Unit Pendidikan -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-yaspia-300 mb-4">Unit Pendidikan</h4>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-angle-right text-xs text-yaspia-400"></i>
                            <span>Madrasah Ibtidaiyah (MI)</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-angle-right text-xs text-yaspia-400"></i>
                            <span>Madrasah Tsanawiyah (MTs)</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <i class="fa-solid fa-angle-right text-xs text-yaspia-400"></i>
                            <span>Madrasah Aliyah (MA)</span>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Portal Login Pengguna -->
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-yaspia-300 mb-4">Akses Masuk (Login)</h4>
                    <ul class="space-y-2 text-sm text-gray-300">
                        <li>
                            <a href="{{ route('login', ['role' => 'siswa']) }}" class="hover:text-white transition flex items-center gap-1.5">
                                <i class="fa-solid fa-user-graduate text-xs text-yaspia-400"></i> Login Siswa
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login', ['role' => 'guru']) }}" class="hover:text-white transition flex items-center gap-1.5">
                                <i class="fa-solid fa-chalkboard-user text-xs text-yaspia-400"></i> Login Guru
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login', ['role' => 'admin_yayasan']) }}" class="hover:text-white transition flex items-center gap-1.5">
                                <i class="fa-solid fa-shield-halved text-xs text-yaspia-400"></i> Login Admin Yayasan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('login', ['role' => 'admin_mi']) }}" class="hover:text-white transition flex items-center gap-1.5">
                                <i class="fa-solid fa-school text-xs text-yaspia-400"></i> Login Admin MI / MTs / MA
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-yaspia-900 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-400 gap-4">
                <p>&copy; {{ date('Y') }} Yayasan YASPIA Grobogan. Modul Manajemen Siswa - Kelompok 3.</p>
                <p class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span> Sistem Operasional & Aktif
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
