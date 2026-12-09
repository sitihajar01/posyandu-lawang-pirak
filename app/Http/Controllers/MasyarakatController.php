<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\Lansia;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MasyarakatController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();

        $jadwalTerdekat = JadwalPosyandu::whereDate('tgl_kegiatan', '>=', now()->toDateString())
            ->orderBy('tgl_kegiatan', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->first();

        $jumlahJadwalAktif = JadwalPosyandu::whereDate('tgl_kegiatan', '>=', now()->toDateString())->count();

        $balitas = Balita::with(['penimbangans.pemeriksaanBidan.bidan'])
            ->where('user_id', $userId)
            ->orderBy('nama_balita')
            ->get();

        $ibuHamils = IbuHamil::with(['pemeriksaans.verifier'])
            ->where('user_id', $userId)
            ->orderBy('nama_ibu')
            ->get();

        $lansias = Lansia::with(['pemeriksaans.verifier'])
            ->where('user_id', $userId)
            ->orderBy('nama_lansia')
            ->get();

        $pengingatBidan = [];
        foreach ($balitas as $b) {
            $eval = $b->penimbangans->first()?->pemeriksaanBidan;
            if ($eval && ($eval->status_risiko !== 'Normal' || $eval->rujukan_puskesmas)) {
                $pengingatBidan[] = [
                    'nama' => $b->nama_balita,
                    'kategori' => 'Balita',
                    'status' => $eval->status_risiko,
                    'pesan' => $eval->catatan_rujukan ?: $eval->saran_pemantauan ?: $eval->tindakan_bidan,
                ];
            }
        }
        foreach ($ibuHamils as $ih) {
            $p = $ih->pemeriksaans->first();
            if ($p && ($p->status_risiko !== 'Normal' || $p->rujukan_puskesmas)) {
                $pengingatBidan[] = [
                    'nama' => $ih->nama_ibu,
                    'kategori' => 'Ibu Hamil',
                    'status' => $p->status_risiko,
                    'pesan' => $p->catatan_rujukan ?: $p->saran_pemantauan ?: $p->catatan_kesehatan,
                ];
            }
        }
        foreach ($lansias as $ln) {
            $p = $ln->pemeriksaans->first();
            if ($p && ($p->status_risiko !== 'Normal' || $p->rujukan_puskesmas)) {
                $pengingatBidan[] = [
                    'nama' => $ln->nama_lansia,
                    'kategori' => 'Lansia',
                    'status' => $p->status_risiko,
                    'pesan' => $p->catatan_rujukan ?: $p->saran_pemantauan ?: $p->catatan_kesehatan,
                ];
            }
        }

        return view('masyarakat.dashboard', compact(
            'jadwalTerdekat',
            'jumlahJadwalAktif',
            'balitas',
            'ibuHamils',
            'lansias',
            'pengingatBidan'
        ));
    }

    public function jadwal(Request $request)
    {
        $sasaranFilter = (string) $request->query('sasaran', 'Semua');

        $query = JadwalPosyandu::query()
            ->when($sasaranFilter !== '' && $sasaranFilter !== 'Semua', function ($q) use ($sasaranFilter) {
                $q->whereIn('sasaran', [$sasaranFilter, 'Semua']);
            });

        $jadwalMendatang = (clone $query)
            ->whereDate('tgl_kegiatan', '>=', now()->toDateString())
            ->orderBy('tgl_kegiatan', 'asc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $jadwalSebelumnya = (clone $query)
            ->whereDate('tgl_kegiatan', '<', now()->toDateString())
            ->orderByDesc('tgl_kegiatan')
            ->take(6)
            ->get();

        return view('masyarakat.jadwal', compact('jadwalMendatang', 'jadwalSebelumnya', 'sasaranFilter'));
    }

    public function riwayat()
    {
        $userId = auth()->id();

        $balitas = Balita::with(['penimbangans.kader', 'penimbangans.pemeriksaanBidan.bidan'])
            ->where('user_id', $userId)
            ->orderBy('nama_balita')
            ->get();

        $ibuHamils = IbuHamil::with(['pemeriksaans.petugas', 'pemeriksaans.verifier'])
            ->where('user_id', $userId)
            ->orderBy('nama_ibu')
            ->get();

        $lansias = Lansia::with(['pemeriksaans.petugas', 'pemeriksaans.verifier'])
            ->where('user_id', $userId)
            ->orderBy('nama_lansia')
            ->get();

        return view('masyarakat.riwayat', compact('balitas', 'ibuHamils', 'lansias'));
    }

    public function edukasi()
    {
        return view('masyarakat.edukasi');
    }

    public function tautkanSasaran(Request $request)
    {
        $validated = $request->validate([
            'kategori' => ['required', 'in:balita,ibu_hamil,lansia'],
            'nik' => ['required', 'digits:16'],
            'tgl_lahir' => ['required', 'date'],
        ]);

        $modelClass = match ($validated['kategori']) {
            'balita' => Balita::class,
            'ibu_hamil' => IbuHamil::class,
            'lansia' => Lansia::class,
        };

        $record = $modelClass::where('nik', $validated['nik'])->first();

        if (! $record) {
            return back()->withErrors([
                'nik' => 'Data dengan NIK tersebut belum terdaftar di Posyandu. Silakan minta Kader untuk mendaftarkan terlebih dahulu.',
            ])->withInput();
        }

        if ($record->tgl_lahir->format('Y-m-d') !== Carbon::parse($validated['tgl_lahir'])->format('Y-m-d')) {
            return back()->withErrors([
                'tgl_lahir' => 'Tanggal lahir tidak cocok dengan data yang terdaftar.',
            ])->withInput();
        }

        if (! is_null($record->user_id) && (int) $record->user_id !== (int) auth()->id()) {
            return back()->withErrors([
                'nik' => 'Data sasaran ini sudah terhubung ke akun lain. Hubungi Kader jika perlu penyesuaian.',
            ])->withInput();
        }

        $record->update(['user_id' => auth()->id()]);

        return redirect()
            ->route('masyarakat.riwayat')
            ->with('success', 'Data sasaran berhasil ditautkan ke akun Anda.');
    }
}
