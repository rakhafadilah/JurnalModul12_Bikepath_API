<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aktivitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('jalur_sepeda_id')->constrained('jalur_sepeda')->restrictOnDelete();
            $table->string('judul');
            $table->date('tanggal');
            $table->unsignedInteger('durasi_menit');
            $table->decimal('jarak_km', 6, 2);
            $table->decimal('kecepatan_rata', 5, 2);
            $table->text('catatan')->nullable();
            $table->string('bukti_path')->nullable();
            $table->string('bukti_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aktivitas');
    }
};
