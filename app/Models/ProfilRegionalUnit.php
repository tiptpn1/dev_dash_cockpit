<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilRegionalUnit extends Model
{
    protected $table = 'profil_regional_units';

    protected $fillable = [
        'regional_kode',
        'regional_nama',
        'urutan_regional',
        'plant',
        'unit_kebun',
        'luas_awal',
        'mutasi_palm',
        'mutasi_sgn',
        'sdm_tetap',
        'sdm_pkwt',
        'sga_pcost',
        'sga_non_pcost',
        'laba_kotor',
        'ebitda',
        'laba_bersih',
    ];

    protected $casts = [
        'urutan_regional' => 'integer',
        'luas_awal' => 'float',
        'mutasi_palm' => 'float',
        'mutasi_sgn' => 'float',
        'sdm_tetap' => 'integer',
        'sdm_pkwt' => 'integer',
        'sga_pcost' => 'float',
        'sga_non_pcost' => 'float',
        'laba_kotor' => 'float',
        'ebitda' => 'float',
        'laba_bersih' => 'float',
    ];

    protected $appends = [
        'mutasi_total',
        'luas_pasca',
        'sdm_jml',
        'sga_jml',
    ];

    /**
     * Total mutasi luas (Mutasi PALM + Mutasi SGN).
     */
    public function getMutasiTotalAttribute(): float
    {
        return (float) $this->mutasi_palm + (float) $this->mutasi_sgn;
    }

    /**
     * Luas pasca mutasi (Luas Awal - Total Mutasi).
     */
    public function getLuasPascaAttribute(): float
    {
        return (float) $this->luas_awal - $this->mutasi_total;
    }

    /**
     * Total SDM (Tetap + PKWT). Null jika keduanya null.
     */
    public function getSdmJmlAttribute(): ?int
    {
        if (is_null($this->sdm_tetap) && is_null($this->sdm_pkwt)) {
            return null;
        }

        return (int) ($this->sdm_tetap ?? 0) + (int) ($this->sdm_pkwt ?? 0);
    }

    /**
     * Total SGA (P. Cost + Non P. Cost). Null jika keduanya null.
     */
    public function getSgaJmlAttribute(): ?float
    {
        if (is_null($this->sga_pcost) && is_null($this->sga_non_pcost)) {
            return null;
        }

        return (float) ($this->sga_pcost ?? 0) + (float) ($this->sga_non_pcost ?? 0);
    }
}

