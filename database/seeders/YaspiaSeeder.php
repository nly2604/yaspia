<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Akun;
use App\Models\Guru;
use App\Models\UnitPendidikan;
use App\Models\Yayasan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class YaspiaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Yayasan YASPIA Grobogan
        $yayasan = Yayasan::create([
            'nama_yayasan' => 'Yayasan Pendidikan Islam Al-Hikmah (YASPIA) Grobogan',
            'alamat' => 'Jl. Raya Grobogan - Purwodadi No. 45, RT 03 / RW 02, Kec. Grobogan, Kab. Grobogan, Jawa Tengah 58152',
            'email' => 'sekretariat@yaspia-grobogan.sch.id',
            'no_telepon' => '(0292) 421589 / 0812-2580-9988',
            'deskripsi' => 'Yayasan YASPIA Grobogan adalah lembaga pendidikan Islam terpadu yang menaungi jenjang Madrasah Ibtidaiyah (MI), Madrasah Tsanawiyah (MTs), dan Madrasah Aliyah (MA). Berkomitmen mencetak generasi qurani, berakhlakul karimah, unggul dalam sains, teknologi, dan kepemimpinan masa depan.',
        ]);

        // 2. Unit Pendidikan
        $mi = UnitPendidikan::create([
            'id_yayasan' => $yayasan->id_yayasan,
            'nama_unit' => 'MI',
            'alamat_unit' => 'Kampus 1 YASPIA, Jl. KH. Hasyim Asy\'ari No. 12, Kec. Grobogan, Kab. Grobogan',
        ]);

        $mts = UnitPendidikan::create([
            'id_yayasan' => $yayasan->id_yayasan,
            'nama_unit' => 'MTs',
            'alamat_unit' => 'Kampus 2 YASPIA, Jl. KH. Ahmad Dahlan No. 18, Kec. Grobogan, Kab. Grobogan',
        ]);

        $ma = UnitPendidikan::create([
            'id_yayasan' => $yayasan->id_yayasan,
            'nama_unit' => 'MA',
            'alamat_unit' => 'Kampus Terpadu 3 YASPIA, Jl. Diponegoro No. 25, Kec. Grobogan, Kab. Grobogan',
        ]);

        $defaultPassword = Hash::make('password');

        // 3. Akun & Data Admin Yayasan
        $akunAdminYayasan = Akun::create([
            'username' => 'admin_yayasan',
            'password_hash' => $defaultPassword,
            'role' => 'admin_yayasan',
            'status' => 'aktif',
        ]);
        Admin::create([
            'id_unit' => null, // Yayasan level
            'id_akun' => $akunAdminYayasan->id_akun,
            'nama_admin' => 'Dr. H. Ahmad Fauzi, M.Pd.',
            'email' => 'fauzi.yayasan@yaspia.org',
            'no_hp' => '081234567801',
        ]);

        // 4. Akun & Data Admin MI
        $akunAdminMI = Akun::create([
            'username' => 'admin_mi',
            'password_hash' => $defaultPassword,
            'role' => 'admin_mi',
            'status' => 'aktif',
        ]);
        Admin::create([
            'id_unit' => $mi->id_unit,
            'id_akun' => $akunAdminMI->id_akun,
            'nama_admin' => 'Ustadzah Siti Aminah, S.Pd.I',
            'email' => 'admin.mi@yaspia.org',
            'no_hp' => '081234567802',
        ]);

        // 5. Akun & Data Admin MTs
        $akunAdminMTs = Akun::create([
            'username' => 'admin_mts',
            'password_hash' => $defaultPassword,
            'role' => 'admin_mts',
            'status' => 'aktif',
        ]);
        Admin::create([
            'id_unit' => $mts->id_unit,
            'id_akun' => $akunAdminMTs->id_akun,
            'nama_admin' => 'Muhammad Ridwan, S.Kom.',
            'email' => 'admin.mts@yaspia.org',
            'no_hp' => '081234567803',
        ]);

        // 6. Akun & Data Admin MA
        $akunAdminMA = Akun::create([
            'username' => 'admin_ma',
            'password_hash' => $defaultPassword,
            'role' => 'admin_ma',
            'status' => 'aktif',
        ]);
        Admin::create([
            'id_unit' => $ma->id_unit,
            'id_akun' => $akunAdminMA->id_akun,
            'nama_admin' => 'Dra. Hj. Nurul Hidayati, M.Pd.',
            'email' => 'admin.ma@yaspia.org',
            'no_hp' => '081234567804',
        ]);

        // 7. Akun & Data Guru MI
        $akunGuruMI = Akun::create([
            'username' => 'guru_mi',
            'password_hash' => $defaultPassword,
            'role' => 'guru',
            'status' => 'aktif',
        ]);
        Guru::create([
            'id_unit' => $mi->id_unit,
            'id_akun' => $akunGuruMI->id_akun,
            'NIP' => '198507152010011001',
            'nama_guru' => 'Ustadz Abdul Hakim, S.Pd.I',
            'email' => 'abdul.hakim@yaspia.org',
            'no_hp' => '081298765401',
            'alamat' => 'Jl. Melati No. 5 RT 02/03, Kec. Grobogan, Kab. Grobogan',
        ]);

        // Guru MTs
        $akunGuruMTs = Akun::create([
            'username' => 'guru_mts',
            'password_hash' => $defaultPassword,
            'role' => 'guru',
            'status' => 'aktif',
        ]);
        Guru::create([
            'id_unit' => $mts->id_unit,
            'id_akun' => $akunGuruMTs->id_akun,
            'NIP' => '198811202014022002',
            'nama_guru' => 'Ustadzah Dewi Sartika, M.Pd.',
            'email' => 'dewi.sartika@yaspia.org',
            'no_hp' => '081298765402',
            'alamat' => 'Jl. Kenanga No. 12 RT 01/04, Purwodadi, Grobogan',
        ]);

        // Guru MA
        $akunGuruMA = Akun::create([
            'username' => 'guru_ma',
            'password_hash' => $defaultPassword,
            'role' => 'guru',
            'status' => 'aktif',
        ]);
        Guru::create([
            'id_unit' => $ma->id_unit,
            'id_akun' => $akunGuruMA->id_akun,
            'NIP' => '198203102008011003',
            'nama_guru' => 'Ustadz Drs. Mansyur Al-Baqir, M.Ag.',
            'email' => 'mansyur.baqir@yaspia.org',
            'no_hp' => '081298765403',
            'alamat' => 'Jl. Mawar No. 08 RT 05/02, Kec. Toroh, Kab. Grobogan',
        ]);

        // Additional Guru for rich data
        $akunGuruMI2 = Akun::create([
            'username' => 'guru_mi2',
            'password_hash' => $defaultPassword,
            'role' => 'guru',
            'status' => 'aktif',
        ]);
        Guru::create([
            'id_unit' => $mi->id_unit,
            'id_akun' => $akunGuruMI2->id_akun,
            'NIP' => '199004122016012004',
            'nama_guru' => 'Ustadzah Lailatul Badriyah, S.Pd.',
            'email' => 'lailatul.badriyah@yaspia.org',
            'no_hp' => '081298765404',
            'alamat' => 'Jl. Cempaka No. 14, Grobogan',
        ]);

        // 8. Akun & Data Siswa MI
        $akunSiswaMI = Akun::create([
            'username' => 'siswa_mi',
            'password_hash' => $defaultPassword,
            'role' => 'siswa',
            'status' => 'aktif',
        ]);

        // Siswa MTs
        $akunSiswaMTs = Akun::create([
            'username' => 'siswa_mts',
            'password_hash' => $defaultPassword,
            'role' => 'siswa',
            'status' => 'aktif',
        ]);

        // Siswa MA
        $akunSiswaMA = Akun::create([
            'username' => 'siswa_ma',
            'password_hash' => $defaultPassword,
            'role' => 'siswa',
            'status' => 'aktif',
        ]);

        // Additional Siswa for complete data representation
        $akunSiswaMA2 = Akun::create([
            'username' => 'siswa_ma2',
            'password_hash' => $defaultPassword,
            'role' => 'siswa',
            'status' => 'aktif',
        ]);

        $this->call(SiswaSeeder::class);
        $this->call(GuruSeeder::class);
    }
}
