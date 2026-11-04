@extends('layouts.dashboard')

@section('title', 'Dashboard Guru - YASPIA Grobogan')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative bg-gradient-to-r from-yaspia-800 to-teal-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg overflow-hidden">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/10 border-2 border-white/20 flex items-center justify-center text-white text-2xl font-extrabold uppercase shadow-inner">
                    {{ substr($guru->nama_guru, 0, 2) }}
                </div>
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-400/20 text-teal-300 border border-teal-400/30 mb-1">
                        Dewan Guru &bull; Unit {{ $guru->unitPendidikan->nama_unit ?? 'Yayasan' }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Selamat Datang, {{ $guru->nama_guru }}!
                    </h1>
                    <p class="text-xs sm:text-sm text-teal-100 mt-1">
                        NIP: <span class="font-bold">{{ $guru->NIP }}</span> &bull; Status: <span class="font-bold">Tenaga Pendidik Aktif</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('guru.data_diri') }}" class="px-4 py-2.5 rounded-xl bg-white text-yaspia-900 hover:bg-emerald-50 text-xs font-bold transition shadow-xs flex items-center gap-2">
                    <i class="fa-solid fa-address-card"></i> Lihat Data Diri
                </a>
                <a href="{{ route('guru.data_diri.edit') }}" class="px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-600 text-white text-xs font-bold transition border border-teal-500/50 flex items-center gap-2">
                    <i class="fa-solid fa-user-pen"></i> Update Data Diri
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Info Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Unit Pengampu</span>
            <div class="text-lg font-extrabold text-teal-800">
                Unit {{ $guru->unitPendidikan->nama_unit ?? 'Yayasan YASPIA' }}
            </div>
            <div class="text-[11px] text-gray-400 mt-1">Madrasah Terdaftar</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">NIP (Nomor Induk Pegawai)</span>
            <div class="text-lg font-extrabold text-gray-900">{{ $guru->NIP }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Identitas Kepegawaian</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Kontak Email Resmi</span>
            <div class="text-sm font-extrabold text-gray-900 truncate mt-1">{{ $guru->email }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Email Aktif</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Status Kepegawaian</span>
            <div class="text-lg font-extrabold text-emerald-600 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Aktif Mengajar
            </div>
            <div class="text-[11px] text-gray-400 mt-1">Tahun Ajaran Berjalan</div>
        </div>
    </div>

    <!-- Main Biodata Summary -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-id-card-clip"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-gray-900 text-base">Profil Ringkas Data Diri Guru</h3>
                    <p class="text-xs text-gray-500">Informasi biodata tenaga pendidik Yayasan YASPIA</p>
                </div>
            </div>
            <a href="{{ route('guru.data_diri') }}" class="text-xs font-bold text-teal-700 hover:text-teal-900 flex items-center gap-1.5">
                <span>Buka Detail Lengkap</span>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8 text-xs">
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 font-medium">Nama Lengkap & Gelar</span>
                <span class="font-bold text-gray-900 text-right">{{ $guru->nama_guru }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 font-medium">Nomor Induk Pegawai (NIP)</span>
                <span class="font-bold text-gray-900 text-right">{{ $guru->NIP }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 font-medium">Email</span>
                <span class="font-bold text-gray-900 text-right">{{ $guru->email }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 font-medium">Nomor HP / WhatsApp</span>
                <span class="font-bold text-emerald-700 text-right">{{ $guru->no_hp }}</span>
            </div>
            <div class="md:col-span-2 py-2">
                <span class="text-gray-500 font-medium block mb-1">Alamat Lengkap</span>
                <span class="font-medium text-gray-800 leading-relaxed">{{ $guru->alamat }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
