<?php

namespace App\Http\Controllers;

use App\Models\IbuHamil;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IbuHamilController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $ibuHamils = IbuHamil::with(['user', 'latestPemeriksaan'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_ibu', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('no_buku_kia', 'like', "%{$search}%")
                        ->orWhere('nama_suami', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_ibu')
            ->paginate(12)
            ->withQueryString();

        return view('kader.ibu-hamil.index', compact('ibuHamils', 'search'));
    }

    public function create()
    {
        $wargaUsers = User::where('role', 'masyarakat')->orderBy('name')->get();

        return view('kader.ibu-hamil.create', compact('wargaUsers'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateIbuHamil($request);

        if (! empty($validated['hpht']) && empty($validated['hpl'])) {
            $validated['hpl'] = Carbon::parse($validated['hpht'])->addDays(280)->toDateString();
        }

        $ibuHamil = IbuHamil::create($validated);

        return redirect()
            ->route('ibu-hamil.show', $ibuHamil)
            ->with('success', 'Data ibu hamil berhasil ditambahkan.');
    }

    public function show(IbuHamil $ibuHamil)
    {
        $ibuHamil->load([
            'user',
            'pemeriksaans.petugas',
            'pemeriksaans.verifier',
        ]);

        return view('kader.ibu-hamil.show', compact('ibuHamil'));
    }

    public function edit(IbuHamil $ibuHamil)
    {
        $wargaUsers = User::where('role', 'masyarakat')->orderBy('name')->get();

        return view('kader.ibu-hamil.edit', compact('ibuHamil', 'wargaUsers'));
    }

    public function update(Request $request, IbuHamil $ibuHamil)
    {
        $validated = $this->validateIbuHamil($request, $ibuHamil->id);

        if (! empty($validated['hpht']) && empty($validated['hpl'])) {
            $validated['hpl'] = Carbon::parse($validated['hpht'])->addDays(280)->toDateString();
        }

        $ibuHamil->update($validated);

        return redirect()
            ->route('ibu-hamil.show', $ibuHamil)
            ->with('success', 'Data ibu hamil berhasil diperbarui.');
    }

    public function destroy(IbuHamil $ibuHamil)
    {
        $ibuHamil->delete();

        return redirect()
            ->route('ibu-hamil.index')
            ->with('success', 'Data ibu hamil berhasil dihapus.');
    }

    protected function validateIbuHamil(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('ibu_hamil', 'nik')->ignore($ignoreId),
            ],
            'no_buku_kia' => ['nullable', 'string', 'max:50'],
            'nama_ibu' => ['required', 'string', 'max:255'],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
            'nama_suami' => ['nullable', 'string', 'max:255'],
            'hpht' => ['nullable', 'date', 'before_or_equal:today'],
            'hpl' => ['nullable', 'date'],
            'golongan_darah' => ['nullable', 'in:A,B,AB,O,-'],
            'alamat' => ['required', 'string'],
        ]);
    }
}
