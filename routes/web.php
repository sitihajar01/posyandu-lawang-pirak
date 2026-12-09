<?php

use App\Http\Controllers\BalitaController;
use App\Http\Controllers\IbuHamilController;
use App\Http\Controllers\JadwalPosyanduController;
use App\Http\Controllers\KaderController;
use App\Http\Controllers\LansiaController;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\PelayananRutinController;
use App\Http\Controllers\PemeriksaanBidanController;
use App\Http\Controllers\PenimbanganBalitaController;
use App\Http\Controllers\ProfileController;
use App\Models\JadwalPosyandu;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $jadwalsPublik = Schema::hasTable('jadwal_posyandu')
        ? JadwalPosyandu::orderBy('tgl_kegiatan', 'asc')->take(6)->get()
        : collect();

    return view('welcome', compact('jadwalsPublik'));
});

// ROUTE SEMENTARA UNTUK UJI COBA PROTOTYPE (Bisa dibuka tanpa login)
Route::get('/prototype/masyarakat', function () {
    $jadwalTerdekat = Schema::hasTable('jadwal_posyandu')
        ? JadwalPosyandu::whereDate('tgl_kegiatan', '>=', now()->toDateString())
            ->orderBy('tgl_kegiatan', 'asc')
            ->first()
        : null;
    $jumlahJadwalAktif = Schema::hasTable('jadwal_posyandu')
        ? JadwalPosyandu::whereDate('tgl_kegiatan', '>=', now()->toDateString())->count()
        : 0;

    return view('masyarakat.dashboard', compact('jadwalTerdekat', 'jumlahJadwalAktif'));
})->name('prototype.masyarakat');

// Redirect dashboard berdasarkan role user yang login
Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'kader') {
        return redirect()->route('kader.dashboard');
    } elseif ($role === 'bidan') {
        return redirect()->route('bidan.dashboard');
    } else {
        return redirect()->route('masyarakat.dashboard');
    }
})->middleware(['auth', 'verified'])->name('dashboard');

// Route khusus KADER (Dashboard, Laporan SKDN, Master Data, Penimbangan, Pelayanan Rutin, Jadwal)
Route::middleware(['auth', 'role:kader'])->group(function () {
    Route::get('/kader/dashboard', [KaderController::class, 'dashboard'])->name('kader.dashboard');
    Route::get('/kader/laporan', [KaderController::class, 'laporan'])->name('kader.laporan');

    Route::resource('balita', BalitaController::class);
    Route::resource('ibu-hamil', IbuHamilController::class);
    Route::resource('lansia', LansiaController::class);
    Route::resource('jadwal', JadwalPosyanduController::class);
    Route::resource('penimbangan-balita', PenimbanganBalitaController::class);

    Route::get('/pelayanan-rutin/ibu-hamil/create', [PelayananRutinController::class, 'createIbuHamil'])
        ->name('pelayanan-rutin.ibu-hamil.create');
    Route::post('/pelayanan-rutin/ibu-hamil', [PelayananRutinController::class, 'storeIbuHamil'])
        ->name('pelayanan-rutin.ibu-hamil.store');

    Route::get('/pelayanan-rutin/lansia/create', [PelayananRutinController::class, 'createLansia'])
        ->name('pelayanan-rutin.lansia.create');
    Route::post('/pelayanan-rutin/lansia', [PelayananRutinController::class, 'storeLansia'])
        ->name('pelayanan-rutin.lansia.store');
});

// Route khusus BIDAN (Dashboard Klinis, Verifikasi, Pemeriksaan Langsung, Sasaran, Rujukan, Sinkronisasi Jadwal)
Route::middleware(['auth', 'role:bidan'])->group(function () {
    Route::get('/bidan/dashboard', [PemeriksaanBidanController::class, 'dashboard'])->name('bidan.dashboard');

    Route::resource('pemeriksaan-bidan', PemeriksaanBidanController::class);

    Route::get('/bidan/ibu-hamil/create', [PemeriksaanBidanController::class, 'createIbuHamil'])
        ->name('bidan.ibu-hamil.create');
    Route::post('/bidan/ibu-hamil', [PemeriksaanBidanController::class, 'storeIbuHamil'])
        ->name('bidan.ibu-hamil.store');
    Route::get('/bidan/ibu-hamil/{pemeriksaan}/edit', [PemeriksaanBidanController::class, 'editIbuHamil'])
        ->name('bidan.ibu-hamil.edit');
    Route::patch('/bidan/ibu-hamil/{pemeriksaan}', [PemeriksaanBidanController::class, 'verifyIbuHamil'])
        ->name('bidan.ibu-hamil.verify');

    Route::get('/bidan/lansia/create', [PemeriksaanBidanController::class, 'createLansia'])
        ->name('bidan.lansia.create');
    Route::post('/bidan/lansia', [PemeriksaanBidanController::class, 'storeLansia'])
        ->name('bidan.lansia.store');
    Route::get('/bidan/lansia/{pemeriksaan}/edit', [PemeriksaanBidanController::class, 'editLansia'])
        ->name('bidan.lansia.edit');
    Route::patch('/bidan/lansia/{pemeriksaan}', [PemeriksaanBidanController::class, 'verifyLansia'])
        ->name('bidan.lansia.verify');

    Route::get('/bidan/sasaran', [PemeriksaanBidanController::class, 'sasaran'])
        ->name('bidan.sasaran.index');
    Route::get('/bidan/sasaran/balita/{balita}', [PemeriksaanBidanController::class, 'showBalita'])
        ->name('bidan.sasaran.balita');

    Route::get('/bidan/rujukan', [PemeriksaanBidanController::class, 'rujukan'])
        ->name('bidan.rujukan.index');

    Route::get('/bidan/jadwal', [PemeriksaanBidanController::class, 'jadwal'])
        ->name('bidan.jadwal.index');
    Route::patch('/bidan/jadwal/{jadwal}', [PemeriksaanBidanController::class, 'sinkronJadwal'])
        ->name('bidan.jadwal.sinkron');
});

// Route khusus MASYARAKAT (Portal Informasi, Cek Jadwal, Pantau Data & Riwayat, Edukasi)
Route::middleware(['auth', 'role:masyarakat'])->group(function () {
    Route::get('/masyarakat/dashboard', [MasyarakatController::class, 'dashboard'])
        ->name('masyarakat.dashboard');
    Route::get('/masyarakat/jadwal', [MasyarakatController::class, 'jadwal'])
        ->name('masyarakat.jadwal');
    Route::get('/masyarakat/riwayat', [MasyarakatController::class, 'riwayat'])
        ->name('masyarakat.riwayat');
    Route::get('/masyarakat/edukasi', [MasyarakatController::class, 'edukasi'])
        ->name('masyarakat.edukasi');
    Route::post('/masyarakat/tautkan', [MasyarakatController::class, 'tautkanSasaran'])
        ->name('masyarakat.tautkan');
});

// Route Profile Bawaan Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
