<?php

namespace Database\Seeders;

use App\Models\ProfilRegionalTarget;
use Illuminate\Database\Seeder;

class ProfilRegionalHppSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'regional_kode' => 'REG2',
                'regional_nama' => 'Regional 2',
                'urutan_regional' => 2,
                'hpp_karet' => 35562.69,
                'hpp_teh' => 23743.94,
                'hpp_arabica' => null,
                'hpp_robusta' => null,
            ],
            [
                'regional_kode' => 'REG3',
                'regional_nama' => 'Regional 3',
                'urutan_regional' => 3,
                'hpp_karet' => 28792.00,
                'hpp_teh' => 21861.00,
                'hpp_arabica' => 116158.00,
                'hpp_robusta' => 56375.00,
            ],
            [
                'regional_kode' => 'REG5',
                'regional_nama' => 'Regional 5',
                'urutan_regional' => 5,
                'hpp_karet' => 25999.27,
                'hpp_teh' => 22971.00,
                'hpp_arabica' => 103963.37,
                'hpp_robusta' => 58395.36,
            ],
            [
                'regional_kode' => 'REG7',
                'regional_nama' => 'Regional 7',
                'urutan_regional' => 7,
                'hpp_karet' => 34281.99,
                'hpp_teh' => 26200.06,
                'hpp_arabica' => null,
                'hpp_robusta' => null,
            ],
            [
                'regional_kode' => 'REG8',
                'regional_nama' => 'Regional 8',
                'urutan_regional' => 8,
                'hpp_karet' => 20420.74,
                'hpp_teh' => null,
                'hpp_arabica' => null,
                'hpp_robusta' => null,
            ],
            [
                'regional_kode' => 'TOTAL',
                'regional_nama' => 'Total Keseluruhan',
                'urutan_regional' => 99,
                'hpp_karet' => 31919.75,
                'hpp_teh' => 23731.00,
                'hpp_arabica' => 104401.25,
                'hpp_robusta' => 57976.63,
            ],
        ];

        foreach ($rows as $r) {
            $existing = ProfilRegionalTarget::where('regional_kode', $r['regional_kode'])->first();
            if ($existing) {
                $existing->update([
                    'hpp_karet' => $r['hpp_karet'],
                    'hpp_teh' => $r['hpp_teh'],
                    'hpp_arabica' => $r['hpp_arabica'],
                    'hpp_robusta' => $r['hpp_robusta'],
                ]);
            } else {
                ProfilRegionalTarget::create(array_merge([
                    'revenue' => 0,
                    'sga_rkap' => 0,
                    'laba_rugi' => 0,
                ], $r));
            }
        }
    }
}

