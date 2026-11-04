@extends('layouts.app')

@section('title', 'Daftar & Cari Anggota Yayasan - YASPIA Grobogan')

@section('content')
<div class="bg-gradient-to-b from-yaspia-900 to-yaspia-800 text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-emerald-300 border border-white/20 mb-3">
                <i class="fa-solid fa-users mr-1.5"></i> Modul Manajemen Siswa & Guru
            </span>
            <h1 class="text-3xl font-extrabold tracking-tight">Daftar Anggota Yayasan YASPIA</h1>
            <p class="text-gray-200 text-sm mt-2">
                Halaman pencarian dan penelusuran data siswa serta dewan guru di lingkungan Yayasan Pendidikan Islam Al-Hikmah Grobogan (MI, MTs, MA).
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6">
    <!-- Filter and Search Bar -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
        <form action="{{ route('pengunjung.anggota') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <!-- Search input -->
                <div class="md:col-span-6 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari berdasarkan nama, NIS, NISN, atau NIP..." 
                           class="w-full pl-10 pr-4 py-2.5 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                </div>

                <!-- Unit Filter -->
                <div class="md:col-span-3">
                    <select name="unit" class="w-full py-2.5 px-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                        <option value="">Semua Unit Pendidikan</option>
                        @foreach ($units as $u)
                            <option value="{{ $u->nama_unit }}" {{ $selectedUnit === $u->nama_unit ? 'selected' : '' }}>
                                Unit {{ $u->nama_unit }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Type Filter -->
                <div class="md:col-span-3">
                    <select name="tipe" class="w-full py-2.5 px-3 bg-gray-50 border border-gray-300 rounded-xl text-sm focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                        <option value="all" {{ $selectedTipe === 'all' ? 'selected' : '' }}>Semua Kategori (Siswa & Guru)</option>
                        <option value="siswa" {{ $selectedTipe === 'siswa' ? 'selected' : '' }}>Hanya Siswa</option>
                        <option value="guru" {{ $selectedTipe === 'guru' ? 'selected' : '' }}>Hanya Guru / Tenaga Pendidik</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-gray-100 text-xs">
                <div class="text-gray-500">
                    Ditemukan <span class="font-bold text-gray-800">{{ $totalHasil }}</span> data anggota
                    @if ($search)
                        dengan kata kunci "<span class="text-yaspia-700 font-semibold">{{ $search }}</span>"
                    @endif
                    @if ($selectedUnit)
                        di Unit <span class="text-yaspia-700 font-semibold">{{ $selectedUnit }}</span>
                    @endif
                </div>

                <div class="flex items-center space-x-2">
                    @if ($search || $selectedUnit || $selectedTipe !== 'all')
                        <a href="{{ route('pengunjung.anggota') }}" class="px-3 py-1.5 rounded-lg text-gray-500 hover:text-gray-800 bg-gray-100 hover:bg-gray-200 transition">
                            <i class="fa-solid fa-rotate-left mr-1"></i> Reset Filter
                        </a>
                    @endif
                    <button type="submit" class="px-5 py-2 rounded-xl bg-yaspia-700 hover:bg-yaspia-800 text-white font-bold transition shadow-sm">
                        <i class="fa-solid fa-filter mr-1.5"></i> Terapkan Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
    <!-- Siswa Section -->
    @if ($selectedTipe === 'all' || $selectedTipe === 'siswa')
        <div>
            <div class="flex items-center justify-between mb-6 pb-2 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-user-graduate"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Daftar Siswa Yayasan YASPIA</h2>
                        <p class="text-xs text-gray-500">Data resmi siswa terdaftar di madrasah</p>
                    </div>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $daftarSiswa instanceof \Illuminate\Pagination\LengthAwarePaginator ? $daftarSiswa->total() : 0 }} Siswa
                </span>
            </div>

            @if ($daftarSiswa->isEmpty())
                <div class="bg-white rounded-2xl p-8 text-center border border-gray-200">
                    <div class="w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3 text-xl">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <div class="text-sm font-bold text-gray-700">Tidak ada data siswa ditemukan</div>
                    <div class="text-xs text-gray-500 mt-1">Coba gunakan kata kunci pencarian lain atau ubah filter unit.</div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($daftarSiswa as $siswa)
                        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                            <div>
                                <div class="flex items-start justify-between mb-4">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-500 to-yaspia-700 text-white flex items-center justify-center font-bold text-base shadow-xs overflow-hidden">
                                        @if ($siswa->foto && Storage::disk('public')->exists($siswa->foto))
                                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama_siswa }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr($siswa->nama_siswa, 0, 2) }}
                                        @endif
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-yaspia-100 text-yaspia-800 border border-yaspia-200">
                                        Unit {{ $siswa->unitPendidikan->nama_unit ?? '-' }}
                                    </span>
                                </div>

                                <h3 class="font-extrabold text-sm text-gray-900 leading-snug">{{ $siswa->nama_siswa }}</h3>
                                
                                <div class="mt-3 space-y-1 text-xs text-gray-500">
                                    <p><span class="font-medium text-gray-700">NIS:</span> {{ $siswa->NIS }}</p>
                                    <p><span class="font-medium text-gray-700">NISN:</span> {{ $siswa->NISN }}</p>
                                    <p><span class="font-medium text-gray-700">Jenis Kelamin:</span> {{ $siswa->jenis_kelamin }}</p>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t border-gray-100 text-[11px] text-gray-500 flex items-center justify-between">
                                <span class="flex items-center gap-1">
                                    <i class="fa-solid fa-location-dot text-gray-400"></i> {{ Str::limit($siswa->tempat_lahir, 15) }}
                                </span>
                                <span class="font-medium text-emerald-600">Siswa Aktif</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($daftarSiswa instanceof \Illuminate\Pagination\LengthAwarePaginator && $daftarSiswa->hasPages())
                    <div class="mt-6">
                        {{ $daftarSiswa->appends(request()->query())->links() }}
                    </div>
                @endif
            @endif
        </div>
    @endif

    <!-- Guru Section -->
    @if ($selectedTipe === 'all' || $selectedTipe === 'guru')
        <div>
            <div class="flex items-center justify-between mb-6 pb-2 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-lg bg-teal-100 text-teal-800 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Daftar Dewan Guru & Tenaga Pendidik</h2>
                        <p class="text-xs text-gray-500">Tenaga pendidik pengampu di madrasah YASPIA</p>
                    </div>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-teal-50 text-teal-700 border border-teal-200">
                    {{ $daftarGuru instanceof \Illuminate\Pagination\LengthAwarePaginator ? $daftarGuru->total() : 0 }} Guru
                </span>
            </div>

            @if ($daftarGuru->isEmpty())
                <div class="bg-white rounded-2xl p-8 text-center border border-gray-200">
                    <div class="w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3 text-xl">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <div class="text-sm font-bold text-gray-700">Tidak ada data dewan guru ditemukan</div>
                    <div class="text-xs text-gray-500 mt-1">Coba sesuaikan kata kunci pencarian atau ubah unit.</div>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($daftarGuru as $guru)
                        <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-xs hover:shadow-md transition-shadow flex flex-col justify-between">
                            <div>
                                <div class="flex items-start justify-between mb-4">
                                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-teal-500 to-yaspia-800 text-white flex items-center justify-center font-bold text-base shadow-xs">
                                        {{ substr($guru->nama_guru, 0, 2) }}
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-100 text-teal-800 border border-teal-200">
                                        Unit {{ $guru->unitPendidikan->nama_unit ?? 'Yayasan' }}
                                    </span>
                                </div>

                                <h3 class="font-extrabold text-sm text-gray-900 leading-snug">{{ $guru->nama_guru }}</h3>
                                
                                <div class="mt-3 space-y-1 text-xs text-gray-500">
                                    <p><span class="font-medium text-gray-700">NIP:</span> {{ $guru->NIP }}</p>
                                    <p class="truncate"><span class="font-medium text-gray-700">Email:</span> {{ $guru->email }}</p>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-t border-gray-100 text-[11px] text-gray-500 flex items-center justify-between">
                                <span class="flex items-center gap-1">
                                    <i class="fa-solid fa-phone text-gray-400"></i> {{ Str::limit($guru->no_hp, 14) }}
                                </span>
                                <span class="font-medium text-teal-600">Pendidik</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($daftarGuru instanceof \Illuminate\Pagination\LengthAwarePaginator && $daftarGuru->hasPages())
                    <div class="mt-6">
                        {{ $daftarGuru->appends(request()->query())->links() }}
                    </div>
                @endif
            @endif
        </div>
    @endif
</div>
@endsection
