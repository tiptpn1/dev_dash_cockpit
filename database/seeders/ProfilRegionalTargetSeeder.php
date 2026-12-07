<?php

namespace Database\Seeders;

use App\Models\ProfilRegionalTarget;
use Illuminate\Database\Seeder;

class ProfilRegionalTargetSeeder extends Seeder
{
    public function run(): void
    {
        ProfilRegionalTarget::truncate();

        $now = now();
        $rows = [
            ['HO', 'Head Office', 0, 4716192000, 613515468000, 84143402764],
            ['REG1', 'Regional 1', 1, 623103388381, 144004042000, 87592037028],
            ['REG2', 'Regional 2', 2, 990112921524, 184955020000, -221345891086],
            ['REG3', 'Regional 3', 3, 528583527711, 112786044000, 218480009941],
            ['REG5', 'Regional 5', 5, 1321765472905, 219405816000, 298142722203],
            ['REG6', 'Regional 6', 6, 341781764041, 41294530000, 58431672558],
            ['REG7', 'Regional 7', 7, 1836779342899, 229767168000, -347558971335],
            ['REG8', 'Regional 8', 8, 205420366272, 49111612000, 31904667143],
        ];

        $insertData = array_map(fn ($r) => [
            'regional_kode' => $r[0],
            'regional_nama' => $r[1],
            'urutan_regional' => $r[2],
            'revenue' => $r[3],
            'sga_rkap' => $r[4],
            'laba_rugi' => $r[5],
            'created_at' => $now,
            'updated_at' => $now,
        ], $rows);

        ProfilRegionalTarget::insert($insertData);
    }
}

