<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ref_plant_group', function (Blueprint $table) {
            $table->id();
            $table->string('plant', 20)->index();
            $table->string('regional', 10)->nullable();
            $table->string('company_code', 20)->nullable();
            $table->string('description', 150)->nullable();
            $table->string('group_id', 20)->nullable()->index();
            $table->string('group_name', 150)->nullable();
            $table->string('estet', 150)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ref_plant_group');
    }
};

