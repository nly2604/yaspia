@extends('layouts.dashboard')

@section('title', 'Dashboard Admin Yayasan - YASPIA Grobogan')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="relative bg-gradient-to-r from-yaspia-900 via-yaspia-800 to-emerald-950 rounded-3xl p-6 sm:p-8 text-white shadow-lg overflow-hidden">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/10 border-2 border-white/20 flex items-center justify-center text-white text-3xl font-extrabold shadow-inner">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-green-400/20 text-emerald-300 border border-emerald-400/30 mb-1">
                        Pusat Administrator &bull; Seluruh Unit
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Panel Admin Yayasan YASPIA
                    </h1>
                    <p class="text-xs sm:text-sm text-emerald-100 mt-1">
                        Administrator: <span class="font-bold">{{ $admin->nama_admin ?? 'Admin Pusat' }}</span> &bull; {{ $yayasan->nama_yayasan ?? 'Yayasan YASPIA' }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin_yayasan.data_anggota') }}" class="px-4 py-2.5 rounded-xl bg-white text-yaspia-900 hover:bg-emerald-50 text-xs font-bold transition shadow-xs flex items-center gap-2">
                    <i class="fa-solid fa-users"></i> Lihat Data Anggota
                </a>
                <a href="{{ route('admin_yayasan.anggota.create', ['jenis' => 'siswa']) }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-xs flex items-center gap-2">
                    <i class="fa-solid fa-user-plus"></i> Tambah Anggota
                </a>
            </div>
        </div>
    </div>

    <!-- Foundation Overview Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Total Seluruh Anggota</span>
            <div class="text-2xl font-extrabold text-yaspia-900">{{ $totalAnggota }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Siswa + Dewan Guru</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Total Siswa Terdaftar</span>
            <div class="text-2xl font-extrabold text-emerald-600">{{ $totalSiswa }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Di MI, MTs, dan MA</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Total Dewan Guru</span>
            <div class="text-2xl font-extrabold text-teal-600">{{ $totalGuru }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Tenaga Pendidik Aktif</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Unit Pendidikan</span>
            <div class="text-2xl font-extrabold text-gray-900">{{ $units->count() }} Unit</div>
            <div class="text-[11px] text-emerald-600 font-semibold mt-1">MI, MTs, MA Terpadu</div>
        </div>
    </div>

    <!-- Unit Breakdown Cards -->
    <div>
        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Distribusi Data Anggota Per Unit Pendidikan</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($units as $u)
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-xs">
                    <div class="flex items-center justify-between mb-3">
                        <span class="w-10 h-10 rounded-xl bg-yaspia-700 text-white font-extrabold text-sm flex items-center justify-center">
                            {{ $u->nama_unit }}
                        </span>
                        <a href="{{ route('admin_yayasan.data_anggota', ['unit' => $u->nama_unit]) }}" class="text-[11px] font-bold text-yaspia-700 hover:text-yaspia-900 flex items-center gap-1">
                            <span>Kelola Data</span>
                            <i class="fa-solid fa-arrow-right text-[9px]"></i>
                        </a>
                    </div>
                    
                    <h4 class="font-extrabold text-sm text-gray-900">
                        @if ($u->nama_unit === 'MI') Madrasah Ibtidaiyah (MI)
                        @elseif ($u->nama_unit === 'MTs') Madrasah Tsanawiyah (MTs)
                        @elseif ($u->nama_unit === 'MA') Madrasah Aliyah (MA)
                        @else Unit {{ $u->nama_unit }}
                        @endif
                    </h4>
                    <p class="text-[11px] text-gray-500 truncate mt-0.5">{{ $u->alamat_unit }}</p>

                    <div class="grid grid-cols-2 gap-2 mt-4 pt-3 border-t border-gray-100 text-center text-xs">
                        <div class="bg-emerald-50/60 p-2 rounded-lg">
                            <span class="text-[10px] text-emerald-700 block font-semibold">Siswa</span>
                            <span class="font-extrabold text-gray-900 text-sm">{{ $u->siswa_count }}</span>
                        </div>
                        <div class="bg-teal-50/60 p-2 rounded-lg">
                            <span class="text-[10px] text-teal-700 block font-semibold">Guru</span>
                            <span class="font-extrabold text-gray-900 text-sm">{{ $u->guru_count }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Quick Preview Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Siswa Table Preview -->
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-3">
                <span class="font-bold text-xs text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-user-graduate text-yaspia-700"></i> Siswa Terbaru (Semua Unit)
                </span>
                <a href="{{ route('admin_yayasan.data_anggota', ['tab' => 'siswa']) }}" class="text-[11px] font-bold text-yaspia-700 hover:underline">
                    Semua Siswa &rarr;
                </a>
            </div>
            <div class="space-y-2 text-xs">
                @forelse ($recentSiswa as $s)
                    <div class="flex items-center justify-between p-2.5 rounded-xl hover:bg-gray-50 transition border border-gray-100">
                        <div>
                            <span class="font-bold text-gray-800 block">{{ $s->nama_siswa }}</span>
                            <span class="text-[10px] text-gray-400">NIS: {{ $s->NIS }} &bull; Unit: {{ $s->unitPendidikan->nama_unit ?? '-' }}</span>
                        </div>
                        <a href="{{ route('admin_yayasan.anggota.edit', ['jenis' => 'siswa', 'id' => $s->id_siswa]) }}" class="px-2.5 py-1 text-[11px] font-semibold text-yaspia-700 bg-yaspia-50 hover:bg-yaspia-100 rounded-lg">
                            Edit
                        </a>
                    </div>
                @empty
                    <div class="text-center py-4 text-xs text-gray-400">Belum ada siswa.</div>
                @endforelse
            </div>
        </div>

        <!-- Guru Table Preview -->
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-3">
                <span class="font-bold text-xs text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-chalkboard-user text-teal-700"></i> Dewan Guru Terbaru
                </span>
                <a href="{{ route('admin_yayasan.data_anggota', ['tab' => 'guru']) }}" class="text-[11px] font-bold text-teal-700 hover:underline">
                    Semua Guru &rarr;
                </a>
            </div>
            <div class="space-y-2 text-xs">
                @forelse ($recentGuru as $g)
                    <div class="flex items-center justify-between p-2.5 rounded-xl hover:bg-gray-50 transition border border-gray-100">
                        <div>
                            <span class="font-bold text-gray-800 block">{{ $g->nama_guru }}</span>
                            <span class="text-[10px] text-gray-400">NIP: {{ $g->NIP }} &bull; Unit: {{ $g->unitPendidikan->nama_unit ?? 'Yayasan' }}</span>
                        </div>
                        <a href="{{ route('admin_yayasan.anggota.edit', ['jenis' => 'guru', 'id' => $g->id_guru]) }}" class="px-2.5 py-1 text-[11px] font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 rounded-lg">
                            Edit
                        </a>
                    </div>
                @empty
                    <div class="text-center py-4 text-xs text-gray-400">Belum ada guru.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
