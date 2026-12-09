<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\Lansia;
use App\Models\PemeriksaanBidanBalita;
use App\Models\PemeriksaanIbuHamil;
use App\Models\PemeriksaanLansia;
use App\Models\PenimbanganBalita;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosyanduRoleFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_based_dashboard_redirects_and_access_control(): void
    {
        $kader = User::factory()->create(['role' => 'kader']);
        $bidan = User::factory()->create(['role' => 'bidan']);
        $warga = User::factory()->create(['role' => 'masyarakat']);

        $this->actingAs($kader)->get('/dashboard')->assertRedirect(route('kader.dashboard'));
        $this->actingAs($bidan)->get('/dashboard')->assertRedirect(route('bidan.dashboard'));
        $this->actingAs($warga)->get('/dashboard')->assertRedirect(route('masyarakat.dashboard'));

        $this->actingAs($kader)->get('/bidan/dashboard')->assertForbidden();
        $this->actingAs($bidan)->get('/kader/dashboard')->assertForbidden();
        $this->actingAs($warga)->get('/kader/dashboard')->assertForbidden();
        $this->actingAs($warga)->get('/bidan/dashboard')->assertForbidden();
    }

    public function test_kader_complete_flow_schedule_sasaran_and_penimbangan(): void
    {
        $kader = User::factory()->create(['role' => 'kader']);
        $warga = User::factory()->create(['role' => 'masyarakat']);

        // 1. Dashboard Kader
        $this->actingAs($kader)->get(route('kader.dashboard'))->assertOk();

        // 2. Kelola Jadwal Posyandu
        $this->actingAs($kader)->post(route('jadwal.store'), [
            'judul_kegiatan' => 'Posyandu Melati Bulan Ini',
            'sasaran' => 'Balita',
            'tgl_kegiatan' => now()->addDays(3)->format('Y-m-d'),
            'jam_mulai' => '08:00',
            'lokasi' => 'Balai Desa Lawang Pirak',
            'keterangan' => 'Penimbangan dan vitamin A',
        ])->assertRedirect(route('jadwal.index'));

        $jadwal = JadwalPosyandu::firstOrFail();
        $this->assertEquals('Menunggu Review', $jadwal->status_sinkron);

        // 3. Kelola Data Balita, Ibu Hamil, Lansia
        $this->actingAs($kader)->post(route('balita.store'), [
            'user_id' => $warga->id,
            'nik' => '1108010101240010',
            'no_buku_kia' => 'KIA-010',
            'nama_balita' => 'Zaki Pratama',
            'tgl_lahir' => now()->subMonths(12)->format('Y-m-d'),
            'jenis_kelamin' => 'L',
            'berat_lahir' => 3.2,
            'panjang_lahir' => 50,
            'nama_ibu' => 'Ibu Nadia',
            'nama_ayah' => 'Bapak Budi',
            'alamat' => 'Dusun Barat',
        ])->assertRedirect();

        $balita = Balita::where('nik', '1108010101240010')->firstOrFail();

        $this->actingAs($kader)->post(route('ibu-hamil.store'), [
            'nik' => '1108015505960020',
            'nama_ibu' => 'Ibu Maya',
            'tgl_lahir' => '1997-03-10',
            'hpht' => now()->subWeeks(16)->format('Y-m-d'),
            'golongan_darah' => 'B',
            'alamat' => 'Dusun Timur',
        ])->assertRedirect();

        $ibuHamil = IbuHamil::where('nik', '1108015505960020')->firstOrFail();
        $this->assertNotNull($ibuHamil->hpl);

        $this->actingAs($kader)->post(route('lansia.store'), [
            'nik' => '1108011204580030',
            'nama_lansia' => 'Nenek Aminah',
            'tgl_lahir' => '1957-08-17',
            'jenis_kelamin' => 'P',
            'golongan_darah' => 'O',
            'alamat' => 'Dusun Tengah',
        ])->assertRedirect();

        $lansia = Lansia::where('nik', '1108011204580030')->firstOrFail();

        // 4. Catat Penimbangan Balita & Pelayanan Rutin Ibu Hamil / Lansia
        $this->actingAs($kader)->post(route('penimbangan-balita.store'), [
            'balita_id' => $balita->id,
            'tgl_timbang' => now()->format('Y-m-d'),
            'berat_badan' => 9.4,
            'tinggi_badan' => 75.0,
            'lingkar_kepala' => 45.5,
            'lingkar_lengan_atas' => 14.1,
            'asi_eksklusif' => 'Ya',
            'vitamin_a' => 'Kapsul Merah (12-59 bln)',
            'imunisasi_diberikan' => 'Campak',
            'dapat_pmt' => 'Ya',
            'jenis_pmt' => 'Bubur Kacang Hijau',
        ])->assertRedirect();

        $this->assertDatabaseHas('penimbangan_balita', [
            'balita_id' => $balita->id,
            'kader_id' => $kader->id,
            'umur_bulan' => 12,
        ]);

        $this->actingAs($kader)->post(route('pelayanan-rutin.ibu-hamil.store'), [
            'ibu_hamil_id' => $ibuHamil->id,
            'tgl_periksa' => now()->format('Y-m-d'),
            'berat_badan' => 56.5,
            'tinggi_badan' => 158,
            'tekanan_darah' => '110/70',
            'lila' => 24.5,
            'dapat_pmt' => 'Tidak',
        ])->assertRedirect(route('ibu-hamil.show', $ibuHamil));

        $this->actingAs($kader)->post(route('pelayanan-rutin.lansia.store'), [
            'lansia_id' => $lansia->id,
            'tgl_periksa' => now()->format('Y-m-d'),
            'berat_badan' => 54,
            'tinggi_badan' => 152,
            'tekanan_darah' => '145/90',
            'gula_darah' => 210,
            'dapat_pmt' => 'Tidak',
        ])->assertRedirect(route('lansia.show', $lansia));

        $this->actingAs($kader)->get(route('balita.index'))->assertOk()->assertSee('Zaki Pratama');
        $this->actingAs($kader)->get(route('ibu-hamil.index'))->assertOk()->assertSee('Ibu Maya');
        $this->actingAs($kader)->get(route('lansia.index'))->assertOk()->assertSee('Nenek Aminah');
        $this->actingAs($kader)->get(route('penimbangan-balita.index'))->assertOk()->assertSee('Zaki Pratama');
        $this->actingAs($kader)->get(route('kader.laporan'))->assertOk()->assertSee('Zaki Pratama');
    }

    public function test_bidan_and_masyarakat_end_to_end_verification_sync_and_history(): void
    {
        $kader = User::factory()->create(['role' => 'kader']);
        $bidan = User::factory()->create(['role' => 'bidan']);
        $warga = User::factory()->create(['role' => 'masyarakat']);
        $wargaLain = User::factory()->create(['role' => 'masyarakat']);

        $jadwal = JadwalPosyandu::create([
            'judul_kegiatan' => 'Posyandu Terpadu',
            'sasaran' => 'Balita',
            'tgl_kegiatan' => now()->addDays(4)->format('Y-m-d'),
            'jam_mulai' => '08:30',
            'lokasi' => 'Balai Desa Lawang Pirak',
            'keterangan' => 'Pemeriksaan balita dan konsultasi bidan',
        ]);

        $balita = Balita::create([
            'user_id' => null,
            'nik' => '1108010101240099',
            'no_buku_kia' => 'KIA-099',
            'nama_balita' => 'Raka Wijaya',
            'tgl_lahir' => '2025-06-01',
            'jenis_kelamin' => 'L',
            'nama_ibu' => 'Ibu Sari',
            'alamat' => 'Dusun Meunasah',
        ]);

        $penimbangan = PenimbanganBalita::create([
            'balita_id' => $balita->id,
            'kader_id' => $kader->id,
            'tgl_timbang' => now()->format('Y-m-d'),
            'umur_bulan' => 18,
            'berat_badan' => 8.5,
            'tinggi_badan' => 77.0,
            'lingkar_kepala' => 45.0,
            'dapat_pmt' => 'Ya',
            'jenis_pmt' => 'PMT Pemulihan',
        ]);

        $ibuHamil = IbuHamil::create([
            'user_id' => $warga->id,
            'nik' => '1108015505960099',
            'nama_ibu' => 'Ibu Sari',
            'tgl_lahir' => '1996-05-15',
            'alamat' => 'Dusun Meunasah',
        ]);

        $periksaIbu = PemeriksaanIbuHamil::create([
            'ibu_hamil_id' => $ibuHamil->id,
            'petugas_id' => $kader->id,
            'tgl_periksa' => now()->format('Y-m-d'),
            'usia_kehamilan_minggu' => 24,
            'berat_badan' => 53,
            'tinggi_badan' => 156,
            'tekanan_darah' => '120/80',
            'lila' => 22.8,
            'dapat_pmt' => 'Ya',
            'jenis_pmt' => 'Biskuit Ibu Hamil',
        ]);

        $lansia = Lansia::create([
            'user_id' => $warga->id,
            'nik' => '1108011204580099',
            'nama_lansia' => 'Kakek Hasan',
            'tgl_lahir' => '1955-02-10',
            'jenis_kelamin' => 'L',
            'alamat' => 'Dusun Meunasah',
        ]);

        $periksaLansia = PemeriksaanLansia::create([
            'lansia_id' => $lansia->id,
            'petugas_id' => $kader->id,
            'tgl_periksa' => now()->format('Y-m-d'),
            'berat_badan' => 60,
            'tinggi_badan' => 165,
            'tekanan_darah' => '150/95',
            'gula_darah' => 225,
            'dapat_pmt' => 'Tidak',
        ]);

        // Bidan Dashboard & Queue
        $this->actingAs($bidan)->get(route('bidan.dashboard'))->assertOk()->assertSee('Raka Wijaya');
        $this->actingAs($bidan)->get(route('pemeriksaan-bidan.index'))->assertOk()->assertSee('Raka Wijaya');

        // Bidan Evaluasi Balita + Saran + Rujukan
        $this->actingAs($bidan)->post(route('pemeriksaan-bidan.store'), [
            'penimbangan_balita_id' => $penimbangan->id,
            'status_bb_u' => 'Berat Badan Kurang',
            'status_tb_u' => 'Normal',
            'status_bb_tb' => 'Gizi Kurang',
            'status_risiko' => 'Risiko / Rujuk',
            'tindakan_bidan' => 'BB di bawah garis hijau KMS.',
            'saran_pemantauan' => 'Tingkatkan asupan protein hewani dan kontrol 2 minggu lagi.',
            'rujukan_puskesmas' => '1',
            'catatan_rujukan' => 'Rujuk ke Poli Gizi Puskesmas Lawang Pirak',
        ])->assertRedirect();

        $this->assertDatabaseHas('pemeriksaan_bidan_balita', [
            'penimbangan_balita_id' => $penimbangan->id,
            'status_risiko' => 'Risiko / Rujuk',
            'rujukan_puskesmas' => 1,
        ]);

        // Bidan Verifikasi Ibu Hamil & Lansia
        $this->actingAs($bidan)->patch(route('bidan.ibu-hamil.verify', $periksaIbu), [
            'status_risiko' => 'Perlu Pemantauan',
            'catatan_kesehatan' => 'LILA < 23.5 cm (Risiko KEK)',
            'saran_pemantauan' => 'Konsumsi PMT ibu hamil dan TTD setiap hari.',
        ])->assertRedirect(route('pemeriksaan-bidan.index', ['tab' => 'ibu-hamil']));

        $this->actingAs($bidan)->patch(route('bidan.lansia.verify', $periksaLansia), [
            'status_risiko' => 'Risiko / Rujuk',
            'catatan_kesehatan' => 'Hipertensi dan hiperglikemia.',
            'saran_pemantauan' => 'Batasi gula dan garam.',
            'rujukan_puskesmas' => '1',
            'catatan_rujukan' => 'Cek laboratorium lanjutan di Puskesmas.',
        ])->assertRedirect(route('pemeriksaan-bidan.index', ['tab' => 'lansia']));

        // Bidan Sinkronisasi Jadwal
        $this->actingAs($bidan)->get(route('bidan.jadwal.index'))->assertOk()->assertSee('Posyandu Terpadu');
        $this->actingAs($bidan)->patch(route('bidan.jadwal.sinkron', $jadwal), [
            'status_sinkron' => 'Tersinkronisasi',
            'catatan_bidan' => 'Prioritaskan balita gizi kurang dan ibu hamil KEK.',
        ])->assertRedirect(route('bidan.jadwal.index'));

        $this->assertDatabaseHas('jadwal_posyandu', [
            'id' => $jadwal->id,
            'status_sinkron' => 'Tersinkronisasi',
        ]);

        // Masyarakat: gagal menautkan jika tanggal lahir salah
        $this->actingAs($warga)->post(route('masyarakat.tautkan'), [
            'kategori' => 'balita',
            'nik' => '1108010101240099',
            'tgl_lahir' => '2024-01-01',
        ])->assertSessionHasErrors('tgl_lahir');

        // Masyarakat: berhasil menautkan data balita via NIK + tanggal lahir
        $this->actingAs($warga)->post(route('masyarakat.tautkan'), [
            'kategori' => 'balita',
            'nik' => '1108010101240099',
            'tgl_lahir' => '2025-06-01',
        ])->assertRedirect(route('masyarakat.riwayat'));

        // Warga lain tidak boleh mengambil alih data yang sudah tertaut
        $this->actingAs($wargaLain)->post(route('masyarakat.tautkan'), [
            'kategori' => 'balita',
            'nik' => '1108010101240099',
            'tgl_lahir' => '2025-06-01',
        ])->assertSessionHasErrors('nik');

        // Masyarakat melihat dashboard, jadwal, dan riwayat lengkap (termasuk catatan & rujukan Bidan)
        $this->actingAs($warga)->get(route('masyarakat.dashboard'))
            ->assertOk()
            ->assertSee('Posyandu Terpadu')
            ->assertSee('Raka Wijaya');

        $this->actingAs($warga)->get(route('masyarakat.jadwal'))
            ->assertOk()
            ->assertSee('Posyandu Terpadu')
            ->assertSee('Terjadwal & Siap');

        $this->actingAs($warga)->get(route('masyarakat.riwayat'))
            ->assertOk()
            ->assertSee('Raka Wijaya')
            ->assertSee('Gizi Kurang')
            ->assertSee('Rujuk ke Poli Gizi Puskesmas Lawang Pirak')
            ->assertSee('Ibu Sari')
            ->assertSee('Kakek Hasan');

        $this->actingAs($warga)->get(route('masyarakat.edukasi'))
            ->assertOk()
            ->assertSee('Alur Pelayanan 5 Meja Posyandu');

        // Bidan direktori sasaran, profil balita, input langsung ANC/Lansia, dan daftar rujukan
        $this->actingAs($bidan)->get(route('bidan.sasaran.index'))
            ->assertOk()
            ->assertSee('Raka Wijaya');

        $this->actingAs($bidan)->get(route('bidan.sasaran.balita', $balita))
            ->assertOk()
            ->assertSee('Kurva Pertumbuhan Berat Badan');

        $this->actingAs($bidan)->get(route('bidan.rujukan.index'))
            ->assertOk()
            ->assertSee('Raka Wijaya')
            ->assertSee('Rujuk ke Poli Gizi Puskesmas Lawang Pirak');

        $this->actingAs($bidan)->post(route('bidan.ibu-hamil.store'), [
            'ibu_hamil_id' => $ibuHamil->id,
            'tgl_periksa' => now()->format('Y-m-d'),
            'berat_badan' => 54,
            'tinggi_badan' => 156,
            'tekanan_darah' => '115/75',
            'lila' => 24.0,
            'dapat_pmt' => 'Tidak',
            'status_risiko' => 'Normal',
            'catatan_kesehatan' => 'Pemeriksaan ANC langsung oleh Bidan.',
        ])->assertRedirect(route('pemeriksaan-bidan.index', ['tab' => 'ibu-hamil']));

        $this->actingAs($bidan)->post(route('bidan.lansia.store'), [
            'lansia_id' => $lansia->id,
            'tgl_periksa' => now()->format('Y-m-d'),
            'berat_badan' => 60,
            'tinggi_badan' => 165,
            'tekanan_darah' => '130/80',
            'gula_darah' => 140,
            'dapat_pmt' => 'Tidak',
            'status_risiko' => 'Normal',
            'catatan_kesehatan' => 'Kontrol rutin lansia oleh Bidan.',
        ])->assertRedirect(route('pemeriksaan-bidan.index', ['tab' => 'lansia']));
    }

    public function test_database_seeder_runs_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'kader@posyandu.test', 'role' => 'kader']);
        $this->assertDatabaseHas('users', ['email' => 'bidan@posyandu.test', 'role' => 'bidan']);
        $this->assertDatabaseHas('users', ['email' => 'warga@posyandu.test', 'role' => 'masyarakat']);
        $this->assertDatabaseHas('balita', ['nik' => '1108010101240001']);
    }
}
