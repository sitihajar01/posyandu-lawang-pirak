<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaan_ibu_hamil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ibu_hamil_id')->constrained('ibu_hamil')->onDelete('cascade');
            $table->foreignId('petugas_id')->constrained('users')->onDelete('cascade');
            $table->date('tgl_periksa');
            $table->integer('usia_kehamilan_minggu');
            $table->decimal('berat_badan', 5, 2);
            $table->decimal('tinggi_badan', 5, 2);
            $table->string('tekanan_darah', 20);
            $table->decimal('lila', 5, 2);
            $table->decimal('tinggi_fundus_uteri', 5, 2)->nullable();
            $table->integer('tablet_tambah_darah')->nullable();
            $table->enum('dapat_pmt', ['Ya', 'Tidak'])->default('Tidak');
            $table->string('jenis_pmt')->nullable();
            $table->text('catatan_kesehatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_ibu_hamil');
    }
};