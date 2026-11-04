<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Akun;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\UnitPendidikan;
use App\Models\Yayasan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminYayasanController extends Controller
{
    /**
     * Halaman Dashboard Admin Yayasan
     * Use Case: 4. Admin Yayasan -> Lihat Halaman Dashboard
     */
    public function dashboard(): View
    {
        $yayasan = Yayasan::first();
        $admin = Admin::where('id_akun', Auth::id())->first();

        $units = UnitPendidikan::withCount(['siswa', 'guru'])->get();
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalAnggota = $totalSiswa + $totalGuru;

        // Metrik per unit
        $statsUnit = [];
        foreach ($units as $u) {
            $statsUnit[$u->nama_unit] = [
                'siswa' => $u->siswa_count,
                'guru' => $u->guru_count,
                'total' => $u->siswa_count + $u->guru_count,
            ];
        }

        $recentSiswa = Siswa::with('unitPendidikan')->latest()->take(5)->get();
        $recentGuru = Guru::with('unitPendidikan')->latest()->take(5)->get();

        return view('admin_yayasan.dashboard', compact(
            'yayasan',
            'admin',
            'units',
            'totalSiswa',
            'totalGuru',
            'totalAnggota',
            'statsUnit',
            'recentSiswa',
            'recentGuru'
        ));
    }

    /**
     * Halaman Lihat Data Anggota Yayasan
     * Use Case: 4. Admin Yayasan -> Lihat Data Anggota Yayasan
     */
    public function dataAnggota(Request $request): View
    {
        $units = UnitPendidikan::all();
        $search = trim($request->input('q', ''));
        $selectedUnit = $request->input('unit', '');
        $tab = $request->input('tab', 'siswa'); // 'siswa' atau 'guru'

        // Query Siswa
        $siswaQuery = Siswa::with(['unitPendidikan', 'akun']);
        if (!empty($search)) {
            $siswaQuery->where(function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "%{$search}%")
                  ->orWhere('NIS', 'like', "%{$search}%")
                  ->orWhere('NISN', 'like', "%{$search}%");
            });
        }
        if (!empty($selectedUnit)) {
            $siswaQuery->whereHas('unitPendidikan', function ($q) use ($selectedUnit) {
                $q->where('nama_unit', $selectedUnit);
            });
        }

        // Query Guru
        $guruQuery = Guru::with(['unitPendidikan', 'akun']);
        if (!empty($search)) {
            $guruQuery->where(function ($q) use ($search) {
                $q->where('nama_guru', 'like', "%{$search}%")
                  ->orWhere('NIP', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        if (!empty($selectedUnit)) {
            $guruQuery->whereHas('unitPendidikan', function ($q) use ($selectedUnit) {
                $q->where('nama_unit', $selectedUnit);
            });
        }

        $daftarSiswa = $siswaQuery->latest()->paginate(10, ['*'], 'siswa_page');
        $daftarGuru = $guruQuery->latest()->paginate(10, ['*'], 'guru_page');

        return view('admin_yayasan.data_anggota', compact(
            'units',
            'daftarSiswa',
            'daftarGuru',
            'search',
            'selectedUnit',
            'tab'
        ));
    }

    /**
     * Halaman Form Tambah Anggota Yayasan
     * Use Case: 4. Admin Yayasan -> Update Data Anggota Yayasan (Tambah)
     */
    public function createAnggota(Request $request): View
    {
        $jenis = $request->query('jenis', 'siswa'); // 'siswa' atau 'guru'
        $units = UnitPendidikan::all();

        return view('admin_yayasan.form_anggota', [
            'mode' => 'create',
            'jenis' => $jenis,
            'units' => $units,
            'anggota' => null,
        ]);
    }

    /**
     * Simpan Anggota Baru (Siswa atau Guru)
     */
    public function storeAnggota(Request $request): RedirectResponse
    {
        $jenis = $request->input('jenis', 'siswa');

        if ($jenis === 'siswa') {
            $validated = $request->validate([
                'id_unit' => 'required|exists:unit_pendidikan,id_unit',
                'NIS' => 'required|string|max:20|unique:siswa,NIS',
                'NISN' => 'required|string|max:20|unique:siswa,NISN',
                'NIK' => 'required|string|max:20',
                'nama_siswa' => 'required|string|max:100',
                'tempat_lahir' => 'required|string|max:50',
                'tanggal_lahir' => 'required|date',
                'jenis_kelamin' => 'required|string|in:Laki-laki,Perempuan',
                'agama' => 'required|string|max:20',
                'no_hp' => 'required|string|max:15',
                'alamat' => 'required|string',
                'username' => 'required|string|max:50|unique:akun,username',
                'password' => 'required|string|min:6',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            // Buat Akun Siswa
            $akun = Akun::create([
                'username' => $validated['username'],
                'password_hash' => Hash::make($validated['password']),
                'role' => 'siswa',
                'status' => 'aktif',
            ]);

            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('foto_siswa', 'public');
            }

            Siswa::create([
                'id_unit' => $validated['id_unit'],
                'id_akun' => $akun->id_akun,
                'NIS' => $validated['NIS'],
                'NISN' => $validated['NISN'],
                'NIK' => $validated['NIK'],
                'nama_siswa' => $validated['nama_siswa'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'agama' => $validated['agama'],
                'alamat' => $validated['alamat'],
                'no_hp' => $validated['no_hp'],
                'foto' => $fotoPath,
            ]);

            return redirect()->route('admin_yayasan.data_anggota', ['tab' => 'siswa'])
                ->with('success', 'Data siswa baru berhasil ditambahkan ke Yayasan!');
        } else {
            // Guru
            $validated = $request->validate([
                'id_unit' => 'required|exists:unit_pendidikan,id_unit',
                'NIP' => 'required|string|max:30|unique:guru,NIP',
                'nama_guru' => 'required|string|max:100',
                'email' => 'required|email|max:100',
                'no_hp' => 'required|string|max:15',
                'alamat' => 'required|string',
                'username' => 'required|string|max:50|unique:akun,username',
                'password' => 'required|string|min:6',
            ]);

            // Buat Akun Guru
            $akun = Akun::create([
                'username' => $validated['username'],
                'password_hash' => Hash::make($validated['password']),
                'role' => 'guru',
                'status' => 'aktif',
            ]);

            Guru::create([
                'id_unit' => $validated['id_unit'],
                'id_akun' => $akun->id_akun,
                'NIP' => $validated['NIP'],
                'nama_guru' => $validated['nama_guru'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'],
            ]);

            return redirect()->route('admin_yayasan.data_anggota', ['tab' => 'guru'])
                ->with('success', 'Data guru baru berhasil ditambahkan ke Yayasan!');
        }
    }

    /**
     * Halaman Edit Data Anggota Yayasan
     * Use Case: 4. Admin Yayasan -> Update Data Anggota Yayasan (Edit)
     */
    public function editAnggota(string $jenis, int $id): View
    {
        $units = UnitPendidikan::all();

        if ($jenis === 'siswa') {
            $anggota = Siswa::with('akun')->findOrFail($id);
        } else {
            $anggota = Guru::with('akun')->findOrFail($id);
        }

        return view('admin_yayasan.form_anggota', [
            'mode' => 'edit',
            'jenis' => $jenis,
            'units' => $units,
            'anggota' => $anggota,
        ]);
    }

    /**
     * Proses Update Anggota Yayasan
     */
    public function updateAnggota(Request $request, string $jenis, int $id): RedirectResponse
    {
        $units = UnitPendidikan::all();

        if ($jenis === 'siswa') {
            $siswa = Siswa::findOrFail($id);

            $validated = $request->validate([
                'id_unit' => 'required|exists:unit_pendidikan,id_unit',
                'NIS' => 'required|string|max:20|unique:siswa,NIS,' . $siswa->id_siswa . ',id_siswa',
                'NISN' => 'required|string|max:20|unique:siswa,NISN,' . $siswa->id_siswa . ',id_siswa',
                'NIK' => 'required|string|max:20',
                'nama_siswa' => 'required|string|max:100',
                'tempat_lahir' => 'required|string|max:50',
                'tanggal_lahir' => 'required|date',
                'jenis_kelamin' => 'required|string|in:Laki-laki,Perempuan',
                'agama' => 'required|string|max:20',
                'no_hp' => 'required|string|max:15',
                'alamat' => 'required|string',
                'password' => 'nullable|string|min:6',
                'status' => 'required|in:aktif,nonaktif',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            ]);

            if ($request->hasFile('foto')) {
                if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                    Storage::disk('public')->delete($siswa->foto);
                }
                $validated['foto'] = $request->file('foto')->store('foto_siswa', 'public');
            }

            $siswa->update($validated);

            // Update status akun & password jika diisi
            if ($siswa->akun) {
                $accountData = ['status' => $validated['status']];
                if (!empty($validated['password'])) {
                    $accountData['password_hash'] = Hash::make($validated['password']);
                }
                $siswa->akun->update($accountData);
            }

            return redirect()->route('admin_yayasan.data_anggota', ['tab' => 'siswa'])
                ->with('success', 'Data siswa berhasil diperbarui!');
        } else {
            $guru = Guru::findOrFail($id);

            $validated = $request->validate([
                'id_unit' => 'required|exists:unit_pendidikan,id_unit',
                'NIP' => 'required|string|max:30|unique:guru,NIP,' . $guru->id_guru . ',id_guru',
                'nama_guru' => 'required|string|max:100',
                'email' => 'required|email|max:100',
                'no_hp' => 'required|string|max:15',
                'alamat' => 'required|string',
                'password' => 'nullable|string|min:6',
                'status' => 'required|in:aktif,nonaktif',
            ]);

            $guru->update($validated);

            if ($guru->akun) {
                $accountData = ['status' => $validated['status']];
                if (!empty($validated['password'])) {
                    $accountData['password_hash'] = Hash::make($validated['password']);
                }
                $guru->akun->update($accountData);
            }

            return redirect()->route('admin_yayasan.data_anggota', ['tab' => 'guru'])
                ->with('success', 'Data guru berhasil diperbarui!');
        }
    }

    /**
     * Hapus Data Anggota Yayasan
     */
    public function destroyAnggota(string $jenis, int $id): RedirectResponse
    {
        if ($jenis === 'siswa') {
            $siswa = Siswa::findOrFail($id);
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            if ($siswa->akun) {
                $siswa->akun->delete();
            }
            $siswa->delete();

            return redirect()->route('admin_yayasan.data_anggota', ['tab' => 'siswa'])
                ->with('success', 'Data siswa dan akun terkait berhasil dihapus!');
        } else {
            $guru = Guru::findOrFail($id);
            if ($guru->akun) {
                $guru->akun->delete();
            }
            $guru->delete();

            return redirect()->route('admin_yayasan.data_anggota', ['tab' => 'guru'])
                ->with('success', 'Data guru dan akun terkait berhasil dihapus!');
        }
    }
}
