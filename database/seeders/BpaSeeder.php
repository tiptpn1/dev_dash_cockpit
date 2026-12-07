<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BpaSeeder extends Seeder
{
    public function run(): void
    {
        $sqlPath = base_path('BPA.sql');
        if (!File::exists($sqlPath)) {
            throw new \RuntimeException("File BPA.sql tidak ditemukan di {$sqlPath}");
        }

        $sql = File::get($sqlPath);

        // Ambil hanya statement INSERT INTO `BPA` ... agar struktur tabel tetap dikelola oleh Migration
        if (!preg_match('/INSERT\s+INTO\s+`BPA`[\s\S]*$/i', $sql, $matches)) {
            throw new \RuntimeException('Statement INSERT INTO `BPA` tidak ditemukan di BPA.sql');
        }

        DB::table('BPA')->truncate();
        DB::unprepared($matches[0]);
    }
}

