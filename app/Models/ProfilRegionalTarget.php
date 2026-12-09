<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilRegionalTarget extends Model
{
    protected $table = 'profil_regional_targets';

    protected $fillable = [
        'regional_kode',
        'regional_nama',
        'urutan_regional',
        'revenue',
        'sga_rkap',
        'laba_rugi',
        'hpp_karet',
        'hpp_teh',
        'hpp_arabica',
        'hpp_robusta',
    ];

    protected $casts = [
        'urutan_regional' => 'integer',
        'revenue' => 'float',
        'sga_rkap' => 'float',
        'laba_rugi' => 'float',
        'hpp_karet' => 'float',
        'hpp_teh' => 'float',
        'hpp_arabica' => 'float',
        'hpp_robusta' => 'float',
    ];
}

