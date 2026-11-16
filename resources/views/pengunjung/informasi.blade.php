@extends('layouts.app')

@section('title', 'Informasi Detail Yayasan YASPIA Grobogan')

@section('content')
<div class="bg-gradient-to-b from-yaspia-900 to-yaspia-800 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-emerald-300 border border-white/20 mb-3">
                <i class="fa-solid fa-circle-info mr-1.5"></i> Profil & Informasi Lembaga
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Informasi Yayasan YASPIA Grobogan</h1>
            <p class="text-gray-200 text-sm mt-3 leading-relaxed">
                Mengenal lebih dekat Yayasan Pejuang Islam Abdurrohman Ganjur (YASPIA) Grobogan, struktur unit pendidikan formal (MI, MTs, MA), serta komitmen pendidikan Islam terpadu.
            </p>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Foundation Profile -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="w-12 h-12 rounded-xl bg-yaspia-100 text-yaspia-800 flex items-center justify-center text-xl font-bold">
                        <i class="fa-solid fa-landmark"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-extrabold text-gray-900">{{ $yayasan->nama_yayasan }}</h2>
                        <p class="text-xs text-gray-500 font-medium">Kabupaten Grobogan, Provinsi Jawa Tengah</p>
                    </div>
                </div>

                <div class="prose text-sm text-gray-600 leading-relaxed space-y-4">
                    <p class="text-base text-gray-700 font-medium bg-yaspia-50/60 p-4 rounded-xl border border-yaspia-100">
                        {{ $yayasan->deskripsi }}
                    </p>
                    <p>
                        Yayasan YASPIA Grobogan didirikan dengan tekad melahirkan generasi muslim yang kokoh dalam akidah, mulia dalam akhlak, serta unggul dalam ilmu pengetahuan dan teknologi. Melalui kurikulum terpadu antara Kementerian Agama, Kementerian Pendidikan Nasional, dan muatan kepesantrenan lokal, santri dibimbing secara holistik lahir dan batin.
                    </p>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-200 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="text-xs font-bold text-yaspia-800 block mb-1"><i class="fa-solid fa-bullseye mr-1.5 text-yaspia-600"></i> Visi Utama</span>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Menjadi pusat keunggulan pendidikan Islam yang menghasilkan insan beriman, berilmu, bertakwa, serta berwawasan global.
                        </p>
                    </div>
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-100">
                        <span class="text-xs font-bold text-yaspia-800 block mb-1"><i class="fa-solid fa-compass mr-1.5 text-yaspia-600"></i> Misi Lembaga</span>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Menyelenggarakan pembelajaran berkualitas, menanamkan nilai-nilai Qurani, serta membina bakat dan kepemimpinan santri.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Detail Unit Pendidikan -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sm:p-8">
                <h3 class="text-lg font-extrabold text-gray-900 mb-6 flex items-center gap-2">
                    <i class="fa-solid fa-graduation-cap text-yaspia-700"></i>
                    <span>Tiga Unit Pendidikan Formal Terdaftar</span>
                </h3>

                <div class="space-y-6">
                    @foreach ($units as $u)
                        <div class="p-5 rounded-2xl border border-gray-200 hover:border-yaspia-400 transition bg-slate-50/50">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                                <div class="flex items-center space-x-3">
                                    <span class="w-10 h-10 rounded-xl bg-yaspia-700 text-white font-extrabold text-sm flex items-center justify-center">
                                        {{ $u->nama_unit }}
                                    </span>
                                    <div>
                                        <h4 class="font-extrabold text-gray-900 text-base">
                                            @if ($u->nama_unit === 'MI') Madrasah Ibtidaiyah (MI) YASPIA
                                            @elseif ($u->nama_unit === 'MTs') Madrasah Tsanawiyah (MTs) YASPIA
                                            @elseif ($u->nama_unit === 'MA') Madrasah Aliyah (MA) YASPIA
                                            @else Unit {{ $u->nama_unit }}
                                            @endif
                                        </h4>
                                        <p class="text-xs text-gray-500 font-medium">Jenjang Formal Tingkat {{ $u->nama_unit }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800">
                                        {{ $u->siswa->count() }} Siswa
                                    </span>
                                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-teal-100 text-teal-800">
                                        {{ $u->guru->count() }} Guru
                                    </span>
                                </div>
                            </div>

                            <p class="text-xs text-gray-600 mb-3 flex items-start gap-2">
                                <i class="fa-solid fa-location-dot text-yaspia-600 mt-0.5"></i>
                                <span>{{ $u->alamat_unit }}</span>
                            </p>

                            @if ($u->admin)
                                <div class="text-[11px] text-gray-500 bg-white p-2.5 rounded-lg border border-gray-200 flex items-center justify-between">
                                    <span><span class="font-semibold text-gray-700">Administrator Unit:</span> {{ $u->admin->nama_admin }}</span>
                                    <span><i class="fa-solid fa-envelope mr-1 text-gray-400"></i> {{ $u->admin->email }}</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar Information -->
        <div class="space-y-6">
            <!-- Kontak & Alamat -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <h4 class="font-extrabold text-gray-900 text-sm mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <i class="fa-solid fa-address-book text-yaspia-700"></i>
                    <span>Informasi Kontak Resmi</span>
                </h4>

                <div class="space-y-4 text-xs">
                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold tracking-wider">Alamat Sekretariat</span>
                        <p class="text-gray-700 font-medium mt-1 leading-relaxed">{{ $yayasan->alamat }}</p>
                    </div>

                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold tracking-wider">Telepon & WhatsApp</span>
                        <p class="text-gray-700 font-bold mt-1 text-sm text-yaspia-700">{{ $yayasan->no_telepon }}</p>
                    </div>

                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold tracking-wider">Email Resmi</span>
                        <p class="text-gray-700 font-medium mt-1">{{ $yayasan->email }}</p>
                    </div>

                    <div>
                        <span class="text-gray-400 block text-[10px] uppercase font-bold tracking-wider">Jam Operasional Layanan</span>
                        <p class="text-gray-700 font-medium mt-1">Senin - Sabtu: 07.30 - 15.00 WIB</p>
                    </div>
                </div>
            </div>

            <!-- Portal Cepat -->
            <div class="bg-gradient-to-br from-yaspia-800 to-yaspia-950 rounded-2xl text-white p-6 shadow-md">
                <h4 class="font-extrabold text-sm text-emerald-300 mb-2">Akses Cepat Pengguna</h4>
                <p class="text-xs text-gray-200 mb-4 leading-relaxed">
                    Anggota Yayasan (Siswa, Guru, Admin) dapat mengakses sistem untuk memperbarui data diri.
                </p>
                <a href="{{ route('login') }}" class="w-full py-2.5 bg-white text-yaspia-900 hover:bg-emerald-50 rounded-xl font-bold text-xs flex items-center justify-center gap-2 transition shadow-xs">
                    <i class="fa-solid fa-right-to-bracket"></i> Halaman Login
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
