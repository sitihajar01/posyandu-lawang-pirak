@extends('layouts.kader')

@section('title', 'Edit Penimbangan Balita — Kader Posyandu')
@section('subtitle', 'Perbarui Pengukuran Balita')

@section('content')
    <div class="flex items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Edit Data Penimbangan</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Perbarui hasil penimbangan {{ $penimbangan->balita->nama_balita ?? '' }}.</p>
        </div>
        <a href="{{ route('penimbangan-balita.show', $penimbangan) }}" class="px-4 py-2 rounded-xl bg-canopy-800 hover:bg-canopy-700 border border-canopy-700 text-xs font-semibold text-canopy-100 transition">
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 sm:p-8 shadow-xl">
        <form action="{{ route('penimbangan-balita.update', $penimbangan) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            @include('kader.penimbangan._form', ['penimbangan' => $penimbangan])
            <div class="pt-4 border-t border-canopy-700/70 flex justify-end gap-3">
                <a href="{{ route('penimbangan-balita.show', $penimbangan) }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/60 hover:bg-canopy-700 border border-canopy-700 text-xs sm:text-sm font-medium text-canopy-200 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
