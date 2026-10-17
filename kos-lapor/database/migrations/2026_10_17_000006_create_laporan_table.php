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
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_laporan', 20)->unique()->nullable();
            $table->foreignId('penghuni_id')->constrained('penghuni')->restrictOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $table->foreignId('kamar_id')->constrained('kamar')->restrictOnDelete();
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('area_fasilitas', 100)->nullable();
            $table->string('foto', 255)->nullable();
            $table->date('tanggal_laporan');
            $table->string('status', 30)->default('Menunggu Verifikasi');
            $table->string('prioritas', 10)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
