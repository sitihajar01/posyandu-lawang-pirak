<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_posyandu', function (Blueprint $table) {
            $table->id();
            $table->string('judul_kegiatan');
            $table->enum('sasaran', ['Balita', 'Ibu Hamil', 'Lansia', 'Semua']);
            $table->date('tgl_kegiatan');
            $table->time('jam_mulai')->nullable();
            $table->string('lokasi');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_posyandu');
    }
};