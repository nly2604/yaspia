@extends('layouts.dashboard')

@section('title', 'Update Data Diri Siswa - YASPIA Grobogan')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex text-xs text-gray-500 mb-1" aria-label="Breadcrumb">
                <a href="{{ route('siswa.dashboard') }}" class="hover:text-yaspia-700">Dashboard Siswa</a>
                <span class="mx-2 text-gray-400">/</span>
                <a href="{{ route('siswa.data_diri') }}" class="hover:text-yaspia-700">Lihat Data Diri</a>
                <span class="mx-2 text-gray-400">/</span>
                <span class="text-yaspia-800 font-bold">Update Data Diri</span>
            </nav>
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Perbarui Data Diri Siswa</h1>
            <p class="text-xs text-gray-500">Perbarui biodata profil dan kontak Anda dengan informasi yang valid</p>
        </div>

        <a href="{{ route('siswa.data_diri') }}" class="inline-flex items-center px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Batal / Kembali
        </a>
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-gray-200 shadow-sm">
        <form action="{{ route('siswa.data_diri.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Foto Profil Upload -->
            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-200 flex flex-col sm:flex-row items-center gap-6">
                <div class="w-20 h-20 rounded-2xl bg-yaspia-700 text-white flex items-center justify-center text-2xl font-extrabold shadow-sm overflow-hidden shrink-0">
                    @if ($siswa->foto && Storage::disk('public')->exists($siswa->foto))
                        <img src="{{ asset('storage/' . $siswa->foto) }}" alt="{{ $siswa->nama_siswa }}" class="w-full h-full object-cover" id="avatarPreview">
                    @else
                        <span id="avatarPlaceholder">{{ substr($siswa->nama_siswa, 0, 2) }}</span>
                        <img src="" alt="Preview" class="w-full h-full object-cover hidden" id="avatarPreview">
                    @endif
                </div>

                <div class="space-y-1 text-center sm:text-left flex-grow">
                    <label class="block text-xs font-bold text-gray-800">Unggah Foto Profil Baru</label>
                    <p class="text-[11px] text-gray-500">Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.</p>
                    <input type="file" name="foto" id="fotoInput" accept="image/*" class="text-xs text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-yaspia-100 file:text-yaspia-800 hover:file:bg-yaspia-200 cursor-pointer pt-1">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Unit (Read-only) -->
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Unit Pendidikan (Tetap)</label>
                    <input type="text" value="Madrasah {{ $siswa->unitPendidikan->nama_unit ?? '-' }} YASPIA" disabled class="w-full py-2.5 px-3.5 bg-gray-100 border border-gray-200 rounded-xl text-xs font-bold text-gray-600 cursor-not-allowed">
                </div>

                <!-- NIS (Read-only) -->
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Nomor Induk Siswa (NIS)</label>
                    <input type="text" value="{{ $siswa->NIS }}" disabled class="w-full py-2.5 px-3.5 bg-gray-100 border border-gray-200 rounded-xl text-xs font-bold text-gray-600 cursor-not-allowed">
                </div>

                <!-- NISN (Read-only) -->
                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">NISN (Tetap)</label>
                    <input type="text" value="{{ $siswa->NISN }}" disabled class="w-full py-2.5 px-3.5 bg-gray-100 border border-gray-200 rounded-xl text-xs font-bold text-gray-600 cursor-not-allowed">
                </div>

                <!-- NIK -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">NIK (Nomor Induk Kependudukan) *</label>
                    <input type="text" name="NIK" required value="{{ old('NIK', $siswa->NIK) }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                </div>

                <!-- Nama Siswa -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap Siswa *</label>
                    <input type="text" name="nama_siswa" required value="{{ old('nama_siswa', $siswa->nama_siswa) }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                </div>

                <!-- Tempat Lahir -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tempat Lahir *</label>
                    <input type="text" name="tempat_lahir" required value="{{ old('tempat_lahir', $siswa->tempat_lahir) }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                </div>

                <!-- Tanggal Lahir -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Lahir *</label>
                    <input type="date" name="tanggal_lahir" required value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ? $siswa->tanggal_lahir->format('Y-m-d') : '') }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                </div>

                <!-- Jenis Kelamin -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" required class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                        <option value="Laki-laki" {{ old('jenis_kelamin', $siswa->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $siswa->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <!-- Agama -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 mb-1">Agama *</label>
                    <input type="text" name="agama" required value="{{ old('agama', $siswa->agama) }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                </div>

                <!-- Nomor HP -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Nomor HP / WhatsApp *</label>
                    <input type="text" name="no_hp" required value="{{ old('no_hp', $siswa->no_hp) }}" class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">
                </div>

                <!-- Alamat -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Domisili Lengkap *</label>
                    <textarea name="alamat" rows="3" required class="w-full py-2.5 px-3.5 bg-gray-50 border border-gray-300 rounded-xl text-xs focus:ring-2 focus:ring-yaspia-600 focus:bg-white focus:outline-hidden transition">{{ old('alamat', $siswa->alamat) }}</textarea>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="pt-6 border-t border-gray-100 flex items-center justify-end space-x-3">
                <a href="{{ route('siswa.data_diri') }}" class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-yaspia-700 to-yaspia-900 hover:from-yaspia-800 hover:to-yaspia-950 text-white text-xs font-bold transition shadow-md flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan Data Diri
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('fotoInput')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.getElementById('avatarPreview');
                const placeholder = document.getElementById('avatarPlaceholder');
                preview.src = event.target.result;
                preview.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
