<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\PenimbanganBalita;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenimbanganBalitaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'semua');

        $penimbangans = PenimbanganBalita::with(['balita', 'kader', 'pemeriksaanBidan.bidan'])
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('balita', function ($q) use ($search) {
                    $q->where('nama_balita', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->when($status === 'belum', fn ($q) => $q->whereDoesntHave('pemeriksaanBidan'))
            ->when($status === 'sudah', fn ($q) => $q->whereHas('pemeriksaanBidan'))
            ->orderByDesc('tgl_timbang')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $totalMenunggu = PenimbanganBalita::whereDoesntHave('pemeriksaanBidan')->count();

        return view('kader.penimbangan.index', compact('penimbangans', 'search', 'status', 'totalMenunggu'));
    }

    public function create(Request $request)
    {
        $balitas = Balita::orderBy('nama_balita')->get();
        $selectedBalitaId = $request->query('balita_id');

        return view('kader.penimbangan.create', compact('balitas', 'selectedBalitaId'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePenimbangan($request);

        $balita = Balita::findOrFail($validated['balita_id']);
        $validated['umur_bulan'] = $validated['umur_bulan']
            ?? Carbon::parse($balita->tgl_lahir)->diffInMonths(Carbon::parse($validated['tgl_timbang']));
        $validated['kader_id'] = auth()->id();

        if ($validated['dapat_pmt'] === 'Tidak') {
            $validated['jenis_pmt'] = null;
        }

        $penimbangan = PenimbanganBalita::create($validated);

        return redirect()
            ->route('penimbangan-balita.show', $penimbangan)
            ->with('success', 'Data penimbangan berhasil dicatat dan diteruskan ke antrean tinjauan Bidan.');
    }

    public function show(PenimbanganBalita $penimbanganBalitum)
    {
        $penimbangan = $penimbanganBalitum->load(['balita', 'kader', 'pemeriksaanBidan.bidan']);

        $penimbanganSebelumnya = PenimbanganBalita::where('balita_id', $penimbangan->balita_id)
            ->where(function ($q) use ($penimbangan) {
                $q->whereDate('tgl_timbang', '<', $penimbangan->tgl_timbang)
                    ->orWhere(function ($q2) use ($penimbangan) {
                        $q2->whereDate('tgl_timbang', $penimbangan->tgl_timbang)
                            ->where('id', '<', $penimbangan->id);
                    });
            })
            ->orderByDesc('tgl_timbang')
            ->orderByDesc('id')
            ->first();

        return view('kader.penimbangan.show', compact('penimbangan', 'penimbanganSebelumnya'));
    }

    public function edit(PenimbanganBalita $penimbanganBalitum)
    {
        $penimbangan = $penimbanganBalitum;
        $balitas = Balita::orderBy('nama_balita')->get();

        return view('kader.penimbangan.edit', compact('penimbangan', 'balitas'));
    }

    public function update(Request $request, PenimbanganBalita $penimbanganBalitum)
    {
        $validated = $this->validatePenimbangan($request);
        $balita = Balita::findOrFail($validated['balita_id']);
        $validated['umur_bulan'] = $validated['umur_bulan']
            ?? Carbon::parse($balita->tgl_lahir)->diffInMonths(Carbon::parse($validated['tgl_timbang']));

        if ($validated['dapat_pmt'] === 'Tidak') {
            $validated['jenis_pmt'] = null;
        }

        $penimbanganBalitum->update($validated);

        return redirect()
            ->route('penimbangan-balita.show', $penimbanganBalitum)
            ->with('success', 'Data penimbangan berhasil diperbarui.');
    }

    public function destroy(PenimbanganBalita $penimbanganBalitum)
    {
        $penimbanganBalitum->delete();

        return redirect()
            ->route('penimbangan-balita.index')
            ->with('success', 'Data penimbangan berhasil dihapus.');
    }

    protected function validatePenimbangan(Request $request): array
    {
        return $request->validate([
            'balita_id' => ['required', 'exists:balita,id'],
            'tgl_timbang' => ['required', 'date', 'before_or_equal:today'],
            'umur_bulan' => ['nullable', 'integer', 'min:0', 'max:72'],
            'berat_badan' => ['required', 'numeric', 'min:1', 'max:50'],
            'tinggi_badan' => ['required', 'numeric', 'min:30', 'max:150'],
            'lingkar_kepala' => ['required', 'numeric', 'min:20', 'max:70'],
            'lingkar_lengan_atas' => ['nullable', 'numeric', 'min:5', 'max:35'],
            'asi_eksklusif' => ['nullable', 'in:Ya,Tidak'],
            'vitamin_a' => ['nullable', 'string', 'max:50'],
            'imunisasi_diberikan' => ['nullable', 'string', 'max:255'],
            'dapat_pmt' => ['required', 'in:Ya,Tidak'],
            'jenis_pmt' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
