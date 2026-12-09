@extends('layouts.kader')

@section('title', 'Detail Penimbangan — Kader Posyandu')
@section('subtitle', 'Rincian Penimbangan & Status Bidan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-canopy-400">Detail Pengukuran Rutin</span>
            <h1 class="text-2xl font-bold text-white">{{ $penimbangan->balita->nama_balita ?? 'Balita' }}</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Tanggal Timbang: {{ $penimbangan->tgl_timbang->translatedFormat('d F Y') }} &bull; Usia {{ $penimbangan->umur_bulan }} Bulan</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('penimbangan-balita.edit', $penimbangan) }}" class="px-4 py-2 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs sm:text-sm font-semibold transition">
                Edit Penimbangan
            </a>
            <a href="{{ route('penimbangan-balita.index') }}" class="px-4 py-2 rounded-xl bg-canopy-800 hover:bg-canopy-700 border border-canopy-700 text-xs sm:text-sm font-semibold text-canopy-100 transition">
                &larr; Daftar Penimbangan
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-6 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-canopy-400 border-b border-canopy-700/70 pb-3">Hasil Pengukuran Kader</h2>
            <div class="grid grid-cols-2 gap-3 text-xs sm:text-sm">
                <div class="rounded-xl bg-canopy-950/65 p-3.5"><span class="text-canopy-200/70 block text-xs">Berat Badan</span><strong class="text-white text-lg">{{ $penimbangan->berat_badan }} kg</strong>
                    @if($penimbanganSebelumnya)
                        @php $deltaBb = round($penimbangan->berat_badan - $penimbanganSebelumnya->berat_badan, 2); @endphp
                        <span class="block text-[11px] mt-1 {{ $deltaBb > 0 ? 'text-canopy-400' : 'text-amber-300' }}">
                            {{ $deltaBb > 0 ? '+' . $deltaBb : $deltaBb }} kg dari {{ $penimbanganSebelumnya->tgl_timbang->translatedFormat('d M') }}
                        </span>
                    @endif
                </div>
                <div class="rounded-xl bg-canopy-950/65 p-3.5"><span class="text-canopy-200/70 block text-xs">Tinggi Badan</span><strong class="text-white text-lg">{{ $penimbangan->tinggi_badan }} cm</strong></div>
                <div class="rounded-xl bg-canopy-950/65 p-3.5"><span class="text-canopy-200/70 block text-xs">Lingkar Kepala</span><strong class="text-white text-base">{{ $penimbangan->lingkar_kepala }} cm</strong></div>
                <div class="rounded-xl bg-canopy-950/65 p-3.5"><span class="text-canopy-200/70 block text-xs">LILA</span><strong class="text-white text-base">{{ $penimbangan->lingkar_lengan_atas ? $penimbangan->lingkar_lengan_atas . ' cm' : '-' }}</strong></div>
            </div>
            <dl class="space-y-2 text-xs sm:text-sm pt-2 border-t border-canopy-700/70">
                <div class="flex justify-between"><dt class="text-canopy-200/75">ASI Eksklusif</dt><dd class="font-semibold text-white">{{ $penimbangan->asi_eksklusif ?: '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-canopy-200/75">Vitamin A</dt><dd class="font-semibold text-white">{{ $penimbangan->vitamin_a ?: '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-canopy-200/75">Imunisasi</dt><dd class="font-semibold text-white">{{ $penimbangan->imunisasi_diberikan ?: '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-canopy-200/75">PMT</dt><dd class="font-semibold text-white">{{ $penimbangan->dapat_pmt === 'Ya' ? ($penimbangan->jenis_pmt ?: 'Ya') : 'Tidak' }}</dd></div>
                <div class="flex justify-between"><dt class="text-canopy-200/75">Dicatat oleh</dt><dd class="font-semibold text-canopy-300">{{ $penimbangan->kader->name ?? 'Kader' }}</dd></div>
            </dl>
        </div>

        <div class="lg:col-span-6 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-canopy-400 border-b border-canopy-700/70 pb-3">Hasil Evaluasi Bidan</h2>
            @if($penimbangan->pemeriksaanBidan)
                @php $eval = $penimbangan->pemeriksaanBidan; @endphp
                <div class="space-y-3 text-xs sm:text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-canopy-200/75">Status Risiko</span>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-canopy-500/20 text-canopy-200 border border-canopy-400/30">{{ $eval->status_risiko }}</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2.5 text-xs">
                        <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block">BB / U</span><strong class="text-white">{{ $eval->status_bb_u }}</strong></div>
                        <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block">TB / U</span><strong class="text-white">{{ $eval->status_tb_u }}</strong></div>
                        <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block">BB / TB</span><strong class="text-white">{{ $eval->status_bb_tb }}</strong></div>
                    </div>
                    <div class="bg-canopy-950/65 rounded-xl p-3.5 space-y-1">
                        <span class="text-xs font-semibold text-canopy-400 block">Catatan Medis / Tindakan Bidan</span>
                        <p class="text-canopy-100 leading-relaxed">{{ $eval->tindakan_bidan ?: 'Tidak ada catatan khusus.' }}</p>
                    </div>
                    @if($eval->saran_pemantauan)
                        <div class="bg-canopy-950/65 rounded-xl p-3.5 space-y-1">
                            <span class="text-xs font-semibold text-canopy-400 block">Saran Pemantauan</span>
                            <p class="text-canopy-100 leading-relaxed">{{ $eval->saran_pemantauan }}</p>
                        </div>
                    @endif
                    @if($eval->rujukan_puskesmas)
                        <div class="bg-rose-950/70 border border-rose-500/40 rounded-xl p-3.5 space-y-1">
                            <span class="text-xs font-bold text-rose-200 block">Rekomendasi Rujukan Puskesmas</span>
                            <p class="text-rose-100">{{ $eval->catatan_rujukan ?: 'Perlu tindak lanjut rujukan ke Puskesmas.' }}</p>
                        </div>
                    @endif
                    <p class="text-xs text-canopy-200/70">Dievaluasi oleh: <strong class="text-white">{{ $eval->bidan->name ?? 'Bidan' }}</strong></p>
                </div>
            @else
                <div class="rounded-2xl bg-canopy-950/60 border border-dashed border-canopy-700 p-6 text-center space-y-2">
                    <p class="font-bold text-amber-200">Menunggu Evaluasi Bidan</p>
                    <p class="text-xs text-canopy-200/75">Data penimbangan ini sudah masuk antrean tinjauan Bidan untuk penentuan status gizi dan tindak lanjut.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
