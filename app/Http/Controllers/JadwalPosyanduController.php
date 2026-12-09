<?php

namespace App\Http\Controllers;

use App\Models\JadwalPosyandu;
use Illuminate\Http\Request;

class JadwalPosyanduController extends Controller
{
    public function index()
    {
        $jadwals = JadwalPosyandu::orderBy('tgl_kegiatan', 'desc')
            ->orderBy('jam_mulai', 'asc')
            ->get();

        return view('kader.jadwal.index', compact('jadwals'));
    }

    public function create()
    {
        return view('kader.jadwal.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_kegiatan' => ['required', 'string', 'max:255'],
            'sasaran' => ['required', 'in:Balita,Ibu Hamil,Lansia,Semua'],
            'tgl_kegiatan' => ['required', 'date'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'lokasi' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        JadwalPosyandu::create($validated);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal Posyandu berhasil ditambahkan.');
    }

    public function edit(JadwalPosyandu $jadwal)
    {
        return view('kader.jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, JadwalPosyandu $jadwal)
    {
        $validated = $request->validate([
            'judul_kegiatan' => ['required', 'string', 'max:255'],
            'sasaran' => ['required', 'in:Balita,Ibu Hamil,Lansia,Semua'],
            'tgl_kegiatan' => ['required', 'date'],
            'jam_mulai' => ['nullable', 'date_format:H:i'],
            'lokasi' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $jadwal->update($validated);

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal Posyandu berhasil diperbarui.');
    }

    public function destroy(JadwalPosyandu $jadwal)
    {
        $jadwal->delete();

        return redirect()
            ->route('jadwal.index')
            ->with('success', 'Jadwal Posyandu berhasil dihapus.');
    }
}