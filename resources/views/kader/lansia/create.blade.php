@extends('layouts.kader')

@section('title', 'Tambah Lansia — Kader Posyandu')
@section('subtitle', 'Registrasi Sasaran Lansia')

@section('content')
    <div class="flex items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Tambah Data Lansia</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Lengkapi biodata warga lansia dan tautkan dengan akun keluarga bila ada.</p>
        </div>
        <a href="{{ route('lansia.index') }}" class="px-4 py-2 rounded-xl bg-canopy-800 hover:bg-canopy-700 border border-canopy-700 text-xs font-semibold text-canopy-100 transition">
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 sm:p-8 shadow-xl">
        <form action="{{ route('lansia.store') }}" method="POST" class="space-y-6">
            @csrf
            @include('kader.lansia._form', ['lansia' => null])
            <div class="pt-4 border-t border-canopy-700/70 flex justify-end gap-3">
                <a href="{{ route('lansia.index') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/60 hover:bg-canopy-700 border border-canopy-700 text-xs sm:text-sm font-medium text-canopy-200 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition cursor-pointer">Simpan Data Lansia</button>
            </div>
        </form>
    </div>
@endsection
