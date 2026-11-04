<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SiswaController extends Controller
{
    /**
     * Helper untuk mendapatkan data Siswa yang sedang login
     */
    private function getLoggedInSiswa(): Siswa
    {
        $akun = Auth::user();
        $siswa = Siswa::where('id_akun', $akun->id_akun)->with('unitPendidikan')->first();

        if (!$siswa) {
            abort(404, 'Data profil siswa tidak ditemukan.');
        }

        return $siswa;
    }

    /**
     * Halaman Dashboard Siswa
     * Use Case: 2. Siswa -> Lihat Halaman Dashboard
     */
    public function dashboard(): View
    {
        $siswa = $this->getLoggedInSiswa();
        return view('siswa.dashboard', compact('siswa'));
    }

    /**
     * Halaman Lihat Data Diri Siswa
     * Use Case: 2. Siswa -> Lihat Data Diri
     */
    public function showDataDiri(): View
    {
        $siswa = $this->getLoggedInSiswa();
        return view('siswa.data_diri', compact('siswa'));
    }

    /**
     * Halaman Form Update Data Diri Siswa
     * Use Case: 2. Siswa -> Update Data Diri
     */
    public function editDataDiri(): View
    {
        $siswa = $this->getLoggedInSiswa();
        return view('siswa.edit_data_diri', compact('siswa'));
    }

    /**
     * Proses Update Data Diri Siswa
     * Sequence Diagram: Menyimpan perubahan data -> Konfirmasi data berhasil -> Menampilkan data diri / pesan sukses
     */
    public function updateDataDiri(Request $request): RedirectResponse
    {
        $siswa = $this->getLoggedInSiswa();

        $validated = $request->validate([
            'nama_siswa' => 'required|string|max:100',
            'NIK' => 'required|string|max:20',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|string|in:Laki-laki,Perempuan',
            'agama' => 'required|string|max:20',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nama_siswa.required' => 'Nama siswa wajib diisi.',
            'NIK.required' => 'NIK wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'agama.required' => 'Agama wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            $validated['foto'] = $request->file('foto')->store('foto_siswa', 'public');
        }

        $siswa->update($validated);

        return redirect()->route('siswa.data_diri')
            ->with('success', 'Data diri Anda berhasil diperbarui!');
    }
}
