<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaan_lansia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lansia_id')->constrained('lansia')->onDelete('cascade');
            $table->foreignId('petugas_id')->constrained('users')->onDelete('cascade');
            $table->date('tgl_periksa');
            $table->decimal('berat_badan', 5, 2);
            $table->decimal('tinggi_badan', 5, 2);
            $table->string('tekanan_darah', 20);
            $table->decimal('lingkar_perut', 5, 2)->nullable();
            $table->integer('gula_darah')->nullable();
            $table->integer('kolesterol')->nullable();
            $table->decimal('asam_urat', 4, 1)->nullable();
            $table->enum('dapat_pmt', ['Ya', 'Tidak'])->default('Tidak');
            $table->string('jenis_pmt')->nullable();
            $table->text('catatan_kesehatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_lansia');
    }
};