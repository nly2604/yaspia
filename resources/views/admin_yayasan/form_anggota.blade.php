@extends('layouts.dashboard')

@section('title', ($mode === 'create' ? 'Tambah' : 'Edit') . ' ' . ucfirst($jenis) . ' - Admin Yayasan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex text-xs text-gray-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('admin_yayasan.dashboard') }}" class="hover:text-yaspia-700">Dashboard Yayasan</a>
                <span class="mx-2 text-gray-400">/</span>
                <a href="{{ route('admin_yayasan.data_anggota', ['tab' => $jenis]) }}" class="hover:text-yaspia-700">Data Anggota</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-yaspia-800 font-bold">{{ $mode === 'create' ? 'Tambah' : 'Edit' }} {{ ucfirst($jenis) }}</span>
            </nav>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">
                {{ $mode === 'create' ? 'Tambah Data ' . ucfirst($jenis) . ' Baru' : 'Perbarui Data ' . ucfirst($jenis) }}
            </h1>
            <p class="text-xs text-gray-500">Kelola informasi anggota di tingkat seluruh Yayasan YASPIA</p>
        </div>

        <a href="{{ route('admin_yayasan.data_anggota', ['tab' => $jenis]) }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Toggle Jenis Anggota jika create -->
    @if ($mode === 'create')
        <div class="bg-gray-100 p-1.5 rounded-2xl flex max-w-xs text-xs font-bold">
            <a href="{{ route('admin_yayasan.anggota.create', ['jenis' => 'siswa']) }}" class="flex-1 py-2 text-center rounded-xl transition {{ $jenis === 'siswa' ? 'bg-white text-yaspia-800 shadow-xs' : 'text-gray-500 hover:text-gray-900' }}">
                <i class="fa-solid fa-user-graduate mr-1"></i> Data Siswa
            </a>
            <a href="{{ route('admin_yayasan.anggota.create', ['jenis' => 'guru']) }}" class="flex-1 py-2 text-center rounded-xl transition {{ $jenis === 'guru' ? 'bg-white text-teal-800 shadow-xs' : 'text-gray-500 hover:text-gray-900' }}">
                <i class="fa-solid fa-chalkboard-user mr-1"></i> Data Guru
            </a>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-200 shadow-sm">
        <form action="{{ $mode === 'create' ? route('admin_yayasan.anggota.store') : route('admin_yayasan.anggota.update', ['jenis' => $jenis, 'id' => $jenis === 'siswa' ? $anggota->id_siswa : $anggota->id_guru]) }}" 
              method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @if ($mode === 'edit')
                @method('PUT')
            @endif
            <input type="hidden" name="jenis" value="{{ $jenis }}">

            <!-- Unit Selection -->
            <div>
                <label class="block text-xs font-bold text-gray-700 mb-1">Unit Pendidikan *</label>
                <select name="id_unit" required class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                    <option value="">-- Pilih Unit Pendidikan --</option>
                    @foreach ($units as $u)
                        <option value="{{ $u->id_unit }}" {{ old('id_unit', $anggota->id_unit ?? '') == $u->id_unit ? 'selected' : '' }}>
                            Unit {{ $u->nama_unit }} ({{ $u->alamat_unit }})
                        </option>
                    @endforeach
                </select>
            </div>

            @if ($jenis === 'siswa')
                <!-- Form Siswa -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">NIS (Nomor Induk Siswa) *</label>
                        <input type="text" name="NIS" required value="{{ old('NIS', $anggota->NIS ?? '') }}" placeholder="Contoh: 202401001" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">NISN *</label>
                        <input type="text" name="NISN" required value="{{ old('NISN', $anggota->NISN ?? '') }}" placeholder="Contoh: 0123456789" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">NIK (Nomor Identitas) *</label>
                        <input type="text" name="NIK" required value="{{ old('NIK', $anggota->NIK ?? '') }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Siswa *</label>
                        <input type="text" name="nama_siswa" required value="{{ old('nama_siswa', $anggota->nama_siswa ?? '') }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tempat Lahir *</label>
                        <input type="text" name="tempat_lahir" required value="{{ old('tempat_lahir', $anggota->tempat_lahir ?? '') }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Lahir *</label>
                        <input type="date" name="tanggal_lahir" required value="{{ old('tanggal_lahir', isset($anggota->tanggal_lahir) ? $anggota->tanggal_lahir->format('Y-m-d') : '') }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Kelamin *</label>
                        <select name="jenis_kelamin" required class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                            <option value="Laki-laki" {{ old('jenis_kelamin', $anggota->jenis_kelamin ?? '') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $anggota->jenis_kelamin ?? '') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Agama *</label>
                        <input type="text" name="agama" required value="{{ old('agama', $anggota->agama ?? 'Islam') }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nomor HP / WhatsApp *</label>
                        <input type="text" name="no_hp" required value="{{ old('no_hp', $anggota->no_hp ?? '') }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Foto Siswa (Opsional)</label>
                        <input type="file" name="foto" accept="image/*" class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-yaspia-100 file:text-yaspia-800 hover:file:bg-yaspia-200 cursor-pointer">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Domisili *</label>
                        <textarea name="alamat" rows="2" required class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">{{ old('alamat', $anggota->alamat ?? '') }}</textarea>
                    </div>
                </div>
            @else
                <!-- Form Guru -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">NIP (Nomor Induk Pegawai) *</label>
                        <input type="text" name="NIP" required value="{{ old('NIP', $anggota->NIP ?? '') }}" placeholder="Contoh: 198507152010011001" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nama Guru & Gelar *</label>
                        <input type="text" name="nama_guru" required value="{{ old('nama_guru', $anggota->nama_guru ?? '') }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Email *</label>
                        <input type="email" name="email" required value="{{ old('email', $anggota->email ?? '') }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nomor HP / WhatsApp *</label>
                        <input type="text" name="no_hp" required value="{{ old('no_hp', $anggota->no_hp ?? '') }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-600 focus:bg-white focus:outline-hidden transition">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Lengkap *</label>
                        <textarea name="alamat" rows="2" required class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-teal-600 focus:bg-white focus:outline-hidden transition">{{ old('alamat', $anggota->alamat ?? '') }}</textarea>
                    </div>
                </div>
            @endif

            <!-- Section Akun Login -->
            <div class="pt-6 border-t border-gray-200">
                <h4 class="text-xs font-bold uppercase tracking-wider text-yaspia-800 mb-3 flex items-center gap-1.5">
                    <i class="fa-solid fa-key text-yaspia-600"></i>
                    <span>Informasi Akun Login</span>
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Username Akun *</label>
                        <input type="text" name="username" {{ $mode === 'edit' ? 'disabled' : 'required' }} 
                               value="{{ old('username', $anggota->akun->username ?? '') }}" 
                               class="w-full py-2.5 px-3.5 {{ $mode === 'edit' ? 'bg-gray-100 text-gray-500 cursor-not-allowed' : 'bg-gray-50' }} border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:outline-hidden transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">
                            Password {{ $mode === 'edit' ? '(Kosongkan jika tidak diganti)' : '*' }}
                        </label>
                        <input type="password" name="password" {{ $mode === 'create' ? 'required' : '' }} placeholder="Min. 6 karakter"
                               class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:outline-hidden transition">
                    </div>

                    @if ($mode === 'edit')
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Status Akun *</label>
                            <select name="status" required class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:outline-hidden transition">
                                <option value="aktif" {{ old('status', $anggota->akun->status ?? '') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $anggota->akun->status ?? '') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-6 border-t border-gray-100 flex items-center justify-end space-x-3">
                <a href="{{ route('admin_yayasan.data_anggota', ['tab' => $jenis]) }}" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-yaspia-700 to-yaspia-900 hover:from-yaspia-800 hover:to-yaspia-950 text-white text-xs font-bold transition shadow-md flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>{{ $mode === 'create' ? 'Simpan Anggota Baru' : 'Simpan Perubahan' }}</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
