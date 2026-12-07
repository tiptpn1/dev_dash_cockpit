<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_regional_targets', function (Blueprint $table) {
            $table->decimal('laba_rugi', 20, 2)->default(0)->after('sga_rkap');
        });
    }

    public function down(): void
    {
        Schema::table('profil_regional_targets', function (Blueprint $table) {
            $table->dropColumn('laba_rugi');
        });
    }
};

