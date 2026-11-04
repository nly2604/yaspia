@extends('layouts.dashboard')

@section('title', 'Data Diri Siswa - YASPIA Grobogan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex text-xs text-gray-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('siswa.dashboard') }}" class="hover:text-yaspia-700">Dashboard Siswa</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-yaspia-800 font-bold">Lihat Data Diri</span>
            </nav>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Biodata Lengkap Siswa</h1>
            <p class="text-xs text-gray-500">Tampilan lengkap data diri kesiswaan Yayasan YASPIA</p>
        </div>

        <a href="{{ route('siswa.data_diri.edit') }}" class="inline-flex items-center px-4 py-2.5 rounded-xl bg-yaspia-700 hover:bg-yaspia-800 text-white text-xs font-bold transition shadow-sm gap-2">
            <i class="fa-solid fa-user-pen"></i> Update Data Diri
        </a>
    </div>

    <!-- Main Biodata Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-200 shadow-sm">
        
        <!-- Header Profile Identity -->
        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 pb-8 border-b border-gray-200">
            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl bg-gradient-to-br from-emerald-500 to-yaspia-800 text-white flex items-center justify-center text-3xl font-extrabold shadow-md overflow-hidden shrink-0">
                @if ($siswa->foto && Storage::disk('public')->exists($siswa->foto))
                    <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama_siswa }}" class="w-full h-full object-cover">
                @else
                    {{ substr($siswa->nama_siswa, 0, 2) }}
                @endif
            </div>

            <div class="text-center sm:text-left flex-grow">
                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 mb-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-yaspia-100 text-yaspia-800 border border-yaspia-200">
                        Unit {{ $siswa->unitPendidikan->nama_unit ?? '-' }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        Status: Aktif
                    </span>
                </div>
                <h2 class="text-2xl font-extrabold text-gray-900">{{ $siswa->nama_siswa }}</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Nomor Induk Siswa: <span class="font-bold text-gray-800">{{ $siswa->NIS }}</span> &bull; NISN: <span class="font-bold text-gray-800">{{ $siswa->NISN }}</span>
                </p>
                <p class="text-xs text-emerald-700 font-semibold mt-1">
                    <i class="fa-solid fa-building-columns mr-1"></i> Yayasan Pendidikan Islam Al-Hikmah Grobogan
                </p>
            </div>
        </div>

        <!-- Detail Table Attributes -->
        <div class="mt-8">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Informasi Identitas & Kependudukan</h3>
            
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-xs">
                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Nomor Induk Siswa (NIS)</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $siswa->NIS }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Nomor Induk Siswa Nasional (NISN)</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $siswa->NISN }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Nomor Induk Kependudukan (NIK)</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $siswa->NIK }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Unit Pendidikan</dt>
                    <dd class="text-sm font-bold text-yaspia-800 mt-0.5">
                        Madrasah {{ $siswa->unitPendidikan->nama_unit ?? '-' }} YASPIA
                    </dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Tempat Lahir</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $siswa->tempat_lahir }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Tanggal Lahir</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">
                        {{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('d F Y') : '-' }}
                    </dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Jenis Kelamin</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $siswa->jenis_kelamin }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Agama</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $siswa->agama }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Nomor Kontak / WhatsApp</dt>
                    <dd class="text-sm font-bold text-emerald-700 mt-0.5">{{ $siswa->no_hp }}</dd>
                </div>

                <div class="bg-gray-50/70 p-3.5 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Username Akun</dt>
                    <dd class="text-sm font-bold text-gray-900 mt-0.5">{{ $siswa->akun->username ?? '-' }}</dd>
                </div>

                <div class="sm:col-span-2 bg-gray-50/70 p-4 rounded-xl border border-gray-100">
                    <dt class="text-gray-500 font-medium">Alamat Tempat Tinggal (Domisili)</dt>
                    <dd class="text-sm font-medium text-gray-900 mt-1 leading-relaxed">{{ $siswa->alamat }}</dd>
                </div>
            </dl>
        </div>

        <!-- Footer Action -->
        <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end">
            <a href="{{ route('siswa.data_diri.edit') }}" class="px-6 py-2.5 rounded-xl bg-yaspia-700 hover:bg-yaspia-800 text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square"></i> Perbarui Data Diri Ini
            </a>
        </div>
    </div>
</div>
@endsection
