@extends('layouts.dashboard')

@section('title', 'Data Anggota ' . $unit->nama_unit . ' - Admin ' . $unit->nama_unit)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex text-xs text-gray-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('admin_unit.dashboard') }}" class="hover:text-yaspia-700">Dashboard {{ $unit->nama_unit }}</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-yaspia-800 font-bold">Data Anggota {{ $unit->nama_unit }}</span>
            </nav>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">
                Data Anggota Madrasah {{ $unit->nama_unit }} YASPIA
            </h1>
            <p class="text-xs text-gray-500">Kelola data siswa dan guru terdaftar di Unit {{ $unit->nama_unit }}</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin_unit.anggota.create', ['jenis' => 'siswa']) }}" class="px-4 py-2.5 rounded-xl bg-yaspia-700 hover:bg-yaspia-800 text-white text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                <i class="fa-solid fa-user-plus"></i> Tambah Siswa {{ $unit->nama_unit }}
            </a>
            <a href="{{ route('admin_unit.anggota.create', ['jenis' => 'guru']) }}" class="px-4 py-2.5 rounded-xl bg-teal-700 hover:bg-teal-800 text-white text-xs font-bold transition shadow-sm flex items-center gap-1.5">
                <i class="fa-solid fa-chalkboard-user"></i> Tambah Guru
            </a>
        </div>
    </div>

    <!-- Filter and Search -->
    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-2xs">
        <form action="{{ route('admin_unit.data_anggota') }}" method="GET" class="space-y-3">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                <div class="sm:col-span-10 relative">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    </div>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama siswa/guru, NIS, NIK, atau NIP di unit {{ $unit->nama_unit }}..." class="w-full pl-9 pr-3 py-2 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                </div>
                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit" class="w-full py-2 bg-yaspia-700 hover:bg-yaspia-800 text-white rounded-xl text-xs font-bold transition">
                        Cari
                    </button>
                    @if ($search)
                        <a href="{{ route('admin_unit.data_anggota', ['tab' => $tab]) }}" class="p-2 text-gray-500 hover:text-gray-800 bg-gray-100 rounded-xl text-xs" title="Reset">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabs Toggle -->
    <div class="flex border-b border-gray-200 gap-4">
        <a href="{{ route('admin_unit.data_anggota', ['tab' => 'siswa', 'q' => $search]) }}" 
           class="pb-3 px-2 text-sm font-bold flex items-center gap-2 border-b-2 transition {{ $tab === 'siswa' ? 'border-yaspia-700 text-yaspia-800' : 'border-transparent text-gray-500 hover:text-gray-800' }}">
            <i class="fa-solid fa-user-graduate"></i>
            <span>Data Siswa {{ $unit->nama_unit }} ({{ $daftarSiswa->total() }})</span>
        </a>
        <a href="{{ route('admin_unit.data_anggota', ['tab' => 'guru', 'q' => $search]) }}" 
           class="pb-3 px-2 text-sm font-bold flex items-center gap-2 border-b-2 transition {{ $tab === 'guru' ? 'border-teal-700 text-teal-800' : 'border-transparent text-gray-500 hover:text-gray-800' }}">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span>Data Guru {{ $unit->nama_unit }} ({{ $daftarGuru->total() }})</span>
        </a>
    </div>

    <!-- Table Siswa -->
    @if ($tab === 'siswa')
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-bold border-b border-gray-200 uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="p-4">Siswa {{ $unit->nama_unit }}</th>
                            <th class="p-4">NIS / NISN</th>
                            <th class="p-4">NIK</th>
                            <th class="p-4">TTL</th>
                            <th class="p-4">Agama & JK</th>
                            <th class="p-4">No. HP</th>
                            <th class="p-4">Status Akun</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($daftarSiswa as $siswa)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-4 flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-xs uppercase shrink-0 overflow-hidden">
                                        @if ($siswa->foto && Storage::disk('public')->exists($siswa->foto))
                                            <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama_siswa }}" class="w-full h-full object-cover">
                                        @else
                                            {{ substr($siswa->nama_siswa, 0, 2) }}
                                        @endif
                                    </div>
                                    <div>
                                        <span class="font-bold text-gray-900 block">{{ $siswa->nama_siswa }}</span>
                                        <span class="text-[10px] text-gray-400">Username: {{ $siswa->akun->username ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="p-4 font-mono text-[11px]">
                                    <div>{{ $siswa->NIS }}</div>
                                    <div class="text-gray-400 text-[10px]">{{ $siswa->NISN }}</div>
                                </td>
                                <td class="p-4 font-mono text-[11px]">{{ $siswa->NIK }}</td>
                                <td class="p-4">
                                    <div>{{ $siswa->tempat_lahir }}</div>
                                    <div class="text-gray-400 text-[10px]">{{ $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('d/m/Y') : '-' }}</div>
                                </td>
                                <td class="p-4">
                                    <div>{{ $siswa->jenis_kelamin }}</div>
                                    <div class="text-gray-400 text-[10px]">{{ $siswa->agama }}</div>
                                </td>
                                <td class="p-4 text-emerald-700 font-semibold">{{ $siswa->no_hp }}</td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ ($siswa->akun->status ?? 'aktif') === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $siswa->akun->status ?? 'aktif' }}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('admin_unit.anggota.edit', ['jenis' => 'siswa', 'id' => $siswa->id_siswa]) }}" class="p-1.5 text-yaspia-700 hover:text-yaspia-900 hover:bg-yaspia-50 rounded-lg transition" title="Edit Data Siswa">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin_unit.anggota.destroy', ['jenis' => 'siswa', 'id' => $siswa->id_siswa]) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition" title="Hapus Siswa">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-gray-400">
                                    Tidak ada data siswa ditemukan di unit {{ $unit->nama_unit }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($daftarSiswa->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $daftarSiswa->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    @else
        <!-- Table Guru -->
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-gray-600">
                    <thead class="bg-gray-50 text-gray-700 font-bold border-b border-gray-200 uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="p-4">Guru Unit {{ $unit->nama_unit }}</th>
                            <th class="p-4">NIP</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">No. HP</th>
                            <th class="p-4">Alamat</th>
                            <th class="p-4">Status Akun</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($daftarGuru as $guru)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-4 flex items-center space-x-3">
                                    <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-800 flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                        {{ substr($guru->nama_guru, 0, 2) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-gray-900 block">{{ $guru->nama_guru }}</span>
                                        <span class="text-[10px] text-gray-400">Username: {{ $guru->akun->username ?? '-' }}</span>
                                    </div>
                                </td>
                                <td class="p-4 font-mono text-[11px]">{{ $guru->NIP }}</td>
                                <td class="p-4">{{ $guru->email }}</td>
                                <td class="p-4 text-emerald-700 font-semibold">{{ $guru->no_hp }}</td>
                                <td class="p-4 truncate max-w-xs">{{ $guru->alamat }}</td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ ($guru->akun->status ?? 'aktif') === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $guru->akun->status ?? 'aktif' }}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        <a href="{{ route('admin_unit.anggota.edit', ['jenis' => 'guru', 'id' => $guru->id_guru]) }}" class="p-1.5 text-teal-700 hover:text-teal-900 hover:bg-teal-50 rounded-lg transition" title="Edit Data Guru">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin_unit.anggota.destroy', ['jenis' => 'guru', 'id' => $guru->id_guru]) }}" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data guru ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition" title="Hapus Guru">
                                                <i class="fa-solid fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-gray-400">
                                    Tidak ada data dewan guru ditemukan di unit {{ $unit->nama_unit }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($daftarGuru->hasPages())
                <div class="p-4 border-t border-gray-100">
                    {{ $daftarGuru->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
