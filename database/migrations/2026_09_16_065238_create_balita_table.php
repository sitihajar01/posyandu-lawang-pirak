<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('balita', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('nik', 16)->unique();
            $table->string('no_buku_kia', 50)->nullable();
            $table->string('nama_balita');
            $table->date('tgl_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->decimal('berat_lahir', 4, 2)->nullable();
            $table->decimal('panjang_lahir', 4, 2)->nullable();
            $table->string('nama_ibu');
            $table->string('nama_ayah')->nullable();
            $table->text('alamat');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balita');
    }
};