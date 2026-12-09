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

class PemeriksaanBidanController extends Controller
{
    public function dashboard()
    {
        $totalBalita = Balita::count();
        $totalIbuHamil = IbuHamil::count();
        $totalLansia = Lansia::count();

        $antreanBalita = PenimbanganBalita::whereDoesntHave('pemeriksaanBidan')->count();
        $antreanIbuHamil = PemeriksaanIbuHamil::whereNull('diverifikasi_at')->count();
        $antreanLansia = PemeriksaanLansia::whereNull('diverifikasi_at')->count();

        $kasusRujukanBalita = PemeriksaanBidanBalita::where(function ($q) {
            $q->where('rujukan_puskesmas', true)
                ->orWhereIn('status_risiko', ['Perlu Pemantauan', 'Risiko / Rujuk']);
        })->count();
        $kasusRujukanIbu = PemeriksaanIbuHamil::where(function ($q) {
            $q->where('rujukan_puskesmas', true)
                ->orWhereIn('status_risiko', ['Perlu Pemantauan', 'Risiko / Rujuk']);
        })->count();
        $kasusRujukanLansia = PemeriksaanLansia::where(function ($q) {
            $q->where('rujukan_puskesmas', true)
                ->orWhereIn('status_risiko', ['Perlu Pemantauan', 'Risiko / Rujuk']);
        })->count();
        $totalPerhatian = $kasusRujukanBalita + $kasusRujukanIbu + $kasusRujukanLansia;

        $jadwalMendatang = JadwalPosyandu::whereDate('tgl_kegiatan', '>=', now()->toDateString())
            ->orderBy('tgl_kegiatan', 'asc')
            ->take(3)
            ->get();

        $penimbanganTerbaru = PenimbanganBalita::with(['balita', 'kader', 'pemeriksaanBidan'])
            ->orderByDesc('tgl_timbang')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        $risikoNormal = PemeriksaanBidanBalita::where('status_risiko', 'Normal')->count()
            + PemeriksaanIbuHamil::where('status_risiko', 'Normal')->whereNotNull('diverifikasi_at')->count()
            + PemeriksaanLansia::where('status_risiko', 'Normal')->whereNotNull('diverifikasi_at')->count();

        $risikoPantau = PemeriksaanBidanBalita::where('status_risiko', 'Perlu Pemantauan')->count()
            + PemeriksaanIbuHamil::where('status_risiko', 'Perlu Pemantauan')->count()
            + PemeriksaanLansia::where('status_risiko', 'Perlu Pemantauan')->count();

        $risikoRujuk = PemeriksaanBidanBalita::where('status_risiko', 'Risiko / Rujuk')->count()
            + PemeriksaanIbuHamil::where('status_risiko', 'Risiko / Rujuk')->count()
            + PemeriksaanLansia::where('status_risiko', 'Risiko / Rujuk')->count();

        return view('bidan.dashboard', compact(
            'totalBalita',
            'totalIbuHamil',
            'totalLansia',
            'antreanBalita',
            'antreanIbuHamil',
            'antreanLansia',
            'totalPerhatian',
            'jadwalMendatang',
            'penimbanganTerbaru',
            'risikoNormal',
            'risikoPantau',
            'risikoRujuk'
        ));
    }

    public function index(Request $request)
    {
        $tab = (string) $request->query('tab', 'balita');

        $penimbanganPending = PenimbanganBalita::with(['balita.penimbangans', 'kader'])
            ->whereDoesntHave('pemeriksaanBidan')
            ->orderByDesc('tgl_timbang')
            ->orderByDesc('id')
            ->get()
            ->map(function (PenimbanganBalita $item) {
                $riwayat = $item->balita ? $item->balita->penimbangans : collect();
                $prev = $riwayat->first(function ($r) use ($item) {
                    return $r->tgl_timbang->lt($item->tgl_timbang)
                        || ($r->tgl_timbang->equalTo($item->tgl_timbang) && $r->id < $item->id);
                });
                $item->setAttribute('delta_bb', $prev ? round($item->berat_badan - $prev->berat_badan, 2) : null);
                return $item;
            });

        $evaluasiBalitas = PemeriksaanBidanBalita::with(['penimbangan.balita', 'bidan'])
            ->latest()
            ->paginate(10, ['*'], 'balita_page')
            ->withQueryString();

        $pemeriksaanIbuHamils = PemeriksaanIbuHamil::with(['ibuHamil', 'petugas', 'verifier'])
            ->orderByRaw('CASE WHEN diverifikasi_at IS NULL THEN 0 ELSE 1 END')
            ->orderByDesc('tgl_periksa')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'ibu_page')
            ->withQueryString();

