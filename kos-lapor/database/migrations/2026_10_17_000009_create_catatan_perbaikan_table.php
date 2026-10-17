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
        Schema::create('catatan_perbaikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_id')->unique()->constrained('laporan')->cascadeOnDelete();
            $table->foreignId('teknisi_id')->constrained('teknisi')->restrictOnDelete();
            $table->text('catatan')->nullable();
            $table->string('foto_sebelum', 255)->nullable();
            $table->string('foto_sesudah', 255)->nullable();
            $table->dateTime('tanggal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catatan_perbaikan');
    }
};
