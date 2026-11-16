<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Siswa;
use App\Models\UnitPendidikan;
use App\Models\Yayasan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Halaman Dashboard Pengunjung / Landing Page
     * Use Case: 1. Pengunjung -> Lihat Halaman Dashboard
     */
    public function dashboard(): View
    {
        $yayasan = Yayasan::first() ?? new Yayasan([
            'nama_yayasan' => 'Yayasan Pendidikan Islam Al-Hikmah (YASPIA) Grobogan',
            'alamat' => 'Jl. Raya Grobogan - Purwodadi No. 45, Kab. Grobogan, Jawa Tengah',
            'email' => 'sekretariat@yaspia-grobogan.sch.id',
            'no_telepon' => '(0292) 421589',
            'deskripsi' => 'Mencetak generasi qurani berakhlak mulia dan berdaya saing global.',
        ]);

        $units = UnitPendidikan::withCount(['siswa', 'guru'])->get();
        $totalSiswa = Siswa::count();
        $totalGuru = Guru::count();
        $totalUnit = $units->count();

        // Ambil beberapa anggota terbaru untuk preview di dashboard pengunjung
        $recentSiswa = Siswa::with('unitPendidikan')->latest()->take(3)->get();
        $recentGuru = Guru::with('unitPendidikan')->latest()->take(3)->get();

        return view('pengunjung.dashboard', compact(
            'yayasan',
            'units',
            'totalSiswa',
            'totalGuru',
            'totalUnit',
            'recentSiswa',
            'recentGuru'
        ));
    }

    /**
     * Halaman Daftar Anggota Yayasan & Pencarian Anggota
     * Use Case: 1. Pengunjung -> Lihat Daftar Anggota Yayasan & Cari Anggota Yayasan
     */
    public function daftarAnggota(Request $request): View
    {
        $yayasan = Yayasan::first();
        $units = UnitPendidikan::all();

        $search = trim($request->input('q', ''));
        $selectedUnit = $request->input('unit', '');
        $selectedTipe = $request->input('tipe', 'all'); // 'all', 'siswa', 'guru'

        // Query Siswa
        $siswaQuery = Siswa::with('unitPendidikan');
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
        $guruQuery = Guru::with('unitPendidikan');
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

        $daftarSiswa = ($selectedTipe === 'all' || $selectedTipe === 'siswa') ? $siswaQuery->paginate(8, ['*'], 'siswa_page') : collect();
        $daftarGuru = ($selectedTipe === 'all' || $selectedTipe === 'guru') ? $guruQuery->paginate(8, ['*'], 'guru_page') : collect();

        $totalHasil = ($daftarSiswa instanceof \Illuminate\Pagination\LengthAwarePaginator ? $daftarSiswa->total() : 0) +
                      ($daftarGuru instanceof \Illuminate\Pagination\LengthAwarePaginator ? $daftarGuru->total() : 0);

        return view('pengunjung.daftar_anggota', compact(
            'yayasan',
            'units',
            'daftarSiswa',
            'daftarGuru',
            'search',
            'selectedUnit',
            'selectedTipe',
            'totalHasil'
        ));
    }

    /**
     * Halaman Detail Informasi Yayasan
     * Sequence Diagram: "Memilih menu informasi" -> "Menampilkan detail informasi"
     */
   public function informasi(): View
{
    $yayasan = Yayasan::first() ?? new Yayasan([
        'nama_yayasan' => 'Yayasan Pendidikan Islam Al-Hikmah (YASPIA) Grobogan',
        'alamat' => 'Jl. Raya Grobogan - Purwodadi No. 45, Kab. Grobogan, Jawa Tengah',
        'email' => 'sekretariat@yaspia-grobogan.sch.id',
        'no_telepon' => '(0292) 421589',
        'deskripsi' => 'Mencetak generasi qurani berakhlak mulia dan berdaya saing global.',
    ]);

    $units = UnitPendidikan::with(['siswa', 'guru', 'admin'])->get();

    return view('pengunjung.informasi', compact('yayasan', 'units'));
}
}
