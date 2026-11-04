<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Akun;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\UnitPendidikan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminUnitController extends Controller
{
    /**
     * Helper untuk mendapatkan data Admin dan Unit Pendidikan yang dikelola
     */
    private function getLoggedInUnitAdmin(): array
    {
        $akun = Auth::user();
        $admin = Admin::where('id_akun', $akun->id_akun)->with('unitPendidikan')->first();

        if (!$admin || !$admin->unitPendidikan) {
            // Fallback berdasarkan role
            $unitName = match ($akun->role) {
                'admin_mi' => 'MI',
                'admin_mts' => 'MTs',
                'admin_ma' => 'MA',
                default => null,
            };

            $unit = UnitPendidikan::where('nama_unit', $unitName)->first();
            if (!$unit) {
                abort(404, 'Unit pendidikan tidak ditemukan.');
            }
        } else {
            $unit = $admin->unitPendidikan;
        }

        return [$admin, $unit];
    }

    /**
     * Halaman Dashboard Admin Unit (MI / MTs / MA)
     * Use Case: Lihat Halaman Dashboard (Admin MI, Admin MTS, Admin MA)
     */
    public function dashboard(): View
    {
        [$admin, $unit] = $this->getLoggedInUnitAdmin();

        $totalSiswa = Siswa::where('id_unit', $unit->id_unit)->count();
        $totalGuru = Guru::where('id_unit', $unit->id_unit)->count();
        $totalAnggota = $totalSiswa + $totalGuru;

        $recentSiswa = Siswa::where('id_unit', $unit->id_unit)->latest()->take(5)->get();
        $recentGuru = Guru::where('id_unit', $unit->id_unit)->latest()->take(5)->get();

        return view('admin_unit.dashboard', compact(
            'admin',
            'unit',
            'totalSiswa',
            'totalGuru',
            'totalAnggota',
            'recentSiswa',
            'recentGuru'
        ));
    }

    /**
     * Halaman Lihat Data Anggota Sesuai Wilayah/Unit (MI / MTs / MA)
     * Use Case: Lihat Data Anggota MI / MTs / MA
     */
    public function dataAnggota(Request $request): View
    {
        [$admin, $unit] = $this->getLoggedInUnitAdmin();

        $search = trim($request->input('q', ''));
        $tab = $request->input('tab', 'siswa'); // 'siswa' atau 'guru'

        // Query Siswa khusus unit ini
        $siswaQuery = Siswa::where('id_unit', $unit->id_unit)->with('akun');
        if (!empty($search)) {
            $siswaQuery->where(function ($q) use ($search) {
                $q->where('nama_siswa', 'like', "%{$search}%")
                  ->orWhere('NIS', 'like', "%{$search}%")
                  ->orWhere('NISN', 'like', "%{$search}%");
            });
        }

        // Query Guru khusus unit ini
        $guruQuery = Guru::where('id_unit', $unit->id_unit)->with('akun');
        if (!empty($search)) {
            $guruQuery->where(function ($q) use ($search) {
                $q->where('nama_guru', 'like', "%{$search}%")
                  ->orWhere('NIP', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $daftarSiswa = $siswaQuery->latest()->paginate(10, ['*'], 'siswa_page');
        $daftarGuru = $guruQuery->latest()->paginate(10, ['*'], 'guru_page');

        return view('admin_unit.data_anggota', compact(
            'admin',
            'unit',
            'daftarSiswa',
            'daftarGuru',
            'search',
            'tab'
        ));
    }

    /**
     * Halaman Tambah Anggota Unit (MI / MTs / MA)
     * Use Case: Update Data Anggota MI / MTs / MA (Tambah)
     */
    public function createAnggota(Request $request): View
    {
        [$admin, $unit] = $this->getLoggedInUnitAdmin();
        $jenis = $request->query('jenis', 'siswa');

        return view('admin_unit.form_anggota', [
            'mode' => 'create',
            'admin' => $admin,
            'unit' => $unit,
            'jenis' => $jenis,
            'anggota' => null,
        ]);
    }

    /**
     * Simpan Anggota Baru untuk Unit Ini
     */
    public function storeAnggota(Request $request): RedirectResponse
    {
        [$admin, $unit] = $this->getLoggedInUnitAdmin();
        $jenis = $request->input('jenis', 'siswa');

        if ($jenis === 'siswa') {
            $validated = $request->validate([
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
                'id_unit' => $unit->id_unit,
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

            return redirect()->route('admin_unit.data_anggota', ['tab' => 'siswa'])
                ->with('success', "Data siswa {$unit->nama_unit} baru berhasil ditambahkan!");
        } else {
            $validated = $request->validate([
                'NIP' => 'required|string|max:30|unique:guru,NIP',
                'nama_guru' => 'required|string|max:100',
                'email' => 'required|email|max:100',
                'no_hp' => 'required|string|max:15',
                'alamat' => 'required|string',
                'username' => 'required|string|max:50|unique:akun,username',
                'password' => 'required|string|min:6',
            ]);

            $akun = Akun::create([
                'username' => $validated['username'],
                'password_hash' => Hash::make($validated['password']),
                'role' => 'guru',
                'status' => 'aktif',
            ]);

            Guru::create([
                'id_unit' => $unit->id_unit,
                'id_akun' => $akun->id_akun,
                'NIP' => $validated['NIP'],
                'nama_guru' => $validated['nama_guru'],
                'email' => $validated['email'],
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'],
            ]);

            return redirect()->route('admin_unit.data_anggota', ['tab' => 'guru'])
                ->with('success', "Data guru {$unit->nama_unit} baru berhasil ditambahkan!");
        }
    }

    /**
     * Halaman Edit Data Anggota Unit
     * Use Case: Update Data Anggota MI / MTs / MA (Edit)
     */
    public function editAnggota(string $jenis, int $id): View
    {
        [$admin, $unit] = $this->getLoggedInUnitAdmin();

        if ($jenis === 'siswa') {
            $anggota = Siswa::where('id_unit', $unit->id_unit)->with('akun')->findOrFail($id);
        } else {
            $anggota = Guru::where('id_unit', $unit->id_unit)->with('akun')->findOrFail($id);
        }

        return view('admin_unit.form_anggota', [
            'mode' => 'edit',
            'admin' => $admin,
            'unit' => $unit,
            'jenis' => $jenis,
            'anggota' => $anggota,
        ]);
    }

    /**
     * Proses Update Anggota Unit
     */
    public function updateAnggota(Request $request, string $jenis, int $id): RedirectResponse
    {
        [$admin, $unit] = $this->getLoggedInUnitAdmin();

        if ($jenis === 'siswa') {
            $siswa = Siswa::where('id_unit', $unit->id_unit)->findOrFail($id);

            $validated = $request->validate([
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

            if ($siswa->akun) {
                $accountData = ['status' => $validated['status']];
                if (!empty($validated['password'])) {
                    $accountData['password_hash'] = Hash::make($validated['password']);
                }
                $siswa->akun->update($accountData);
            }

            return redirect()->route('admin_unit.data_anggota', ['tab' => 'siswa'])
                ->with('success', "Data siswa {$unit->nama_unit} berhasil diperbarui!");
        } else {
            $guru = Guru::where('id_unit', $unit->id_unit)->findOrFail($id);

            $validated = $request->validate([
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

            return redirect()->route('admin_unit.data_anggota', ['tab' => 'guru'])
                ->with('success', "Data guru {$unit->nama_unit} berhasil diperbarui!");
        }
    }

    /**
     * Hapus Data Anggota Unit
     */
    public function destroyAnggota(string $jenis, int $id): RedirectResponse
    {
        [$admin, $unit] = $this->getLoggedInUnitAdmin();

        if ($jenis === 'siswa') {
            $siswa = Siswa::where('id_unit', $unit->id_unit)->findOrFail($id);
            if ($siswa->foto && Storage::disk('public')->exists($siswa->foto)) {
                Storage::disk('public')->delete($siswa->foto);
            }
            if ($siswa->akun) {
                $siswa->akun->delete();
            }
            $siswa->delete();

            return redirect()->route('admin_unit.data_anggota', ['tab' => 'siswa'])
                ->with('success', "Data siswa {$unit->nama_unit} berhasil dihapus!");
        } else {
            $guru = Guru::where('id_unit', $unit->id_unit)->findOrFail($id);
            if ($guru->akun) {
                $guru->akun->delete();
            }
            $guru->delete();

            return redirect()->route('admin_unit.data_anggota', ['tab' => 'guru'])
                ->with('success', "Data guru {$unit->nama_unit} berhasil dihapus!");
        }
    }
}
