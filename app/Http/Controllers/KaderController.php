<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\Lansia;
use App\Models\PemeriksaanBidanBalita;
use App\Models\PemeriksaanIbuHamil;
use App\Models\PemeriksaanLansia;
use App\Models\PenimbanganBalita;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KaderController extends Controller
{
    public function dashboard()
    {
        $jadwalTerdekat = JadwalPosyandu::whereDate('tgl_kegiatan', '>=', now()->toDateString())
            ->orderBy('tgl_kegiatan', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->first();

        $totalJadwal = JadwalPosyandu::count();
        $totalBalita = Balita::count();
        $totalIbuHamil = IbuHamil::count();
        $totalLansia = Lansia::count();
        $menungguEvaluasi = PenimbanganBalita::whereDoesntHave('pemeriksaanBidan')->count();

        $bulanIni = now()->month;
        $tahunIni = now()->year;

        $balitaBelumTimbangBulanIni = Balita::whereDoesntHave('penimbangans', function ($q) use ($bulanIni, $tahunIni) {
            $q->whereMonth('tgl_timbang', $bulanIni)->whereYear('tgl_timbang', $tahunIni);
        })
            ->orderBy('nama_balita')
            ->take(5)
            ->get();

        $sudahTimbangBulanIni = PenimbanganBalita::whereMonth('tgl_timbang', $bulanIni)
            ->whereYear('tgl_timbang', $tahunIni)
            ->distinct('balita_id')
            ->count('balita_id');

        $chartBulanLabels = [];
        $chartTimbangData = [];
        for ($i = 5; $i >= 0; $i--) {
            $tgl = now()->subMonths($i);
            $chartBulanLabels[] = $tgl->translatedFormat('M Y');
            $chartTimbangData[] = PenimbanganBalita::whereMonth('tgl_timbang', $tgl->month)
                ->whereYear('tgl_timbang', $tgl->year)
                ->count();
        }

        return view('kader.dashboard', compact(
            'jadwalTerdekat',
            'totalJadwal',
            'totalBalita',
            'totalIbuHamil',
            'totalLansia',
            'menungguEvaluasi',
            'balitaBelumTimbangBulanIni',
            'sudahTimbangBulanIni',
            'chartBulanLabels',
            'chartTimbangData'
        ));
    }

    public function laporan(Request $request)
    {
        $bulan = (int) $request->query('bulan', now()->month);
        $tahun = (int) $request->query('tahun', now()->year);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }
        if ($tahun < 2020 || $tahun > 2100) {
            $tahun = now()->year;
        }

        $periodeLabel = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y');

        $totalBalitaTerdaftar = Balita::count();
        $penimbangans = PenimbanganBalita::with(['balita', 'pemeriksaanBidan'])
            ->whereMonth('tgl_timbang', $bulan)
            ->whereYear('tgl_timbang', $tahun)
            ->orderBy('tgl_timbang')
            ->get();

        $jumlahBalitaDitimbang = $penimbangans->pluck('balita_id')->unique()->count();
        $jumlahNaikBb = 0;

        foreach ($penimbangans as $item) {
            $prev = PenimbanganBalita::where('balita_id', $item->balita_id)
                ->where(function ($q) use ($item) {
                    $q->whereDate('tgl_timbang', '<', $item->tgl_timbang)
                        ->orWhere(function ($q2) use ($item) {
                            $q2->whereDate('tgl_timbang', $item->tgl_timbang)->where('id', '<', $item->id);
                        });
                })
                ->orderByDesc('tgl_timbang')
                ->orderByDesc('id')
                ->first();

            if ($prev && $item->berat_badan > $prev->berat_badan) {
                $jumlahNaikBb++;
            }
        }

        $jumlahVitA = $penimbangans->whereNotNull('vitamin_a')->where('vitamin_a', '!=', '')->count();
        $jumlahPmtBalita = $penimbangans->where('dapat_pmt', 'Ya')->count();
        $jumlahImunisasi = $penimbangans->whereNotNull('imunisasi_diberikan')->where('imunisasi_diberikan', '!=', '')->count();

        $jumlahRujukanBulanIni = PemeriksaanBidanBalita::whereHas('penimbangan', function ($q) use ($bulan, $tahun) {
            $q->whereMonth('tgl_timbang', $bulan)->whereYear('tgl_timbang', $tahun);
        })->where('rujukan_puskesmas', true)->count();

        $pemeriksaanIbuHamils = PemeriksaanIbuHamil::with('ibuHamil')
            ->whereMonth('tgl_periksa', $bulan)
            ->whereYear('tgl_periksa', $tahun)
            ->orderBy('tgl_periksa')
            ->get();

        $pemeriksaanLansias = PemeriksaanLansia::with('lansia')
            ->whereMonth('tgl_periksa', $bulan)
            ->whereYear('tgl_periksa', $tahun)
            ->orderBy('tgl_periksa')
            ->get();

        return view('kader.laporan.index', compact(
            'bulan',
            'tahun',
            'periodeLabel',
            'totalBalitaTerdaftar',
            'jumlahBalitaDitimbang',
            'jumlahNaikBb',
            'jumlahVitA',
            'jumlahPmtBalita',
            'jumlahImunisasi',
            'jumlahRujukanBulanIni',
            'penimbangans',
            'pemeriksaanIbuHamils',
            'pemeriksaanLansias'
        ));
    }
}
