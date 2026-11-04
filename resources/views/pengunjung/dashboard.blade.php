@extends('layouts.app')

@section('title', 'Dashboard Pengunjung - Yayasan YASPIA Grobogan')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-yaspia-900 via-yaspia-800 to-emerald-950 text-white overflow-hidden py-16 sm:py-24">
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#fff_1px,transparent_1px)] [background-size:16px_16px]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-full bg-yaspia-700/60 border border-yaspia-500/40 text-yaspia-200 text-xs font-semibold backdrop-blur-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Modul Manajemen Siswa & Data Diri Terpadu</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Yayasan Pendidikan Islam <span class="text-emerald-300">YASPIA Grobogan</span>
                </h1>
                <p class="text-gray-200 text-base sm:text-lg leading-relaxed">
                    {{ $yayasan->deskripsi ?? 'Membina generasi qurani, berkarakter unggul, dan berdaya saing tinggi melalui integrasi pendidikan jenjang MI, MTs, dan MA.' }}
                </p>

                <!-- Search Box Shortcut -->
                <div class="bg-white p-2 rounded-2xl shadow-xl max-w-xl flex flex-col sm:flex-row gap-2 border border-yaspia-200">
                    <form action="{{ route('pengunjung.anggota') }}" method="GET" class="flex-grow flex items-center px-3">
                        <i class="fa-solid fa-magnifying-glass text-gray-400 mr-2.5"></i>
                        <input type="text" name="q" placeholder="Cari nama siswa, NIP guru, atau NIS..." class="w-full py-2.5 text-sm text-gray-800 focus:outline-hidden placeholder-gray-400">
                    </form>
                    <button onclick="document.forms[0].submit()" class="px-6 py-2.5 bg-yaspia-700 hover:bg-yaspia-800 text-white text-sm font-bold rounded-xl transition duration-150 flex items-center justify-center gap-2 shadow-sm">
                        <span>Cari Anggota</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </button>
                </div>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('pengunjung.anggota') }}" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-white backdrop-blur-xs border border-white/20 transition">
                        <i class="fa-solid fa-list mr-2 text-emerald-300"></i> Lihat Semua Anggota
                    </a>
                    <a href="{{ route('pengunjung.informasi') }}" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-white/10 hover:bg-white/20 text-white backdrop-blur-xs border border-white/20 transition">
                        <i class="fa-solid fa-building-columns mr-2 text-emerald-300"></i> Profil Yayasan & Unit
                    </a>
                </div>
            </div>

            <!-- Hero Highlights Card -->
            <div class="lg:col-span-5">
                <div class="bg-white/95 backdrop-blur-md rounded-3xl p-6 sm:p-8 text-slate-800 shadow-2xl border border-white">
                    <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-yaspia-100 text-yaspia-800 flex items-center justify-center text-lg font-bold">
                                <i class="fa-solid fa-mosque"></i>
                            </div>
                            <div>
                                <h3 class="font-extrabold text-gray-900 text-base">Portal Manajemen</h3>
                                <p class="text-xs text-gray-500">Akses Masuk Berdasarkan Peran</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full">
                            Online
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <a href="{{ route('login', ['role' => 'siswa']) }}" class="p-3.5 rounded-xl border border-gray-200 hover:border-yaspia-500 hover:bg-yaspia-50/50 transition group flex flex-col items-center text-center">
                            <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-base mb-2 group-hover:scale-110 transition">
                                <i class="fa-solid fa-user-graduate"></i>
                            </div>
                            <span class="text-xs font-bold text-gray-800 block">Login Siswa</span>
                            <span class="text-[10px] text-gray-500">Akses Data Diri</span>
                        </a>

                        <a href="{{ route('login', ['role' => 'guru']) }}" class="p-3.5 rounded-xl border border-gray-200 hover:border-yaspia-500 hover:bg-yaspia-50/50 transition group flex flex-col items-center text-center">
                            <div class="w-10 h-10 rounded-full bg-teal-100 text-teal-700 flex items-center justify-center text-base mb-2 group-hover:scale-110 transition">
                                <i class="fa-solid fa-chalkboard-user"></i>
                            </div>
                            <span class="text-xs font-bold text-gray-800 block">Login Guru</span>
                            <span class="text-[10px] text-gray-500">Akses Data Diri</span>
                        </a>

                        <a href="{{ route('login', ['role' => 'admin_yayasan']) }}" class="p-3.5 rounded-xl border border-gray-200 hover:border-yaspia-500 hover:bg-yaspia-50/50 transition group flex flex-col items-center text-center">
                            <div class="w-10 h-10 rounded-full bg-green-100 text-green-700 flex items-center justify-center text-base mb-2 group-hover:scale-110 transition">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                            <span class="text-xs font-bold text-gray-800 block">Admin Yayasan</span>
                            <span class="text-[10px] text-gray-500">Semua Unit</span>
                        </a>

                        <a href="{{ route('login', ['role' => 'admin_mi']) }}" class="p-3.5 rounded-xl border border-gray-200 hover:border-yaspia-500 hover:bg-yaspia-50/50 transition group flex flex-col items-center text-center">
                            <div class="w-10 h-10 rounded-full bg-lime-100 text-lime-700 flex items-center justify-center text-base mb-2 group-hover:scale-110 transition">
                                <i class="fa-solid fa-school"></i>
                            </div>
                            <span class="text-xs font-bold text-gray-800 block">Admin Unit</span>
                            <span class="text-[10px] text-gray-500">MI, MTs, MA</span>
                        </a>
                    </div>

                    <a href="{{ route('login') }}" class="w-full py-3 bg-yaspia-700 hover:bg-yaspia-800 text-white text-xs font-bold rounded-xl transition text-center flex items-center justify-center gap-2 shadow-sm">
                        <i class="fa-solid fa-key"></i> Buka Halaman Login Lengkap
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Counter -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Stat 1 -->
        <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-school-flag"></i>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-gray-900">{{ $totalUnit }}</div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Unit Pendidikan</div>
                <div class="text-[11px] text-emerald-600 font-medium">MI, MTs, dan MA</div>
            </div>
        </div>

        <!-- Stat 2 -->
        <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-yaspia-50 text-yaspia-700 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-user-graduate"></i>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-gray-900">{{ $totalSiswa }}</div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Siswa Terdaftar</div>
                <div class="text-[11px] text-yaspia-600 font-medium">Total peserta didik aktif</div>
            </div>
        </div>

        <!-- Stat 3 -->
        <div class="bg-white rounded-2xl p-6 shadow-md border border-gray-100 flex items-center space-x-4">
            <div class="w-14 h-14 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-2xl shrink-0">
                <i class="fa-solid fa-chalkboard-user"></i>
            </div>
            <div>
                <div class="text-3xl font-extrabold text-gray-900">{{ $totalGuru }}</div>
                <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Tenaga Pendidik / Guru</div>
                <div class="text-[11px] text-teal-600 font-medium">Dewan guru berpengalaman</div>
            </div>
        </div>
    </div>
