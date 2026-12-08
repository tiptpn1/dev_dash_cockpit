<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RefPlantGroup extends Model
{
    protected $table = 'ref_plant_group';

    protected $fillable = [
        'plant',
        'regional',
        'company_code',
        'description',
        'group_id',
        'group_name',
        'estet',
    ];
}

