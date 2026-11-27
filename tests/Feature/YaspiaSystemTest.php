<?php

namespace Tests\Feature;

use App\Models\Akun;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\UnitPendidikan;
use Database\Seeders\GuruSeeder;
use Database\Seeders\SiswaSeeder;
use Database\Seeders\YaspiaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class YaspiaSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(YaspiaSeeder::class);
    }

    public function test_each_education_unit_has_ten_students(): void
    {
        $this->seed(SiswaSeeder::class);
        $units = UnitPendidikan::withCount('siswa')->get();

        $this->assertCount(3, $units);
        foreach ($units as $unit) {
            $this->assertSame(10, $unit->siswa_count, "Unit {$unit->nama_unit} should have 10 students.");
        }
    }

    public function test_each_education_unit_has_two_teachers(): void
    {
        $this->seed(GuruSeeder::class);
        $units = UnitPendidikan::withCount('guru')->get();

        $this->assertCount(3, $units);
        foreach ($units as $unit) {
            $this->assertSame(2, $unit->guru_count, "Unit {$unit->nama_unit} should have 2 teachers.");
        }
    }

    /**
     * 1. Pengunjung: Lihat Halaman Dashboard, Daftar Anggota, Cari Anggota, Informasi
     */
    public function test_pengunjung_can_access_all_public_pages(): void
    {
        $responseHome = $this->get('/');
        $responseHome->assertStatus(200);
        $responseHome->assertSee('YASPIA GROBOGAN');

        $responseAnggota = $this->get('/daftar-anggota');
        $responseAnggota->assertStatus(200);
        $responseAnggota->assertSee('Daftar Anggota Yayasan YASPIA');

        $responseSearch = $this->get('/daftar-anggota?q=Ahmad&unit=MI&tipe=all');
        $responseSearch->assertStatus(200);

        $responseInfo = $this->get('/informasi');
        $responseInfo->assertStatus(200);
        $responseInfo->assertSee('Informasi Yayasan YASPIA Grobogan');
    }

    /**
     * 2. Siswa: Login, Dashboard, Lihat Data Diri, Update Data Diri, Logout
     */
    public function test_siswa_flow(): void
    {
        // Login Siswa
        $loginRes = $this->post('/login', [
            'username' => 'siswa_mi',
            'password' => 'password',
            'role' => 'siswa',
        ]);
        $loginRes->assertRedirect(route('siswa.dashboard'));

        $akunSiswa = Akun::where('username', 'siswa_mi')->first();
        $this->assertNotNull($akunSiswa);

        // Dashboard Siswa
        $dashRes = $this->actingAs($akunSiswa)->get('/siswa/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSee('Selamat Datang');

        // Lihat Data Diri
        $dataDiriRes = $this->actingAs($akunSiswa)->get('/siswa/data-diri');
        $dataDiriRes->assertStatus(200);
        $dataDiriRes->assertSee('Biodata Lengkap Siswa');

        // Update Data Diri
        $siswa = Siswa::where('id_akun', $akunSiswa->id_akun)->first();
        $updateRes = $this->actingAs($akunSiswa)->put('/siswa/data-diri', [
            'nama_siswa' => 'Ahmad Zaki Pratama Updated',
            'NIK' => $siswa->NIK,
            'tempat_lahir' => 'Grobogan',
            'tanggal_lahir' => '2013-05-14',
            'jenis_kelamin' => 'Laki-laki',
            'agama' => 'Islam',
            'no_hp' => '082199887766',
            'alamat' => 'Alamat baru siswa di Grobogan',
        ]);
        $updateRes->assertRedirect(route('siswa.data_diri'));
        $this->assertDatabaseHas('siswa', [
            'id_siswa' => $siswa->id_siswa,
            'nama_siswa' => 'Ahmad Zaki Pratama Updated',
            'no_hp' => '082199887766',
        ]);

        // Logout Siswa
        $logoutRes = $this->post('/logout');
        $logoutRes->assertRedirect(route('home'));
        $this->assertGuest();
    }

    /**
     * 3. Guru: Login, Dashboard, Lihat Data Diri, Update Data Diri, Logout
     */
    public function test_guru_flow(): void
    {
        // Login Guru
        $loginRes = $this->post('/login', [
            'username' => 'guru_mi',
            'password' => 'password',
            'role' => 'guru',
        ]);
        $loginRes->assertRedirect(route('guru.dashboard'));

        $akunGuru = Akun::where('username', 'guru_mi')->first();

        // Dashboard Guru
        $dashRes = $this->actingAs($akunGuru)->get('/guru/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSee('Dashboard Guru');

        // Lihat Data Diri Guru
        $dataDiriRes = $this->actingAs($akunGuru)->get('/guru/data-diri');
        $dataDiriRes->assertStatus(200);
        $dataDiriRes->assertSee('Biodata Lengkap Guru');

        // Update Data Diri Guru
        $guru = Guru::where('id_akun', $akunGuru->id_akun)->first();
        $updateRes = $this->actingAs($akunGuru)->put('/guru/data-diri', [
            'nama_guru' => 'Ustadz Abdul Hakim, S.Pd.I Updated',
            'email' => 'abdul.hakim.update@yaspia.org',
            'no_hp' => '081299998888',
            'alamat' => 'Alamat baru dewan guru',
        ]);
        $updateRes->assertRedirect(route('guru.data_diri'));
        $this->assertDatabaseHas('guru', [
            'id_guru' => $guru->id_guru,
            'email' => 'abdul.hakim.update@yaspia.org',
        ]);

        // Logout Guru
        $this->post('/logout')->assertRedirect(route('home'));
    }

    /**
     * 4. Admin Yayasan: Login, Dashboard, Lihat Anggota Yayasan, CRUD
     */
    public function test_admin_yayasan_flow(): void
    {
        $loginRes = $this->post('/login', [
            'username' => 'admin_yayasan',
            'password' => 'password',
            'role' => 'admin_yayasan',
        ]);
        $loginRes->assertRedirect(route('admin_yayasan.dashboard'));

        $akunYayasan = Akun::where('username', 'admin_yayasan')->first();

        // Dashboard Yayasan
        $dashRes = $this->actingAs($akunYayasan)->get('/admin-yayasan/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSee('Panel Admin Yayasan YASPIA');

        // Lihat Data Anggota Yayasan
        $anggotaRes = $this->actingAs($akunYayasan)->get('/admin-yayasan/data-anggota');
        $anggotaRes->assertStatus(200);
        $anggotaRes->assertSee('Manajemen Data Anggota Yayasan');
    }

    /**
     * 5, 6, 7. Admin Unit (MI, MTs, MA): Login, Dashboard, Lihat Data Anggota Sesuai Wilayah
     */
    public function test_admin_unit_flow(): void
    {
        // Admin MI
        $akunMI = Akun::where('username', 'admin_mi')->first();
        $resMI = $this->actingAs($akunMI)->get('/admin-unit/dashboard');
        $resMI->assertStatus(200);
        $resMI->assertSee('Panel Admin Madrasah MI YASPIA');

        $dataMI = $this->actingAs($akunMI)->get('/admin-unit/data-anggota');
        $dataMI->assertStatus(200);
        $dataMI->assertSee('Data Anggota Madrasah MI YASPIA');

        // Admin MTs
        $akunMTs = Akun::where('username', 'admin_mts')->first();
        $resMTs = $this->actingAs($akunMTs)->get('/admin-unit/dashboard');
        $resMTs->assertStatus(200);
        $resMTs->assertSee('Panel Admin Madrasah MTs YASPIA');

        // Admin MA
        $akunMA = Akun::where('username', 'admin_ma')->first();
        $resMA = $this->actingAs($akunMA)->get('/admin-unit/dashboard');
        $resMA->assertStatus(200);
        $resMA->assertSee('Panel Admin Madrasah MA YASPIA');
    }
}