        $pemeriksaanLansias = PemeriksaanLansia::with(['lansia', 'petugas', 'verifier'])
            ->orderByRaw('CASE WHEN diverifikasi_at IS NULL THEN 0 ELSE 1 END')
            ->orderByDesc('tgl_periksa')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'lansia_page')
            ->withQueryString();

        return view('bidan.pemeriksaan.index', compact(
            'tab',
            'penimbanganPending',
            'evaluasiBalitas',
            'pemeriksaanIbuHamils',
            'pemeriksaanLansias'
        ));
    }

    public function create(Request $request)
    {
        $penimbanganId = $request->query('penimbangan_id');
        $penimbangan = null;
        $riwayatBalita = collect();

        if ($penimbanganId) {
            $penimbangan = PenimbanganBalita::with(['balita', 'kader', 'pemeriksaanBidan'])
                ->findOrFail($penimbanganId);

            if ($penimbangan->pemeriksaanBidan) {
                return redirect()->route('pemeriksaan-bidan.edit', $penimbangan->pemeriksaanBidan);
            }

            $riwayatBalita = PenimbanganBalita::with('pemeriksaanBidan')
                ->where('balita_id', $penimbangan->balita_id)
                ->orderByDesc('tgl_timbang')
                ->orderByDesc('id')
                ->take(6)
                ->get();
        }

        $daftarPending = PenimbanganBalita::with('balita')
            ->whereDoesntHave('pemeriksaanBidan')
            ->orderByDesc('tgl_timbang')
            ->get();

        return view('bidan.pemeriksaan.create', compact('penimbangan', 'riwayatBalita', 'daftarPending'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateEvaluasiBalita($request, true);
        $validated['bidan_id'] = auth()->id();
        $validated['rujukan_puskesmas'] = $request->boolean('rujukan_puskesmas');

        if (! $validated['rujukan_puskesmas']) {
            $validated['catatan_rujukan'] = null;
        }

        $pemeriksaan = PemeriksaanBidanBalita::create($validated);

        return redirect()
            ->route('pemeriksaan-bidan.show', $pemeriksaan)
            ->with('success', 'Evaluasi & catatan medis balita berhasil disimpan.');
    }

    public function show(PemeriksaanBidanBalita $pemeriksaanBidan)
    {
        $pemeriksaan = $pemeriksaanBidan->load(['penimbangan.balita.penimbangans.pemeriksaanBidan', 'penimbangan.kader', 'bidan']);

        return view('bidan.pemeriksaan.show', compact('pemeriksaan'));
    }

    public function edit(PemeriksaanBidanBalita $pemeriksaanBidan)
    {
        $pemeriksaan = $pemeriksaanBidan->load(['penimbangan.balita', 'penimbangan.kader']);
        $riwayatBalita = PenimbanganBalita::with('pemeriksaanBidan')
            ->where('balita_id', $pemeriksaan->penimbangan->balita_id)
            ->orderByDesc('tgl_timbang')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        return view('bidan.pemeriksaan.edit', compact('pemeriksaan', 'riwayatBalita'));
    }

    public function update(Request $request, PemeriksaanBidanBalita $pemeriksaanBidan)
    {
        $validated = $this->validateEvaluasiBalita($request, false);
        $validated['bidan_id'] = auth()->id();
        $validated['rujukan_puskesmas'] = $request->boolean('rujukan_puskesmas');

        if (! $validated['rujukan_puskesmas']) {
            $validated['catatan_rujukan'] = null;
        }

        $pemeriksaanBidan->update($validated);

        return redirect()
            ->route('pemeriksaan-bidan.show', $pemeriksaanBidan)
            ->with('success', 'Evaluasi & catatan medis balita berhasil diperbarui.');
    }

    public function destroy(PemeriksaanBidanBalita $pemeriksaanBidan)
    {
        $pemeriksaanBidan->delete();

        return redirect()
            ->route('pemeriksaan-bidan.index')
            ->with('success', 'Evaluasi balita berhasil dihapus.');
    }

    public function createIbuHamil(Request $request)
    {
        $ibuHamils = IbuHamil::orderBy('nama_ibu')->get();
        $selectedId = $request->query('ibu_hamil_id');

        return view('bidan.pemeriksaan.ibu-hamil-create', compact('ibuHamils', 'selectedId'));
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
            'status_risiko' => ['required', 'in:Normal,Perlu Pemantauan,Risiko / Rujuk'],
            'catatan_kesehatan' => ['nullable', 'string'],
            'saran_pemantauan' => ['nullable', 'string'],
            'rujukan_puskesmas' => ['nullable', 'boolean'],
            'catatan_rujukan' => ['nullable', 'string'],
        ]);

        $ibuHamil = IbuHamil::findOrFail($validated['ibu_hamil_id']);
        if (empty($validated['usia_kehamilan_minggu'])) {
            $validated['usia_kehamilan_minggu'] = $ibuHamil->hpht
                ? max(1, (int) floor(Carbon::parse($ibuHamil->hpht)->diffInDays(Carbon::parse($validated['tgl_periksa'])) / 7))
                : 12;
        }

        $rujukan = $request->boolean('rujukan_puskesmas');

        PemeriksaanIbuHamil::create([
            'ibu_hamil_id' => $validated['ibu_hamil_id'],
            'petugas_id' => auth()->id(),
            'tgl_periksa' => $validated['tgl_periksa'],
            'usia_kehamilan_minggu' => $validated['usia_kehamilan_minggu'],
            'berat_badan' => $validated['berat_badan'],
            'tinggi_badan' => $validated['tinggi_badan'],
            'tekanan_darah' => $validated['tekanan_darah'],
            'lila' => $validated['lila'],
            'tinggi_fundus_uteri' => $validated['tinggi_fundus_uteri'] ?? null,
            'tablet_tambah_darah' => $validated['tablet_tambah_darah'] ?? null,
            'dapat_pmt' => $validated['dapat_pmt'],
            'jenis_pmt' => $validated['dapat_pmt'] === 'Ya' ? ($validated['jenis_pmt'] ?? null) : null,
            'catatan_kesehatan' => $validated['catatan_kesehatan'] ?? null,
            'status_risiko' => $validated['status_risiko'],
            'saran_pemantauan' => $validated['saran_pemantauan'] ?? null,
            'rujukan_puskesmas' => $rujukan,
            'catatan_rujukan' => $rujukan ? ($validated['catatan_rujukan'] ?? null) : null,
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_at' => now(),
        ]);

        return redirect()
            ->route('pemeriksaan-bidan.index', ['tab' => 'ibu-hamil'])
            ->with('success', 'Pemeriksaan ANC ibu hamil oleh Bidan berhasil disimpan.');
    }

    public function createLansia(Request $request)
    {
        $lansias = Lansia::orderBy('nama_lansia')->get();
        $selectedId = $request->query('lansia_id');

        return view('bidan.pemeriksaan.lansia-create', compact('lansias', 'selectedId'));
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
            'status_risiko' => ['required', 'in:Normal,Perlu Pemantauan,Risiko / Rujuk'],
            'catatan_kesehatan' => ['nullable', 'string'],
            'saran_pemantauan' => ['nullable', 'string'],
            'rujukan_puskesmas' => ['nullable', 'boolean'],
            'catatan_rujukan' => ['nullable', 'string'],
        ]);

        $rujukan = $request->boolean('rujukan_puskesmas');

        PemeriksaanLansia::create([
            'lansia_id' => $validated['lansia_id'],
            'petugas_id' => auth()->id(),
            'tgl_periksa' => $validated['tgl_periksa'],
            'berat_badan' => $validated['berat_badan'],
            'tinggi_badan' => $validated['tinggi_badan'],
            'tekanan_darah' => $validated['tekanan_darah'],
            'lingkar_perut' => $validated['lingkar_perut'] ?? null,
            'gula_darah' => $validated['gula_darah'] ?? null,
            'kolesterol' => $validated['kolesterol'] ?? null,
            'asam_urat' => $validated['asam_urat'] ?? null,
            'dapat_pmt' => $validated['dapat_pmt'],
            'jenis_pmt' => $validated['dapat_pmt'] === 'Ya' ? ($validated['jenis_pmt'] ?? null) : null,
            'catatan_kesehatan' => $validated['catatan_kesehatan'] ?? null,
            'status_risiko' => $validated['status_risiko'],
            'saran_pemantauan' => $validated['saran_pemantauan'] ?? null,
            'rujukan_puskesmas' => $rujukan,
            'catatan_rujukan' => $rujukan ? ($validated['catatan_rujukan'] ?? null) : null,
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_at' => now(),
        ]);

        return redirect()
            ->route('pemeriksaan-bidan.index', ['tab' => 'lansia'])
            ->with('success', 'Pemeriksaan lansia oleh Bidan berhasil disimpan.');
    }

    public function editIbuHamil(PemeriksaanIbuHamil $pemeriksaan)
    {
        $pemeriksaan->load(['ibuHamil.pemeriksaans', 'petugas', 'verifier']);

        return view('bidan.pemeriksaan.ibu-hamil-edit', compact('pemeriksaan'));
    }

    public function verifyIbuHamil(Request $request, PemeriksaanIbuHamil $pemeriksaan)
    {
        $validated = $request->validate([
            'status_risiko' => ['required', 'in:Normal,Perlu Pemantauan,Risiko / Rujuk'],
            'catatan_kesehatan' => ['nullable', 'string'],
            'saran_pemantauan' => ['nullable', 'string'],
            'rujukan_puskesmas' => ['nullable', 'boolean'],
            'catatan_rujukan' => ['nullable', 'string'],
        ]);

        $rujukan = $request->boolean('rujukan_puskesmas');

        $pemeriksaan->update([
            'status_risiko' => $validated['status_risiko'],
            'catatan_kesehatan' => $validated['catatan_kesehatan'] ?? $pemeriksaan->catatan_kesehatan,
            'saran_pemantauan' => $validated['saran_pemantauan'] ?? null,
            'rujukan_puskesmas' => $rujukan,
            'catatan_rujukan' => $rujukan ? ($validated['catatan_rujukan'] ?? null) : null,
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_at' => now(),
        ]);

        return redirect()
            ->route('pemeriksaan-bidan.index', ['tab' => 'ibu-hamil'])
            ->with('success', 'Pemeriksaan ibu hamil berhasil diverifikasi & diberi tindak lanjut.');
    }

    public function editLansia(PemeriksaanLansia $pemeriksaan)
    {
        $pemeriksaan->load(['lansia.pemeriksaans', 'petugas', 'verifier']);

        return view('bidan.pemeriksaan.lansia-edit', compact('pemeriksaan'));
    }

    public function verifyLansia(Request $request, PemeriksaanLansia $pemeriksaan)
    {
        $validated = $request->validate([
            'status_risiko' => ['required', 'in:Normal,Perlu Pemantauan,Risiko / Rujuk'],
            'catatan_kesehatan' => ['nullable', 'string'],
            'saran_pemantauan' => ['nullable', 'string'],
            'rujukan_puskesmas' => ['nullable', 'boolean'],
            'catatan_rujukan' => ['nullable', 'string'],
        ]);

        $rujukan = $request->boolean('rujukan_puskesmas');

        $pemeriksaan->update([
            'status_risiko' => $validated['status_risiko'],
            'catatan_kesehatan' => $validated['catatan_kesehatan'] ?? $pemeriksaan->catatan_kesehatan,
            'saran_pemantauan' => $validated['saran_pemantauan'] ?? null,
            'rujukan_puskesmas' => $rujukan,
            'catatan_rujukan' => $rujukan ? ($validated['catatan_rujukan'] ?? null) : null,
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_at' => now(),
        ]);

        return redirect()
            ->route('pemeriksaan-bidan.index', ['tab' => 'lansia'])
            ->with('success', 'Pemeriksaan lansia berhasil diverifikasi & diberi tindak lanjut.');
    }

    public function sasaran(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('kategori', 'balita');

        $balitas = Balita::with('latestPenimbangan.pemeriksaanBidan')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('nama_balita', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%")
                    ->orWhere('nama_ibu', 'like', "%{$search}%");
            })
            ->orderBy('nama_balita')
            ->get();

        $ibuHamils = IbuHamil::with('latestPemeriksaan')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('nama_ibu', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            })
            ->orderBy('nama_ibu')
            ->get();

        $lansias = Lansia::with('latestPemeriksaan')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('nama_lansia', 'like', "%{$search}%")
                    ->orWhere('nik', 'like', "%{$search}%");
            })
            ->orderBy('nama_lansia')
            ->get();

        return view('bidan.sasaran.index', compact('balitas', 'ibuHamils', 'lansias', 'search', 'kategori'));
    }

    public function showBalita(Balita $balita)
    {
        $balita->load(['penimbangans.kader', 'penimbangans.pemeriksaanBidan.bidan']);
        $kronologis = $balita->penimbangans->sortBy('tgl_timbang')->values();

        return view('bidan.sasaran.balita-show', compact('balita', 'kronologis'));
    }

    public function rujukan()
    {
        $kasusBalita = PemeriksaanBidanBalita::with(['penimbangan.balita', 'bidan'])
            ->where(function ($q) {
                $q->where('rujukan_puskesmas', true)
                    ->orWhereIn('status_risiko', ['Perlu Pemantauan', 'Risiko / Rujuk']);
            })
            ->latest()
            ->get();

        $kasusIbuHamil = PemeriksaanIbuHamil::with(['ibuHamil', 'verifier'])
            ->where(function ($q) {
                $q->where('rujukan_puskesmas', true)
                    ->orWhereIn('status_risiko', ['Perlu Pemantauan', 'Risiko / Rujuk']);
            })
            ->orderByDesc('tgl_periksa')
            ->get();

        $kasusLansia = PemeriksaanLansia::with(['lansia', 'verifier'])
            ->where(function ($q) {
                $q->where('rujukan_puskesmas', true)
                    ->orWhereIn('status_risiko', ['Perlu Pemantauan', 'Risiko / Rujuk']);
            })
            ->orderByDesc('tgl_periksa')
            ->get();

        return view('bidan.rujukan.index', compact('kasusBalita', 'kasusIbuHamil', 'kasusLansia'));
    }

    public function jadwal()
    {
        $jadwals = JadwalPosyandu::with('bidanSinkron')
            ->orderByDesc('tgl_kegiatan')
            ->orderBy('jam_mulai')
            ->get();

        $ringkasanSasaran = [
            'Balita' => Balita::count(),
            'Ibu Hamil' => IbuHamil::count(),
            'Lansia' => Lansia::count(),
            'Semua' => Balita::count() + IbuHamil::count() + Lansia::count(),
        ];

        $prioritasBalita = PemeriksaanBidanBalita::whereIn('status_risiko', ['Perlu Pemantauan', 'Risiko / Rujuk'])->count();
        $prioritasIbu = PemeriksaanIbuHamil::whereIn('status_risiko', ['Perlu Pemantauan', 'Risiko / Rujuk'])->count();
        $prioritasLansia = PemeriksaanLansia::whereIn('status_risiko', ['Perlu Pemantauan', 'Risiko / Rujuk'])->count();

        return view('bidan.jadwal.index', compact(
            'jadwals',
            'ringkasanSasaran',
            'prioritasBalita',
            'prioritasIbu',
            'prioritasLansia'
        ));
    }

    public function sinkronJadwal(Request $request, JadwalPosyandu $jadwal)
    {
        $validated = $request->validate([
            'status_sinkron' => ['required', 'in:Menunggu Review,Tersinkronisasi,Perlu Penyesuaian'],
            'catatan_bidan' => ['nullable', 'string'],
        ]);

        $jadwal->update([
            'status_sinkron' => $validated['status_sinkron'],
            'catatan_bidan' => $validated['catatan_bidan'] ?? null,
            'disinkronkan_oleh' => auth()->id(),
            'disinkronkan_at' => now(),
        ]);

        return redirect()
            ->route('bidan.jadwal.index')
            ->with('success', 'Status sinkronisasi jadwal berhasil diperbarui.');
    }

    protected function validateEvaluasiBalita(Request $request, bool $requirePenimbangan): array
    {
        $rules = [
            'status_bb_u' => ['required', 'string', 'max:50'],
            'status_tb_u' => ['required', 'string', 'max:50'],
            'status_bb_tb' => ['required', 'string', 'max:50'],
            'status_risiko' => ['required', 'in:Normal,Perlu Pemantauan,Risiko / Rujuk'],
            'tindakan_bidan' => ['nullable', 'string'],
            'saran_pemantauan' => ['nullable', 'string'],
            'rujukan_puskesmas' => ['nullable', 'boolean'],
            'catatan_rujukan' => ['nullable', 'string'],
        ];

        if ($requirePenimbangan) {
            $rules['penimbangan_balita_id'] = ['required', 'exists:penimbangan_balita,id', 'unique:pemeriksaan_bidan_balita,penimbangan_balita_id'];
        }

        return $request->validate($rules);
    }
}
