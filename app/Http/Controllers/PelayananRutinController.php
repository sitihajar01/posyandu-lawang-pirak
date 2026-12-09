<?php

namespace App\Http\Controllers;

use App\Models\IbuHamil;
use App\Models\Lansia;
use App\Models\PemeriksaanIbuHamil;
use App\Models\PemeriksaanLansia;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PelayananRutinController extends Controller
{
    public function createIbuHamil(Request $request)
    {
        $ibuHamils = IbuHamil::orderBy('nama_ibu')->get();
        $selectedId = $request->query('ibu_hamil_id');

        return view('kader.pelayanan.ibu-hamil-create', compact('ibuHamils', 'selectedId'));
    }

    public function storeIbuHamil(Request $request)
    {
        $validated = $request->validate([
            'ibu_hamil_id' => ['required', 'exists:ibu_hamil,id'],
            'tgl_periksa' => ['required', 'date', 'before_or_equal:today'],
            'usia_kehamilan_minggu' => ['nullable', 'integer', 'min:1', 'max:45'],
            'berat_badan' => ['required', 'numeric', 'min:25', 'max:180'],
            'tinggi_badan' => ['required', 'numeric', 'min:100', 'max:210'],
            'tekanan_darah' => ['required', 'string', 'max:20'],
            'lila' => ['required', 'numeric', 'min:10', 'max:60'],
            'tinggi_fundus_uteri' => ['nullable', 'numeric', 'min:5', 'max:60'],
            'tablet_tambah_darah' => ['nullable', 'integer', 'min:0', 'max:90'],
            'dapat_pmt' => ['required', 'in:Ya,Tidak'],
            'jenis_pmt' => ['nullable', 'string', 'max:255'],
            'catatan_kesehatan' => ['nullable', 'string'],
        ]);

        $ibuHamil = IbuHamil::findOrFail($validated['ibu_hamil_id']);
        if (empty($validated['usia_kehamilan_minggu'])) {
            $validated['usia_kehamilan_minggu'] = $ibuHamil->hpht
                ? max(1, (int) floor(Carbon::parse($ibuHamil->hpht)->diffInDays(Carbon::parse($validated['tgl_periksa'])) / 7))
                : 12;
        }

        if ($validated['dapat_pmt'] === 'Tidak') {
            $validated['jenis_pmt'] = null;
        }

        $validated['petugas_id'] = auth()->id();

        PemeriksaanIbuHamil::create($validated);

        return redirect()
            ->route('ibu-hamil.show', $ibuHamil)
            ->with('success', 'Pengukuran rutin ibu hamil berhasil dicatat untuk ditinjau Bidan.');
    }

    public function createLansia(Request $request)
    {
        $lansias = Lansia::orderBy('nama_lansia')->get();
        $selectedId = $request->query('lansia_id');

        return view('kader.pelayanan.lansia-create', compact('lansias', 'selectedId'));
    }

    public function storeLansia(Request $request)
    {
        $validated = $request->validate([
            'lansia_id' => ['required', 'exists:lansia,id'],
            'tgl_periksa' => ['required', 'date', 'before_or_equal:today'],
            'berat_badan' => ['required', 'numeric', 'min:20', 'max:180'],
            'tinggi_badan' => ['required', 'numeric', 'min:100', 'max:210'],
            'tekanan_darah' => ['required', 'string', 'max:20'],
            'lingkar_perut' => ['nullable', 'numeric', 'min:40', 'max:180'],
            'gula_darah' => ['nullable', 'integer', 'min:20', 'max:800'],
            'kolesterol' => ['nullable', 'integer', 'min:50', 'max:600'],
            'asam_urat' => ['nullable', 'numeric', 'min:1', 'max:20'],
            'dapat_pmt' => ['required', 'in:Ya,Tidak'],
            'jenis_pmt' => ['nullable', 'string', 'max:255'],
            'catatan_kesehatan' => ['nullable', 'string'],
        ]);

        if ($validated['dapat_pmt'] === 'Tidak') {
            $validated['jenis_pmt'] = null;
        }

        $validated['petugas_id'] = auth()->id();
        $lansia = Lansia::findOrFail($validated['lansia_id']);

        PemeriksaanLansia::create($validated);

        return redirect()
            ->route('lansia.show', $lansia)
            ->with('success', 'Pengukuran rutin lansia berhasil dicatat untuk ditinjau Bidan.');
    }
}
