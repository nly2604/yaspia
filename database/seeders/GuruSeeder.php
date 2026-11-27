<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\UnitPendidikan;
use App\Models\Yayasan;
use Illuminate\Database\Seeder;
use RuntimeException;

class GuruSeeder extends Seeder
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
        $teachersByUnit = [
            [
                'unit' => 'MI',
                'teachers' => [
                    [
                        'NIP' => '199207152017012005',
                        'nama_guru' => 'Ustadzah Nur Aini, S.Pd.I',
                        'email' => 'nur.aini.mi@yaspia.org',
                        'no_hp' => '081298765405',
                    ],
                    [
                        'NIP' => '199410052019012008',
                        'nama_guru' => 'Ustadz M. Ilham, S.Pd.',
                        'email' => 'ilham.mi@yaspia.org',
                        'no_hp' => '081298765408',
                    ],
                ],
            ],
            [
                'unit' => 'MTs',
                'teachers' => [
                    [
                        'NIP' => '199305242018011006',
                        'nama_guru' => "Ahmad Rifa'i, S.Pd.",
                        'email' => 'ahmad.rifai.mts@yaspia.org',
                        'no_hp' => '081298765406',
                    ],
                    [
                        'NIP' => '199611122020012009',
                        'nama_guru' => 'Ustadzah Hana Fitriani, S.Pd.',
                        'email' => 'hana.mts@yaspia.org',
                        'no_hp' => '081298765409',
                    ],
                ],
            ],
            [
                'unit' => 'MA',
                'teachers' => [
                    [
                        'NIP' => '199110172016012007',
                        'nama_guru' => 'Ustadzah Dewi Kartika, M.Pd.',
                        'email' => 'dewi.kartika.ma@yaspia.org',
                        'no_hp' => '081298765407',
                    ],
                    [
                        'NIP' => '199708222021011010',
                        'nama_guru' => 'Ustadz Fikri Hidayat, S.Pd.',
                        'email' => 'fikri.ma@yaspia.org',
                        'no_hp' => '081298765410',
                    ],
                ],
            ],
        ];

        foreach ($teachersByUnit as $unitData) {
            $unit = $units->get($unitData['unit']);
            if (! $unit) {
                throw new RuntimeException("Unit {$unitData['unit']} tidak ditemukan.");
            }

            $teacherCount = Guru::where('id_unit', $unit->id_unit)->count();
            foreach ($unitData['teachers'] as $teacher) {
                if ($teacherCount >= 2) {
                    break;
                }

                Guru::firstOrCreate(
                    ['NIP' => $teacher['NIP']],
                    [
                        'id_unit' => $unit->id_unit,
                        'id_akun' => null,
                        'nama_guru' => $teacher['nama_guru'],
                        'email' => $teacher['email'],
                        'no_hp' => $teacher['no_hp'],
                        'alamat' => 'Alamat contoh, Kecamatan Grobogan, Kab. Grobogan',
                    ]
                );

                $teacherCount = Guru::where('id_unit', $unit->id_unit)->count();
            }
        }
    }
}
