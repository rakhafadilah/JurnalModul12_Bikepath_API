<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jalur_sepeda', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('kota');
            $table->string('titik_awal');
            $table->string('titik_akhir');
            $table->decimal('jarak_km', 6, 2);
            $table->enum('tingkat_kesulitan', ['Mudah', 'Sedang', 'Sulit'])->default('Mudah');
            $table->text('deskripsi')->nullable();
            $table->string('foto_path')->nullable();
            $table->string('foto_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jalur_sepeda');
    }
};
