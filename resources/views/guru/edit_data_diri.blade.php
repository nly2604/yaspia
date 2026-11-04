@extends('layouts.dashboard')

@section('title', 'Update Data Diri Guru - YASPIA Grobogan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex text-xs text-gray-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('guru.dashboard') }}" class="hover:text-yaspia-700">Dashboard Guru</a>
                <span class="mx-2 text-gray-400">/</span>
                <a href="{{ route('guru.data_diri') }}" class="hover:text-teal-700">Lihat Data Diri</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-teal-800 font-bold">Update Data Diri</span>
            </nav>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Perbarui Data Diri Guru</h1>
            <p class="text-xs text-gray-500">Perbarui informasi kontak dan domisili tenaga pendidik</p>
        </div>

        <a href="{{ route('guru.data_diri') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Batal / Kembali
        </a>
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-200 shadow-sm">
        <form action="{{ route('guru.data_diri.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- NIP (Read-only) -->
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Nomor Induk Pegawai (NIP)</label>
                    <input type="text" value="{{ $guru->NIP }}" disabled class="w-full py-2.5 px-3.5 bg-gray-100 border border-gray-200 rounded-xl text-xs font-bold text-gray-600 cursor-not-allowed">
                </div>

                <!-- Unit (Read-only) -->
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Unit Pendidikan Tugas</label>
                    <input type="text" value="Madrasah {{ $guru->unitPendidikan->nama_unit ?? 'Yayasan' }} YASPIA" disabled class="w-full py-2.5 px-3.5 bg-gray-100 border border-gray-200 rounded-xl text-xs font-bold text-gray-600 cursor-not-allowed">
                </div>

                <!-- Nama Guru -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap & Gelar *</label>
                    <input type="text" name="nama_guru" required value="{{ old('nama_guru', $guru->nama_guru) }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-600 focus:bg-white focus:outline-hidden transition">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Email Resmi *</label>
                    <input type="email" name="email" required value="{{ old('email', $guru->email) }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-600 focus:bg-white focus:outline-hidden transition">
                </div>

                <!-- Nomor HP -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor HP / WhatsApp *</label>
                    <input type="text" name="no_hp" required value="{{ old('no_hp', $guru->no_hp) }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-600 focus:bg-white focus:outline-hidden transition">
                </div>

                <!-- Alamat -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Domisili Lengkap *</label>
                    <textarea name="alamat" rows="3" required class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-600 focus:bg-white focus:outline-hidden transition">{{ old('alamat', $guru->alamat) }}</textarea>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="pt-6 border-t border-gray-100 flex items-center justify-end space-x-3">
                <a href="{{ route('guru.data_diri') }}" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-teal-700 to-yaspia-900 hover:from-teal-800 hover:to-yaspia-950 text-white text-xs font-bold transition shadow-md flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Data Diri
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
