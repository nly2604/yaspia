@extends('layouts.dashboard')

@section('title', 'Dashboard Siswa - YASPIA Grobogan')

@section('content')
<div class="space-y-6">
    <!-- Welcome Banner -->
    <div class="relative bg-gradient-to-r from-yaspia-800 to-yaspia-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg overflow-hidden">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-white/10 border-2 border-white/20 flex items-center justify-center text-white text-2xl font-extrabold uppercase overflow-hidden shadow-inner">
                    @if ($siswa->foto && Storage::disk('public')->exists($siswa->foto))
                        <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama_siswa }}" class="w-full h-full object-cover">
                    @else
                        {{ substr($siswa->nama_siswa, 0, 2) }}
                    @endif
                </div>
                <div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-400/20 text-emerald-300 border border-emerald-400/30 mb-1">
                        Siswa {{ $siswa->unitPendidikan->nama_unit ?? 'YASPIA' }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Selamat Datang, {{ $siswa->nama_siswa }}!
                    </h1>
                    <p class="text-xs sm:text-sm text-emerald-100 mt-1">
                        NIS: <span class="font-bold">{{ $siswa->NIS }}</span> &bull; NISN: <span class="font-bold">{{ $siswa->NISN }}</span>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('siswa.data_diri') }}" class="px-4 py-2.5 rounded-xl bg-white text-yaspia-900 hover:bg-emerald-50 text-xs font-bold transition shadow-xs flex items-center gap-2">
                    <i class="fa-solid fa-id-card"></i> Lihat Data Diri
                </a>
                <a href="{{ route('siswa.data_diri.edit') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600/80 hover:bg-emerald-600 text-white text-xs font-bold transition border border-emerald-500/50 flex items-center gap-2">
                    <i class="fa-solid fa-user-pen"></i> Update Data Diri
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Info Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Unit Pendidikan</span>
            <div class="text-lg font-extrabold text-yaspia-800">
                Unit {{ $siswa->unitPendidikan->nama_unit ?? '-' }}
            </div>
            <div class="text-[11px] text-gray-400 mt-1">Yayasan YASPIA Grobogan</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Nomor Induk Siswa (NIS)</span>
            <div class="text-lg font-extrabold text-gray-900">{{ $siswa->NIS }}</div>
            <div class="text-[11px] text-gray-400 mt-1">ID Siswa Terdaftar</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Nomor Induk Siswa Nasional</span>
            <div class="text-lg font-extrabold text-gray-900">{{ $siswa->NISN }}</div>
            <div class="text-[11px] text-gray-400 mt-1">Tervalidasi Kemendikbud/Kemenag</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
            <span class="text-xs text-gray-500 font-semibold block mb-1">Status Keaktifan</span>
            <div class="text-lg font-extrabold text-emerald-600 flex items-center gap-2">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Aktif
            </div>
            <div class="text-[11px] text-gray-400 mt-1">Tahun Ajaran Aktif</div>
        </div>
    </div>

    <!-- Main Profile Card Summary -->
    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-200 shadow-sm">
        <div class="flex items-center justify-between pb-4 border-b border-gray-100 mb-6">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-yaspia-100 text-yaspia-800 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-address-card"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-gray-900 text-base">Ringkasan Data Diri Siswa</h3>
                    <p class="text-xs text-gray-500">Informasi biodata pokok yang tercatat dalam modul kesiswaan</p>
                </div>
            </div>
            <a href="{{ route('siswa.data_diri') }}" class="text-xs font-bold text-yaspia-700 hover:text-yaspia-900 flex items-center gap-1.5">
                <span>Buka Detail Lengkap</span>
                <i class="fa-solid fa-chevron-right text-[10px]"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8 text-xs">
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 font-medium">Nama Lengkap Siswa</span>
                <span class="font-bold text-gray-900 text-right">{{ $siswa->nama_siswa }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 font-medium">Nomor Induk Kependudukan (NIK)</span>
                <span class="font-bold text-gray-900 text-right">{{ $siswa->NIK }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 font-medium">Tempat, Tanggal Lahir</span>
                <span class="font-bold text-gray-900 text-right">
                    {{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('d F Y') : '-' }}
                </span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 font-medium">Jenis Kelamin</span>
                <span class="font-bold text-gray-900 text-right">{{ $siswa->jenis_kelamin }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 font-medium">Agama</span>
                <span class="font-bold text-gray-900 text-right">{{ $siswa->agama }}</span>
            </div>
            <div class="flex justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 font-medium">Nomor Kontak / WhatsApp</span>
                <span class="font-bold text-gray-900 text-right">{{ $siswa->no_hp }}</span>
            </div>
            <div class="md:col-span-2 py-2">
                <span class="text-gray-500 font-medium block mb-1">Alamat Domisili</span>
                <span class="font-medium text-gray-800 leading-relaxed">{{ $siswa->alamat }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
