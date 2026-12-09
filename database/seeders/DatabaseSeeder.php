<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\Lansia;
use App\Models\PemeriksaanBidanBalita;
use App\Models\PenimbanganBalita;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $kader = User::firstOrCreate(
            ['email' => 'kader@posyandu.test'],
            [
                'name' => 'Kader Siti Aminah',
                'password' => Hash::make('password'),
                'role' => 'kader',
            ]
        );

        $bidan = User::firstOrCreate(
            ['email' => 'bidan@posyandu.test'],
            [
                'name' => 'Bidan Ratna Dewi',
                'password' => Hash::make('password'),
                'role' => 'bidan',
            ]
        );

        $warga = User::firstOrCreate(
            ['email' => 'warga@posyandu.test'],
            [
                'name' => 'Ibu Rina Sari',
                'password' => Hash::make('password'),
                'role' => 'masyarakat',
            ]
        );

        JadwalPosyandu::firstOrCreate(
            ['judul_kegiatan' => 'Posyandu Balita & Imunisasi Rutin', 'tgl_kegiatan' => now()->addDays(5)->toDateString()],
            [
                'sasaran' => 'Balita',
                'jam_mulai' => '08:30',
                'lokasi' => 'Balai Desa Lawang Pirak',
                'keterangan' => 'Bawa buku KIA dan kartu imunisasi anak.',
                'status_sinkron' => 'Tersinkronisasi',
                'catatan_bidan' => 'Vaksin polio & vitamin A sudah disiapkan.',
                'disinkronkan_oleh' => $bidan->id,
                'disinkronkan_at' => now(),
            ]
        );

        JadwalPosyandu::firstOrCreate(
            ['judul_kegiatan' => 'Kelas Ibu Hamil & Pemeriksaan Lansia', 'tgl_kegiatan' => now()->addDays(12)->toDateString()],
            [
                'sasaran' => 'Semua',
                'jam_mulai' => '09:00',
                'lokasi' => 'Poskesdes Lawang Pirak',
                'keterangan' => 'Pemeriksaan tekanan darah, LILA, dan pembagian TTD.',
                'status_sinkron' => 'Menunggu Review',
            ]
        );

        $balita = Balita::firstOrCreate(
            ['nik' => '1108010101240001'],
            [
                'user_id' => $warga->id,
                'no_buku_kia' => 'KIA-LP-001',
                'nama_balita' => 'Alya Putri',
                'tgl_lahir' => now()->subMonths(14)->toDateString(),
                'jenis_kelamin' => 'P',
                'berat_lahir' => 3.10,
                'panjang_lahir' => 49.00,
                'nama_ibu' => 'Ibu Rina Sari',
                'nama_ayah' => 'Bapak Hendra',
                'alamat' => 'Dusun Meunasah, Desa Lawang Pirak',
            ]
        );

        $timbang1 = PenimbanganBalita::firstOrCreate(
            ['balita_id' => $balita->id, 'tgl_timbang' => now()->subMonth()->toDateString()],
            [
                'kader_id' => $kader->id,
                'umur_bulan' => 13,
                'berat_badan' => 9.20,
                'tinggi_badan' => 75.50,
                'lingkar_kepala' => 45.20,
                'lingkar_lengan_atas' => 14.00,
                'asi_eksklusif' => 'Ya',
                'vitamin_a' => 'Kapsul Merah (12-59 bln)',
                'dapat_pmt' => 'Ya',
                'jenis_pmt' => 'Bubur Kacang Hijau',
            ]
        );

        PemeriksaanBidanBalita::firstOrCreate(
            ['penimbangan_balita_id' => $timbang1->id],
            [
                'bidan_id' => $bidan->id,
                'status_bb_u' => 'Berat Badan Normal',
                'status_tb_u' => 'Normal',
                'status_bb_tb' => 'Gizi Baik',
                'status_risiko' => 'Normal',
                'tindakan_bidan' => 'Pertumbuhan sesuai kurva KMS.',
                'saran_pemantauan' => 'Lanjutkan makanan bergizi seimbang 3x sehari.',
                'rujukan_puskesmas' => false,
            ]
        );

        PenimbanganBalita::firstOrCreate(
            ['balita_id' => $balita->id, 'tgl_timbang' => now()->toDateString()],
            [
                'kader_id' => $kader->id,
                'umur_bulan' => 14,
                'berat_badan' => 9.50,
                'tinggi_badan' => 76.50,
                'lingkar_kepala' => 45.50,
                'lingkar_lengan_atas' => 14.20,
                'asi_eksklusif' => 'Ya',
                'dapat_pmt' => 'Ya',
                'jenis_pmt' => 'Biskuit Balita',
            ]
        );

        IbuHamil::firstOrCreate(
            ['nik' => '1108015505960002'],
            [
                'user_id' => $warga->id,
                'no_buku_kia' => 'KIA-IH-014',
                'nama_ibu' => 'Ibu Rina Sari',
                'tgl_lahir' => '1996-05-15',
                'nama_suami' => 'Bapak Hendra',
                'hpht' => now()->subWeeks(20)->toDateString(),
                'hpl' => now()->subWeeks(20)->addDays(280)->toDateString(),
                'golongan_darah' => 'O',
                'alamat' => 'Dusun Meunasah, Desa Lawang Pirak',
            ]
        );

        Lansia::firstOrCreate(
            ['nik' => '1108011204580003'],
            [
                'user_id' => null,
                'nama_lansia' => 'Kakek Rahman',
                'tgl_lahir' => '1958-04-12',
                'jenis_kelamin' => 'L',
                'golongan_darah' => 'A',
                'alamat' => 'Dusun Tengah, Desa Lawang Pirak',
            ]
        );
    }
}
