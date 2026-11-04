@extends('layouts.dashboard')

@section('title', 'Dashboard Admin ' . $unit->nama_unit . ' - YASPIA Grobogan')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="relative bg-gradient-to-r from-yaspia-800 to-emerald-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg overflow-hidden">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/10 border-2 border-white/20 flex items-center justify-center text-white text-3xl font-extrabold shadow-inner">
                    {{ $unit->nama_unit }}
                </div>
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 mb-1">
                        Administrator Wilayah &bull; Unit {{ $unit->nama_unit }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Panel Admin Madrasah {{ $unit->nama_unit }} YASPIA
                    </h1>
                    <p class="text-xs sm:text-sm text-emerald-100 mt-1">
                        Administrator: <span class="font-bold">{{ $admin->nama_admin ?? 'Admin Unit' }}</span> &bull; {{ $unit->alamat_unit }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin_unit.data_anggota') }}" class="px-4 py-2.5 rounded-xl bg-white text-yaspia-900 hover:bg-emerald-50 text-xs font-bold transition shadow-xs flex items-center gap-2">
                    <i class="fa-solid fa-users"></i> Lihat Data Anggota {{ $unit->nama_unit }}
                </a>
                <a href="{{ route('admin_unit.anggota.create', ['jenis' => 'siswa']) }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition shadow-xs flex items-center gap-2">
                    <i class="fa-solid fa-user-plus"></i> Tambah Anggota
                </a>
            </div>
        </div>
    </div>

    <!-- Unit Specific Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Total Anggota Unit {{ $unit->nama_unit }}</span>
            <div class="text-3xl font-extrabold text-yaspia-900">{{ $totalAnggota }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Siswa & Guru Terdaftar</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Total Siswa Unit {{ $unit->nama_unit }}</span>
            <div class="text-3xl font-extrabold text-emerald-600">{{ $totalSiswa }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Peserta Didik Aktif</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Total Guru Pengampu</span>
            <div class="text-3xl font-extrabold text-teal-600">{{ $totalGuru }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Tenaga Pendidik Unit</div>
        </div>
    </div>

    <!-- Quick Preview Tables -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Siswa Table Preview -->
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-3">
                <span class="font-bold text-xs text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-user-graduate text-yaspia-700"></i> Siswa Terbaru {{ $unit->nama_unit }}
                </span>
                <a href="{{ route('admin_unit.data_anggota', ['tab' => 'siswa']) }}" class="text-[11px] font-bold text-yaspia-700 hover:underline">
                    Semua Siswa &rarr;
                </a>
            </div>
            <div class="space-y-2 text-xs">
                @forelse ($recentSiswa as $s)
                    <div class="flex items-center justify-between p-2.5 rounded-xl hover:bg-gray-50 transition border border-gray-100">
                        <div>
                            <span class="font-bold text-gray-800 block">{{ $s->nama_siswa }}</span>
                            <span class="text-[10px] text-gray-400">NIS: {{ $s->NIS }} &bull; NISN: {{ $s->NISN }}</span>
                        </div>
                        <a href="{{ route('admin_unit.anggota.edit', ['jenis' => 'siswa', 'id' => $s->id_siswa]) }}" class="px-2.5 py-1 text-[11px] font-semibold text-yaspia-700 bg-yaspia-50 hover:bg-yaspia-100 rounded-lg">
                            Edit
                        </a>
                    </div>
                @empty
                    <div class="text-center py-4 text-xs text-gray-400">Belum ada siswa di unit ini.</div>
                @endforelse
            </div>
        </div>

        <!-- Guru Table Preview -->
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-3">
                <span class="font-bold text-xs text-gray-800 flex items-center gap-2">
                    <i class="fa-solid fa-chalkboard-user text-teal-700"></i> Guru Unit {{ $unit->nama_unit }}
                </span>
                <a href="{{ route('admin_unit.data_anggota', ['tab' => 'guru']) }}" class="text-[11px] font-bold text-teal-700 hover:underline">
                    Semua Guru &rarr;
                </a>
            </div>
            <div class="space-y-2 text-xs">
                @forelse ($recentGuru as $g)
                    <div class="flex items-center justify-between p-2.5 rounded-xl hover:bg-gray-50 transition border border-gray-100">
                        <div>
                            <span class="font-bold text-gray-800 block">{{ $g->nama_guru }}</span>
                            <span class="text-[10px] text-gray-400">NIP: {{ $g->NIP }} &bull; {{ $g->email }}</span>
                        </div>
                        <a href="{{ route('admin_unit.anggota.edit', ['jenis' => 'guru', 'id' => $g->id_guru]) }}" class="px-2.5 py-1 text-[11px] font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 rounded-lg">
                            Edit
                        </a>
                    </div>
                @empty
                    <div class="text-center py-4 text-xs text-gray-400">Belum ada guru di unit ini.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
