@extends('layouts.bidan')

@section('title', 'Kasus Prioritas & Rujukan Puskesmas — Bidan')
@section('subtitle', 'Tindak Lanjut & Rujukan Kesehatan')

@section('content')
    <section class="flex flex-wrap items-end justify-between gap-4 border-b border-canopy-700/80 pb-5">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-rose-300">Tindak Lanjut Klinis</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white print-text-dark">Daftar Kasus Pemantauan &amp; Rujukan Puskesmas</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80 print-text-dark">Rekap sasaran Balita, Ibu Hamil, dan Lansia yang membutuhkan pemantauan khusus atau rujukan ke Puskesmas.</p>
        </div>
        <button type="button" onclick="window.print()" class="no-print px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition cursor-pointer">
            Cetak Daftar Rujukan
        </button>
    </section>

    <section class="print-card rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
        <h2 class="text-base font-bold text-white print-text-dark">Balita Perlu Pemantauan / Rujukan ({{ $kasusBalita->count() }})</h2>
        @forelse($kasusBalita as $k)
            <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700/80 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="space-y-1 text-xs sm:text-sm">
                    <div class="flex flex-wrap items-center gap-2">
                        <strong class="text-white print-text-dark">{{ $k->penimbangan->balita->nama_balita ?? '-' }}</strong>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-500/20 text-rose-200 print-text-dark">{{ $k->status_risiko }}</span>
                        @if($k->rujukan_puskesmas)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-500/20 text-amber-200 print-text-dark">Rujuk Puskesmas</span>
                        @endif
                    </div>
                    <p class="text-xs text-canopy-200/80 print-text-dark">Gizi: {{ $k->status_bb_tb }} &bull; Catatan: {{ $k->tindakan_bidan ?: '-' }}</p>
                    @if($k->catatan_rujukan)
                        <p class="text-xs text-rose-300 font-semibold print-text-dark">Rujukan: {{ $k->catatan_rujukan }}</p>
                    @endif
                </div>
                <a href="{{ route('pemeriksaan-bidan.edit', $k) }}" class="no-print px-3.5 py-1.5 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs font-semibold transition shrink-0">
                    Perbarui
                </a>
            </div>
        @empty
            <p class="text-xs text-canopy-200/75 print-text-dark">Tidak ada kasus balita yang memerlukan pemantauan/rujukan.</p>
        @endforelse
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="print-card rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-3">
            <h2 class="text-base font-bold text-white print-text-dark">Ibu Hamil ({{ $kasusIbuHamil->count() }})</h2>
            @forelse($kasusIbuHamil as $ih)
                <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700/80 p-4 space-y-1 text-xs">
                    <div class="flex justify-between gap-2">
                        <strong class="text-white print-text-dark text-sm">{{ $ih->ibuHamil->nama_ibu ?? '-' }}</strong>
                        <span class="font-bold text-rose-200 print-text-dark">{{ $ih->status_risiko }}</span>
                    </div>
                    <p class="text-canopy-200/80 print-text-dark">TD {{ $ih->tekanan_darah }} &bull; LILA {{ $ih->lila }} cm</p>
                    <p class="text-canopy-100 print-text-dark">{{ $ih->catatan_rujukan ?: $ih->saran_pemantauan ?: $ih->catatan_kesehatan }}</p>
                </div>
            @empty
                <p class="text-xs text-canopy-200/75 print-text-dark">Tidak ada kasus ibu hamil perlu pemantauan/rujukan.</p>
            @endforelse
        </section>

        <section class="print-card rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-3">
            <h2 class="text-base font-bold text-white print-text-dark">Lansia ({{ $kasusLansia->count() }})</h2>
            @forelse($kasusLansia as $ln)
                <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700/80 p-4 space-y-1 text-xs">
                    <div class="flex justify-between gap-2">
                        <strong class="text-white print-text-dark text-sm">{{ $ln->lansia->nama_lansia ?? '-' }}</strong>
                        <span class="font-bold text-rose-200 print-text-dark">{{ $ln->status_risiko }}</span>
                    </div>
                    <p class="text-canopy-200/80 print-text-dark">TD {{ $ln->tekanan_darah }} &bull; GD {{ $ln->gula_darah ?? '-' }}</p>
                    <p class="text-canopy-100 print-text-dark">{{ $ln->catatan_rujukan ?: $ln->saran_pemantauan ?: $ln->catatan_kesehatan }}</p>
                </div>
            @empty
                <p class="text-xs text-canopy-200/75 print-text-dark">Tidak ada kasus lansia perlu pemantauan/rujukan.</p>
            @endforelse
        </section>
    </div>
@endsection
