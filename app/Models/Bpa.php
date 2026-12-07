<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bpa extends Model
{
    protected $table = 'BPA';

    public $timestamps = false;

    protected $fillable = [
        'kode_l1',
        'nama_l1',
        'kode_l2',
        'nama_l2',
        'kode_l3',
        'nama_l3',
        'output_l3',
        'kode_l4',
        'nama_l4',
        'output_l4',
        'aktivitas_kebun',
        'kapabilitas_monitoring_ho',
        'aplikasi_monitoring',
        'keterangan',
    ];

    protected $casts = [
        'kode_l1' => 'integer',
        'aktivitas_kebun' => 'boolean',
        'kapabilitas_monitoring_ho' => 'boolean',
    ];
}