</section>

<!-- Unit Pendidikan Showcase -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-12">
        <span class="text-xs font-bold uppercase tracking-wider text-yaspia-700 bg-yaspia-50 px-3 py-1 rounded-full border border-yaspia-200">
            Unit Naungan Yayasan
        </span>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-3 tracking-tight">
            Tiga Jenjang Pendidikan Terpadu
        </h2>
        <p class="text-gray-500 text-sm mt-2">
            Yayasan YASPIA Grobogan mengelola tiga tingkat madrasah formal berkualitas tinggi.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($units as $u)
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition-shadow group flex flex-col justify-between">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-12 h-12 rounded-xl bg-yaspia-700 text-white font-extrabold text-lg flex items-center justify-center shadow-xs">
                            {{ $u->nama_unit }}
                        </span>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Unit Resmi
                        </span>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        @if ($u->nama_unit === 'MI') Madrasah Ibtidaiyah (MI)
                        @elseif ($u->nama_unit === 'MTs') Madrasah Tsanawiyah (MTs)
                        @elseif ($u->nama_unit === 'MA') Madrasah Aliyah (MA)
                        @else Unit {{ $u->nama_unit }}
                        @endif
                    </h3>
                    
                    <p class="text-xs text-gray-600 mb-4 line-clamp-2">
                        <i class="fa-solid fa-location-dot text-yaspia-600 mr-1.5"></i> {{ $u->alamat_unit }}
                    </p>

                    <div class="grid grid-cols-2 gap-2 bg-gray-50 rounded-xl p-3 border border-gray-100 text-center text-xs">
                        <div>
                            <span class="text-gray-500 block text-[10px]">Siswa</span>
                            <span class="font-bold text-gray-800 text-sm">{{ $u->siswa_count }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-[10px]">Guru</span>
                            <span class="font-bold text-gray-800 text-sm">{{ $u->guru_count }}</span>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                    <a href="{{ route('pengunjung.anggota', ['unit' => $u->nama_unit]) }}" class="text-xs font-bold text-yaspia-700 hover:text-yaspia-900 flex items-center gap-1.5">
                        <span>Lihat Anggota {{ $u->nama_unit }}</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Preview Daftar Anggota -->
<section class="bg-white border-y border-gray-200 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-yaspia-700">Daftar Anggota Yayasan</span>
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight mt-1">Data Siswa & Dewan Guru</h2>
            </div>
            <a href="{{ route('pengunjung.anggota') }}" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-yaspia-800 bg-yaspia-50 hover:bg-yaspia-100 border border-yaspia-200 transition">
                <span>Lihat Seluruh Anggota</span>
                <i class="fa-solid fa-arrow-right ml-2 text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Siswa Preview -->
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-user-graduate text-yaspia-700"></i>
                        <h4 class="font-bold text-sm text-gray-900">Siswa Terbaru</h4>
                    </div>
                    <span class="text-xs text-gray-500 font-medium">Terdaftar di Sistem</span>
                </div>
                <div class="space-y-3">
                    @forelse ($recentSiswa as $s)
                        <div class="bg-white p-3.5 rounded-xl border border-gray-200 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs uppercase">
                                    {{ substr($s->nama_siswa, 0, 2) }}
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-gray-900">{{ $s->nama_siswa }}</div>
                                    <div class="text-[11px] text-gray-500">NIS: {{ $s->NIS }} &bull; NISN: {{ $s->NISN }}</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-yaspia-100 text-yaspia-800">
                                {{ $s->unitPendidikan->nama_unit ?? '-' }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-4 text-xs text-gray-400">Belum ada data siswa.</div>
                    @endforelse
                </div>
            </div>

            <!-- Guru Preview -->
            <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <i class="fa-solid fa-chalkboard-user text-teal-700"></i>
                        <h4 class="font-bold text-sm text-gray-900">Dewan Guru</h4>
                    </div>
                    <span class="text-xs text-gray-500 font-medium">Tenaga Pendidik</span>
                </div>
                <div class="space-y-3">
                    @forelse ($recentGuru as $g)
                        <div class="bg-white p-3.5 rounded-xl border border-gray-200 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-full bg-teal-100 text-teal-800 flex items-center justify-center font-bold text-xs uppercase">
                                    {{ substr($g->nama_guru, 0, 2) }}
                                </div>
                                <div>
                                    <div class="text-xs font-bold text-gray-900">{{ $g->nama_guru }}</div>
                                    <div class="text-[11px] text-gray-500">NIP: {{ $g->NIP }}</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-teal-100 text-teal-800">
                                {{ $g->unitPendidikan->nama_unit ?? 'Yayasan' }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-4 text-xs text-gray-400">Belum ada data guru.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Informasi Kontak & Lokasi Yayasan -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-gradient-to-r from-yaspia-800 to-yaspia-900 rounded-3xl text-white p-8 sm:p-12 shadow-xl">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-yaspia-300">Sekretariat Yayasan</span>
                <h3 class="text-2xl sm:text-3xl font-extrabold mt-2 tracking-tight">{{ $yayasan->nama_yayasan }}</h3>
                <p class="text-sm text-gray-200 mt-4 leading-relaxed">
                    Kami membuka layanan informasi, mutasi siswa, verifikasi data induk kesiswaan, serta pendaftaran santri baru untuk jenjang MI, MTs, dan MA.
                </p>
                <div class="mt-6 space-y-2.5 text-xs text-gray-200">
                    <p><i class="fa-solid fa-map-location-dot text-emerald-400 w-5"></i> {{ $yayasan->alamat }}</p>
                    <p><i class="fa-solid fa-phone text-emerald-400 w-5"></i> {{ $yayasan->no_telepon }}</p>
                    <p><i class="fa-solid fa-envelope text-emerald-400 w-5"></i> {{ $yayasan->email }}</p>
                </div>
            </div>
            <div class="bg-white/10 p-6 rounded-2xl border border-white/20 backdrop-blur-xs flex flex-col justify-center space-y-4">
                <h4 class="font-bold text-sm text-emerald-300">Butuh Informasi Lebih Lengkap?</h4>
                <p class="text-xs text-gray-200">
                    Kunjungi halaman profil dan visi misi Yayasan YASPIA Grobogan atau hubungi panitia madrasah.
                </p>
                <a href="{{ route('pengunjung.informasi') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-white text-yaspia-900 font-bold text-xs hover:bg-gray-100 transition shadow-sm">
                    <i class="fa-solid fa-circle-info mr-2"></i> Buka Informasi Yayasan Lengkap
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
