<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profil_regional_targets', function (Blueprint $table) {
            $table->decimal('hpp_karet', 14, 2)->nullable()->after('laba_rugi');
            $table->decimal('hpp_teh', 14, 2)->nullable()->after('hpp_karet');
            $table->decimal('hpp_arabica', 14, 2)->nullable()->after('hpp_teh');
            $table->decimal('hpp_robusta', 14, 2)->nullable()->after('hpp_arabica');
        });
    }

    public function down(): void
    {
        Schema::table('profil_regional_targets', function (Blueprint $table) {
            $table->dropColumn(['hpp_karet', 'hpp_teh', 'hpp_arabica', 'hpp_robusta']);
        });
    }
};

