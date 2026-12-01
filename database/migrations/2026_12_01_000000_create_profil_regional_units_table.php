<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profil_regional_units', function (Blueprint $table) {
            $table->id();
            $table->string('regional_kode', 20)->index();
            $table->string('regional_nama', 100);
            $table->unsignedSmallInteger('urutan_regional')->default(0)->index();
            $table->string('plant', 20)->nullable();
            $table->string('unit_kebun', 150);

            // Base columns Luas Areal (Ha) - mutasi_total & luas_pasca dihitung dinamis
            $table->decimal('luas_awal', 16, 4)->default(0);
            $table->decimal('mutasi_palm', 16, 4)->default(0);
            $table->decimal('mutasi_sgn', 16, 4)->default(0);

            // Base columns SDM (Org) - sdm_jml dihitung dinamis
            $table->integer('sdm_tetap')->nullable();
            $table->integer('sdm_pkwt')->nullable();

            // Base columns SGA (Rp) - sga_jml dihitung dinamis
            $table->decimal('sga_pcost', 20, 2)->nullable();
            $table->decimal('sga_non_pcost', 20, 2)->nullable();

            // Kolom finansial opsional (disiapkan untuk pengembangan selanjutnya)
            $table->decimal('laba_kotor', 20, 2)->nullable();
            $table->decimal('ebitda', 20, 2)->nullable();
            $table->decimal('laba_bersih', 20, 2)->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_regional_units');
    }
};

