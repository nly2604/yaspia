<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GuruController extends Controller
{
    /**
     * Helper untuk mendapatkan data Guru yang sedang login
     */
    private function getLoggedInGuru(): Guru
    {
        $akun = Auth::user();
        $guru = Guru::where('id_akun', $akun->id_akun)->with('unitPendidikan')->first();

        if (!$guru) {
            abort(404, 'Data profil guru tidak ditemukan.');
        }

        return $guru;
    }

    /**
     * Halaman Dashboard Guru
     * Use Case: 3. Guru -> Lihat Halaman Dashboard
     */
    public function dashboard(): View
    {
        $guru = $this->getLoggedInGuru();
        return view('guru.dashboard', compact('guru'));
    }

    /**
     * Halaman Lihat Data Diri Guru
     * Use Case: 3. Guru -> Lihat Data Diri
     */
    public function showDataDiri(): View
    {
        $guru = $this->getLoggedInGuru();
        return view('guru.data_diri', compact('guru'));
    }

    /**
     * Halaman Form Update Data Diri Guru
     * Use Case: 3. Guru -> Update Data Diri
     */
    public function editDataDiri(): View
    {
        $guru = $this->getLoggedInGuru();
        return view('guru.edit_data_diri', compact('guru'));
    }

    /**
     * Proses Update Data Diri Guru
     * Sequence Diagram: Menyimpan perubahan data -> Konfirmasi data berhasil -> Menampilkan data diri / pesan sukses
     */
    public function updateDataDiri(Request $request): RedirectResponse
    {
        $guru = $this->getLoggedInGuru();

        $validated = $request->validate([
            'nama_guru' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'no_hp' => 'required|string|max:15',
            'alamat' => 'required|string',
        ], [
            'nama_guru.required' => 'Nama guru wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        $guru->update($validated);

        return redirect()->route('guru.data_diri')
            ->with('success', 'Data diri Anda berhasil diperbarui!');
    }
}
