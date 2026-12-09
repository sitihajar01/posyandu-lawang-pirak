<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemeriksaan_bidan_balita', function (Blueprint $table) {
            $table->enum('status_risiko', ['Normal', 'Perlu Pemantauan', 'Risiko / Rujuk'])
                ->default('Normal')
                ->after('status_bb_tb');
            $table->text('saran_pemantauan')->nullable()->after('tindakan_bidan');
            $table->boolean('rujukan_puskesmas')->default(false)->after('saran_pemantauan');
            $table->text('catatan_rujukan')->nullable()->after('rujukan_puskesmas');
        });

        Schema::table('pemeriksaan_ibu_hamil', function (Blueprint $table) {
            $table->enum('status_risiko', ['Normal', 'Perlu Pemantauan', 'Risiko / Rujuk'])
                ->default('Normal')
                ->after('catatan_kesehatan');
            $table->text('saran_pemantauan')->nullable()->after('status_risiko');
            $table->boolean('rujukan_puskesmas')->default(false)->after('saran_pemantauan');
            $table->text('catatan_rujukan')->nullable()->after('rujukan_puskesmas');
            $table->foreignId('diverifikasi_oleh')->nullable()->after('catatan_rujukan')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_at')->nullable()->after('diverifikasi_oleh');
        });

        Schema::table('pemeriksaan_lansia', function (Blueprint $table) {
            $table->enum('status_risiko', ['Normal', 'Perlu Pemantauan', 'Risiko / Rujuk'])
                ->default('Normal')
                ->after('catatan_kesehatan');
            $table->text('saran_pemantauan')->nullable()->after('status_risiko');
            $table->boolean('rujukan_puskesmas')->default(false)->after('saran_pemantauan');
            $table->text('catatan_rujukan')->nullable()->after('rujukan_puskesmas');
            $table->foreignId('diverifikasi_oleh')->nullable()->after('catatan_rujukan')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_at')->nullable()->after('diverifikasi_oleh');
        });

        Schema::table('jadwal_posyandu', function (Blueprint $table) {
            $table->enum('status_sinkron', ['Menunggu Review', 'Tersinkronisasi', 'Perlu Penyesuaian'])
                ->default('Menunggu Review')
                ->after('keterangan');
            $table->text('catatan_bidan')->nullable()->after('status_sinkron');
            $table->foreignId('disinkronkan_oleh')->nullable()->after('catatan_bidan')
                ->constrained('users')->nullOnDelete();
            $table->timestamp('disinkronkan_at')->nullable()->after('disinkronkan_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_posyandu', function (Blueprint $table) {
            $table->dropForeign(['disinkronkan_oleh']);
            $table->dropColumn(['status_sinkron', 'catatan_bidan', 'disinkronkan_oleh', 'disinkronkan_at']);
        });

        Schema::table('pemeriksaan_lansia', function (Blueprint $table) {
            $table->dropForeign(['diverifikasi_oleh']);
            $table->dropColumn([
                'status_risiko',
                'saran_pemantauan',
                'rujukan_puskesmas',
                'catatan_rujukan',
                'diverifikasi_oleh',
                'diverifikasi_at',
            ]);
        });

        Schema::table('pemeriksaan_ibu_hamil', function (Blueprint $table) {
            $table->dropForeign(['diverifikasi_oleh']);
            $table->dropColumn([
                'status_risiko',
                'saran_pemantauan',
                'rujukan_puskesmas',
                'catatan_rujukan',
                'diverifikasi_oleh',
                'diverifikasi_at',
            ]);
        });

        Schema::table('pemeriksaan_bidan_balita', function (Blueprint $table) {
            $table->dropColumn(['status_risiko', 'saran_pemantauan', 'rujukan_puskesmas', 'catatan_rujukan']);
        });
    }
};
