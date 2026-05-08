<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
        public function up(): void {
    Schema::create('ekstrakurikulers', function (Blueprint $table) {
        $table->id();
        $table->string('nama_siswa');
        $table->string('kelas');
        $table->string('pilihan_ekskul');
        $table->string('hari_latihan');
        $table->string('status_keaktifan')->default('Aktif ✨');
        $table->timestamps();
    
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ekstrakurikulers');
    }
};