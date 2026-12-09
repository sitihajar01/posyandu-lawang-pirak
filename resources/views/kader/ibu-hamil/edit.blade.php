@extends('layouts.kader')

@section('title', 'Edit Ibu Hamil — Kader Posyandu')
@section('subtitle', 'Perbarui Biodata Ibu Hamil')

@section('content')
    <div class="flex items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Edit Data Ibu Hamil</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Perbarui biodata {{ $ibuHamil->nama_ibu }}.</p>
        </div>
        <a href="{{ route('ibu-hamil.show', $ibuHamil) }}" class="px-4 py-2 rounded-xl bg-canopy-800 hover:bg-canopy-700 border border-canopy-700 text-xs font-semibold text-canopy-100 transition">
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 sm:p-8 shadow-xl">
        <form action="{{ route('ibu-hamil.update', $ibuHamil) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            @include('kader.ibu-hamil._form', ['ibuHamil' => $ibuHamil])
            <div class="pt-4 border-t border-canopy-700/70 flex justify-end gap-3">
                <a href="{{ route('ibu-hamil.show', $ibuHamil) }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/60 hover:bg-canopy-700 border border-canopy-700 text-xs sm:text-sm font-medium text-canopy-200 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
