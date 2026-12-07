<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('BPA', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedSmallInteger('kode_l1')->index('idx_bpa_kode_l1');
            $table->string('nama_l1', 255);
            $table->string('kode_l2', 20)->index('idx_bpa_kode_l2');
            $table->string('nama_l2', 255);
            $table->string('kode_l3', 20)->index('idx_bpa_kode_l3');
            $table->string('nama_l3', 255);
            $table->string('output_l3', 500);
            $table->string('kode_l4', 20)->index('idx_bpa_kode_l4');
            $table->string('nama_l4', 500)->nullable();
            $table->string('output_l4', 500)->nullable();
            $table->boolean('aktivitas_kebun')->default(false);
            $table->boolean('kapabilitas_monitoring_ho')->nullable();
            $table->string('aplikasi_monitoring', 255)->nullable();
            $table->text('keterangan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('BPA');
    }
};

