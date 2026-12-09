<?php

namespace App\Http\Controllers;

use App\Models\Lansia;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LansiaController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $lansias = Lansia::with(['user', 'latestPemeriksaan'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lansia', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama_lansia')
            ->paginate(12)
            ->withQueryString();

        return view('kader.lansia.index', compact('lansias', 'search'));
    }

    public function create()
    {
        $wargaUsers = User::where('role', 'masyarakat')->orderBy('name')->get();

        return view('kader.lansia.create', compact('wargaUsers'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateLansia($request);

        $lansium = Lansia::create($validated);

        return redirect()
            ->route('lansia.show', $lansium)
            ->with('success', 'Data lansia berhasil ditambahkan.');
    }

    public function show(Lansia $lansium)
    {
        $lansia = $lansium->load([
            'user',
            'pemeriksaans.petugas',
            'pemeriksaans.verifier',
        ]);

        return view('kader.lansia.show', compact('lansia'));
    }

    public function edit(Lansia $lansium)
    {
        $lansia = $lansium;
        $wargaUsers = User::where('role', 'masyarakat')->orderBy('name')->get();

        return view('kader.lansia.edit', compact('lansia', 'wargaUsers'));
    }

    public function update(Request $request, Lansia $lansium)
    {
        $validated = $this->validateLansia($request, $lansium->id);

        $lansium->update($validated);

        return redirect()
            ->route('lansia.show', $lansium)
            ->with('success', 'Data lansia berhasil diperbarui.');
    }

    public function destroy(Lansia $lansium)
    {
        $lansium->delete();

        return redirect()
            ->route('lansia.index')
            ->with('success', 'Data lansia berhasil dihapus.');
    }

    protected function validateLansia(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('lansia', 'nik')->ignore($ignoreId),
            ],
            'nama_lansia' => ['required', 'string', 'max:255'],
            'tgl_lahir' => ['required', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'golongan_darah' => ['nullable', 'in:A,B,AB,O,-'],
            'alamat' => ['required', 'string'],
        ]);
    }
}
