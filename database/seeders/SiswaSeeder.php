<?php

namespace Database\Seeders;

use App\Models\Akun;
use App\Models\Siswa;
use App\Models\UnitPendidikan;
use App\Models\Yayasan;
use Illuminate\Database\Seeder;
use RuntimeException;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $yayasanId = Yayasan::query()->orderBy('id_yayasan')->value('id_yayasan');
        if (! $yayasanId) {
            throw new RuntimeException('Yayasan YASPIA tidak ditemukan.');
        }

        $units = UnitPendidikan::where('id_yayasan', $yayasanId)->get()->keyBy('nama_unit');
        $accountIds = Akun::whereIn('username', [
            'siswa_mi',
            'siswa_mts',
            'siswa_ma',
            'siswa_ma2',
        ])->pluck('id_akun', 'username');

        $existingStudents = [
            [
                'unit' => 'MI',
                'username' => 'siswa_mi',
                'NIS' => '202401001',
                'NISN' => '0123456781',
                'NIK' => '3315011203130001',
                'nama_siswa' => 'Ahmad Zaki Pratama',
                'tempat_lahir' => 'Grobogan',
                'tanggal_lahir' => '2013-05-14',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Dusun Krajan RT 02/RW 01, Desa Getasrejo, Kec. Grobogan',
                'no_hp' => '082134567811',
            ],
            [
                'unit' => 'MTs',
                'username' => 'siswa_mts',
                'NIS' => '202402001',
                'NISN' => '0098765432',
                'NIK' => '3315011506100002',
                'nama_siswa' => 'Fatimah Azzahra',
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '2010-09-21',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Jl. KH. Dahlan No. 4, Kel. Purwodadi, Kab. Grobogan',
                'no_hp' => '082134567822',
            ],
            [
                'unit' => 'MA',
                'username' => 'siswa_ma',
                'NIS' => '202403001',
                'NISN' => '0076543210',
                'NIK' => '3315012011070003',
                'nama_siswa' => 'Muhammad Fajar Sidiq',
                'tempat_lahir' => 'Grobogan',
                'tanggal_lahir' => '2007-11-10',
                'jenis_kelamin' => 'Laki-laki',
                'alamat' => 'Jl. Veteran No. 30 RT 04/RW 05, Purwodadi, Grobogan',
                'no_hp' => '082134567833',
            ],
            [
                'unit' => 'MA',
                'username' => 'siswa_ma2',
                'NIS' => '202403002',
                'NISN' => '0076543219',
                'NIK' => '3315012508070004',
                'nama_siswa' => 'Aisyah Nur Aini',
                'tempat_lahir' => 'Kudus',
                'tanggal_lahir' => '2007-08-25',
                'jenis_kelamin' => 'Perempuan',
                'alamat' => 'Jl. Kartini No. 15, Kec. Grobogan, Kab. Grobogan',
                'no_hp' => '082134567844',
            ],
        ];

        foreach ($existingStudents as $student) {
            $unit = $units->get($student['unit']);
            if (! $unit) {
                throw new RuntimeException("Unit {$student['unit']} tidak ditemukan.");
            }

            Siswa::firstOrCreate(
                ['NIS' => $student['NIS']],
                [
                    'id_unit' => $unit->id_unit,
                    'id_akun' => $accountIds->get($student['username']),
                    'NISN' => $student['NISN'],
                    'NIK' => $student['NIK'],
                    'nama_siswa' => $student['nama_siswa'],
                    'tempat_lahir' => $student['tempat_lahir'],
                    'tanggal_lahir' => $student['tanggal_lahir'],
                    'jenis_kelamin' => $student['jenis_kelamin'],
                    'agama' => 'Islam',
                    'alamat' => $student['alamat'],
                    'no_hp' => $student['no_hp'],
                    'foto' => null,
                ]
            );
        }

        $additionalStudentsByUnit = [
            [
                'unit' => 'MI',
                'nisPrefix' => '202401',
                'nisnBase' => 1000000000,
                'firstSequence' => 2,
                'students' => [
                    ['Alya Putri Ramadhani', 'Perempuan', 'Grobogan', '2014-04-12'],
                    ['Rizky Maulana', 'Laki-laki', 'Purwodadi', '2014-07-23'],
                    ['Nabila Safitri', 'Perempuan', 'Toroh', '2014-02-08'],
                    ['Fahri Alfarizi', 'Laki-laki', 'Grobogan', '2014-11-16'],
                    ['Zahra Amalia', 'Perempuan', 'Geyer', '2014-06-03'],
                    ['Rafi Akbar Maulana', 'Laki-laki', 'Purwodadi', '2014-09-27'],
                    ['Salma Khairunnisa', 'Perempuan', 'Toroh', '2014-01-19'],
                    ['Dimas Arya Saputra', 'Laki-laki', 'Grobogan', '2014-12-05'],
                    ['Intan Permata Sari', 'Perempuan', 'Geyer', '2014-03-30'],
                ],
            ],
            [
                'unit' => 'MTs',
                'nisPrefix' => '202402',
                'nisnBase' => 2000000000,
                'firstSequence' => 2,
                'students' => [
                    ['Aditya Firmansyah', 'Laki-laki', 'Grobogan', '2011-05-14'],
                    ['Putri Maharani', 'Perempuan', 'Purwodadi', '2011-08-21'],
                    ['Rangga Pratama', 'Laki-laki', 'Toroh', '2011-03-09'],
                    ['Nurul Aini', 'Perempuan', 'Grobogan', '2011-12-17'],
                    ['Bagas Setiawan', 'Laki-laki', 'Geyer', '2011-06-25'],
                    ['Dinda Lestari', 'Perempuan', 'Purwodadi', '2011-10-02'],
                    ['Ilham Ramadhan', 'Laki-laki', 'Toroh', '2011-01-28'],
                    ['Siti Nurhaliza', 'Perempuan', 'Grobogan', '2011-04-11'],
                    ['Fikri Hidayat', 'Laki-laki', 'Geyer', '2011-09-06'],
                ],
            ],
            [
                'unit' => 'MA',
                'nisPrefix' => '202403',
                'nisnBase' => 3000000000,
                'firstSequence' => 3,
                'students' => [
                    ['Rizka Aprilia', 'Perempuan', 'Grobogan', '2008-04-18'],
                    ['Ahmad Fauzan', 'Laki-laki', 'Purwodadi', '2008-07-12'],
                    ['Nadia Safira', 'Perempuan', 'Toroh', '2008-02-24'],
                    ['Rizal Firmansyah', 'Laki-laki', 'Grobogan', '2008-11-03'],
                    ['Aulia Rahmawati', 'Perempuan', 'Geyer', '2008-06-15'],
                    ['Daffa Alfarizi', 'Laki-laki', 'Purwodadi', '2008-09-29'],
                    ['Maya Khairunnisa', 'Perempuan', 'Toroh', '2008-01-07'],
                    ['Arif Setiawan', 'Laki-laki', 'Grobogan', '2008-12-20'],
                ],
            ],
        ];

        foreach ($additionalStudentsByUnit as $unitData) {
            $unit = $units->get($unitData['unit']);
            if (! $unit) {
                throw new RuntimeException("Unit {$unitData['unit']} tidak ditemukan.");
            }

            foreach ($unitData['students'] as $offset => [$name, $gender, $birthPlace, $birthDate]) {
                $sequence = $unitData['firstSequence'] + $offset;
                Siswa::updateOrCreate(
                    ['NIS' => $unitData['nisPrefix'].sprintf('%03d', $sequence)],
                    [
                        'id_unit' => $unit->id_unit,
                        'id_akun' => null,
                        'NISN' => (string) ($unitData['nisnBase'] + $sequence),
                        'NIK' => '999999999999'.sprintf('%04d', $sequence),
                        'nama_siswa' => $name,
                        'tempat_lahir' => $birthPlace,
                        'tanggal_lahir' => $birthDate,
                        'jenis_kelamin' => $gender,
                        'agama' => 'Islam',
                        'alamat' => "Alamat contoh, Kecamatan {$birthPlace}, Kab. Grobogan",
                        'no_hp' => '0800000000'.sprintf('%02d', $sequence),
                        'foto' => null,
                    ]
                );
            }
        }
    }
}
