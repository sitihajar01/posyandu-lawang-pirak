<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ibu_hamil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('nik', 16)->unique();
            $table->string('no_buku_kia', 50)->nullable();
            $table->string('nama_ibu');
            $table->date('tgl_lahir');
            $table->string('nama_suami')->nullable();
            $table->date('hpht')->nullable();
            $table->date('hpl')->nullable();
            $table->string('golongan_darah', 5)->nullable();
            $table->text('alamat');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ibu_hamil');
    }
};