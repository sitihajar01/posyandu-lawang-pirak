<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemeriksaan_bidan_balita', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penimbangan_balita_id')->constrained('penimbangan_balita')->onDelete('cascade');
            $table->foreignId('bidan_id')->constrained('users')->onDelete('cascade');
            $table->string('status_bb_u', 50);
            $table->string('status_tb_u', 50);
            $table->string('status_bb_tb', 50);
            $table->text('tindakan_bidan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_bidan_balita');
    }
};