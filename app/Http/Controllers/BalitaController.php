<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BalitaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $balitas = Balita::with(['user', 'latestPenimbangan.pemeriksaanBidan'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_balita', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('no_buku_kia', 'like', "%{$search}%")
                        ->orWhere('nama_ibu', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_balita')
            ->paginate(12)
            ->withQueryString();

        return view('kader.balita.index', compact('balitas', 'search'));
    }

    public function create()
    {
        $wargaUsers = User::where('role', 'masyarakat')->orderBy('name')->get();

        return view('kader.balita.create', compact('wargaUsers'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateBalita($request);

        $balita = Balita::create($validated);

        return redirect()
            ->route('balita.show', $balita)
            ->with('success', 'Data balita berhasil ditambahkan.');
    }

    public function show(Balita $balitum)
    {
        $balita = $balitum->load([
            'user',
            'penimbangans.kader',
            'penimbangans.pemeriksaanBidan.bidan',
        ]);

        return view('kader.balita.show', compact('balita'));
    }

    public function edit(Balita $balitum)
    {
        $balita = $balitum;
        $wargaUsers = User::where('role', 'masyarakat')->orderBy('name')->get();

        return view('kader.balita.edit', compact('balita', 'wargaUsers'));
    }

    public function update(Request $request, Balita $balitum)
    {
        $validated = $this->validateBalita($request, $balitum->id);

        $balitum->update($validated);

        return redirect()
            ->route('balita.show', $balitum)
            ->with('success', 'Data balita berhasil diperbarui.');
    }

    public function destroy(Balita $balitum)
    {
        $balitum->delete();

        return redirect()
            ->route('balita.index')
            ->with('success', 'Data balita berhasil dihapus.');
    }

    protected function validateBalita(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('balita', 'nik')->ignore($ignoreId),
            ],
            'no_buku_kia' => ['nullable', 'string', 'max:50'],
            'nama_balita' => ['required', 'string', 'max:255'],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'berat_lahir' => ['nullable', 'numeric', 'min:0.5', 'max:10'],
            'panjang_lahir' => ['nullable', 'numeric', 'min:20', 'max:80'],
            'nama_ibu' => ['required', 'string', 'max:255'],
            'nama_ayah' => ['nullable', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
        ]);
    }
}
