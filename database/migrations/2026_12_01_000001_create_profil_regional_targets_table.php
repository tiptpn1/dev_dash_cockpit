<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profil_regional_targets', function (Blueprint $table) {
            $table->id();
            $table->string('regional_kode', 20)->unique();
            $table->string('regional_nama', 100);
            $table->unsignedSmallInteger('urutan_regional')->default(0)->index();
            $table->decimal('revenue', 20, 2)->default(0);
            $table->decimal('sga_rkap', 20, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profil_regional_targets');
    }
};

