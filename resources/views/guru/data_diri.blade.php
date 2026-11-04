@extends('layouts.dashboard')

@section('title', 'Data Diri Guru - YASPIA Grobogan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex text-xs text-gray-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('guru.dashboard') }}" class="hover:text-yaspia-700">Dashboard Guru</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-teal-800 font-bold">Lihat Data Diri</span>
            </nav>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Biodata Lengkap Guru</h1>
            <p class="text-xs text-gray-500">Tampilan resmi data diri dewan guru Yayasan YASPIA</p>
        </div>

        <a href="{{ route('guru.data_diri.edit') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold transition shadow-sm gap-2">
            <i class="fa-solid fa-user-pen"></i> Update Data Diri
        </a>
    </div>

    <!-- Main Biodata Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-200 shadow-sm">
        
        <!-- Header Profile Identity -->
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 pb-8 border-b border-gray-200">
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-gradient-to-br from-teal-500 to-yaspia-800 text-white flex items-center justify-center text-3xl font-extrabold shadow-md shrink-0">
                {{ substr($guru->nama_guru, 0, 2) }}
            </div>

            <div class="text-center sm:text-left flex-grow">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mb-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-800 border border-teal-200">
                        Pendidik &bull; Unit {{ $guru->unitPendidikan->nama_unit ?? 'Yayasan' }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        Status: Aktif Mengajar
                    </span>
                </div>
                <h2 class="text-2xl font-extrabold text-gray-900">{{ $guru->nama_guru }}</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Nomor Induk Pegawai: <span class="font-bold text-gray-800">{{ $guru->NIP }}</span>
                </p>
                <p class="text-xs text-teal-700 font-semibold mt-1">
                    <i class="fa-solid fa-building-columns mr-1"></i> Yayasan Pendidikan Islam Al-Hikmah Grobogan
                </p>
            </div>
        </div>

        <!-- Detail Table Attributes -->
        <div class="mt-8">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Informasi Kepegawaian & Kontak</h3>
            
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Nomor Induk Pegawai (NIP)</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $guru->NIP }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Nama Lengkap & Gelar</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $guru->nama_guru }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Unit Pendidikan Tugas</dt>
                    <dd class="text-sm font-bold text-teal-800 mt-0.5">
                        Madrasah {{ $guru->unitPendidikan->nama_unit ?? 'Yayasan' }} YASPIA
                    </dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Alamat Email Resmi</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $guru->email }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Nomor HP / WhatsApp</dt>
                    <dd class="text-sm font-bold text-emerald-700 mt-0.5">{{ $guru->no_hp }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Username Akun</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $guru->akun->username ?? '-' }}</dd>
                </div>

                <div class="sm:col-span-2 bg-gray-50/70 p-4 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Alamat Domisili Lengkap</dt>
                    <dd class="text-sm font-medium text-gray-900 mt-1 leading-relaxed">{{ $guru->alamat }}</dd>
                </div>
            </dl>
        </div>

        <!-- Footer Action -->
        <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end">
            <a href="{{ route('guru.data_diri.edit') }}" class="px-6 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square"></i> Perbarui Data Diri Ini
            </a>
        </div>
    </div>
</div>
@endsection
