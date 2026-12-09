@extends('layouts.bidan')

@section('title', 'Detail Evaluasi Balita — Bidan')
@section('subtitle', 'Hasil Evaluasi & Rujukan Balita')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-canopy-400">Evaluasi Klinis Balita</span>
            <h1 class="text-2xl font-bold text-white">{{ $pemeriksaan->penimbangan->balita->nama_balita ?? '-' }}</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Tanggal Timbang: {{ $pemeriksaan->penimbangan->tgl_timbang->translatedFormat('d F Y') }}</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('pemeriksaan-bidan.edit', $pemeriksaan) }}" class="px-4 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition">Edit Evaluasi</a>
            <a href="{{ route('pemeriksaan-bidan.index') }}" class="px-4 py-2 rounded-xl bg-canopy-800 border border-canopy-700 text-xs sm:text-sm font-semibold text-canopy-100">Kembali</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-canopy-400 border-b border-canopy-700/70 pb-3">Pengukuran Kader</h2>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block">Berat Badan</span><strong class="text-white text-lg">{{ $pemeriksaan->penimbangan->berat_badan }} kg</strong></div>
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block">Tinggi Badan</span><strong class="text-white text-lg">{{ $pemeriksaan->penimbangan->tinggi_badan }} cm</strong></div>
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block">Lingkar Kepala</span><strong class="text-white">{{ $pemeriksaan->penimbangan->lingkar_kepala }} cm</strong></div>
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block">Usia</span><strong class="text-white">{{ $pemeriksaan->penimbangan->umur_bulan }} bulan</strong></div>
            </div>
        </div>

        <div class="lg:col-span-7 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-canopy-700/70 pb-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-canopy-400">Evaluasi Medis Bidan</h2>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $pemeriksaan->status_risiko === 'Normal' ? 'bg-canopy-500/20 text-canopy-200' : 'bg-rose-500/20 text-rose-200' }}">
                    {{ $pemeriksaan->status_risiko }}
                </span>
            </div>
            <div class="grid grid-cols-3 gap-3 text-xs">
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block">BB / U</span><strong class="text-white">{{ $pemeriksaan->status_bb_u }}</strong></div>
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block">TB / U</span><strong class="text-white">{{ $pemeriksaan->status_tb_u }}</strong></div>
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block">BB / TB</span><strong class="text-white">{{ $pemeriksaan->status_bb_tb }}</strong></div>
            </div>
            <div class="bg-canopy-950/65 rounded-xl p-4 text-xs sm:text-sm space-y-1">
                <span class="text-xs font-bold text-canopy-400 block">Catatan Medis &amp; Tindakan</span>
                <p class="text-canopy-100">{{ $pemeriksaan->tindakan_bidan ?: '-' }}</p>
            </div>
            @if($pemeriksaan->saran_pemantauan)
                <div class="bg-canopy-950/65 rounded-xl p-4 text-xs sm:text-sm space-y-1">
                    <span class="text-xs font-bold text-canopy-400 block">Saran Pemantauan</span>
                    <p class="text-canopy-100">{{ $pemeriksaan->saran_pemantauan }}</p>
                </div>
            @endif
            @if($pemeriksaan->rujukan_puskesmas)
                <div class="bg-rose-950/70 border border-rose-500/40 rounded-xl p-4 text-xs sm:text-sm space-y-1">
                    <span class="text-xs font-bold text-rose-200 block">Rujukan Puskesmas</span>
                    <p class="text-rose-100">{{ $pemeriksaan->catatan_rujukan ?: 'Dirujuk ke Puskesmas untuk pemeriksaan lanjutan.' }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection
