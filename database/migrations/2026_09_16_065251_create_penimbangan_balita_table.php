<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penimbangan_balita', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita')->onDelete('cascade');
            $table->foreignId('kader_id')->constrained('users')->onDelete('cascade');
            $table->date('tgl_timbang');
            $table->integer('umur_bulan');
            $table->decimal('berat_badan', 5, 2);
            $table->decimal('tinggi_badan', 5, 2);
            $table->decimal('lingkar_kepala', 5, 2);
            $table->decimal('lingkar_lengan_atas', 5, 2)->nullable();
            $table->enum('asi_eksklusif', ['Ya', 'Tidak'])->nullable();
            $table->string('vitamin_a', 50)->nullable();
            $table->string('imunisasi_diberikan')->nullable();
            $table->enum('dapat_pmt', ['Ya', 'Tidak'])->default('Tidak');
            $table->string('jenis_pmt')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penimbangan_balita');
    }
};