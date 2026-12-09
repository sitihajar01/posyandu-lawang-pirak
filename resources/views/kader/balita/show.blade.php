@extends('layouts.kader')

@section('title', $balita->nama_balita . ' — Detail Balita')
@section('subtitle', 'Profil & Riwayat Balita')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-canopy-400">Detail Sasaran Balita</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white">{{ $balita->nama_balita }}</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">NIK: {{ $balita->nik }} &bull; Usia {{ $balita->umur_bulan }} Bulan</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('penimbangan-balita.create', ['balita_id' => $balita->id]) }}" class="px-4 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition">
                + Catat Penimbangan
            </a>
            <a href="{{ route('balita.edit', $balita) }}" class="px-4 py-2 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs sm:text-sm font-semibold transition">
                Edit Biodata
            </a>
            <a href="{{ route('balita.index') }}" class="px-4 py-2 rounded-xl bg-canopy-800 hover:bg-canopy-700 border border-canopy-700 text-xs sm:text-sm font-semibold text-canopy-100 transition">
                &larr; Daftar Balita
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-canopy-400 border-b border-canopy-700/70 pb-3">Biodata Sasaran</h2>
            <dl class="space-y-3 text-xs sm:text-sm">
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">No. Buku KIA</dt><dd class="font-semibold text-white">{{ $balita->no_buku_kia ?: '-' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">Tanggal Lahir</dt><dd class="font-semibold text-white">{{ $balita->tgl_lahir->translatedFormat('d F Y') }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">Jenis Kelamin</dt><dd class="font-semibold text-white">{{ $balita->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">BB / PB Lahir</dt><dd class="font-semibold text-white">{{ $balita->berat_lahir ? $balita->berat_lahir . ' kg' : '-' }} / {{ $balita->panjang_lahir ? $balita->panjang_lahir . ' cm' : '-' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">Nama Ibu</dt><dd class="font-semibold text-white">{{ $balita->nama_ibu }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">Nama Ayah</dt><dd class="font-semibold text-white">{{ $balita->nama_ayah ?: '-' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">Akun Warga</dt><dd class="font-semibold text-canopy-300">{{ $balita->user ? $balita->user->name : 'Belum ditautkan' }}</dd></div>
                <div class="pt-2 border-t border-canopy-700/70">
                    <dt class="text-canopy-200/75 mb-1">Alamat</dt>
                    <dd class="text-white leading-relaxed">{{ $balita->alamat }}</dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-8 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-canopy-700/70 pb-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-canopy-400">Riwayat Penimbangan &amp; Evaluasi Bidan</h2>
                <span class="text-xs text-canopy-200/75">{{ $balita->penimbangans->count() }} Kunjungan</span>
            </div>

            @if($balita->penimbangans->count() > 0)
                <div class="space-y-4">
                    @foreach($balita->penimbangans as $timbang)
                        <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700/80 p-4 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-sm font-bold text-white">{{ $timbang->tgl_timbang->translatedFormat('d F Y') }}</span>
                                    <span class="text-xs text-canopy-200/75 ml-2">Usia {{ $timbang->umur_bulan }} bulan</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    @if($timbang->pemeriksaanBidan)
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-canopy-500/20 text-canopy-200 border border-canopy-400/30">
                                            Evaluasi Bidan: {{ $timbang->pemeriksaanBidan->status_risiko }}
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/15 text-amber-200 border border-amber-400/30">
                                            Menunggu Evaluasi Bidan
                                        </span>
                                    @endif
                                    <a href="{{ route('penimbangan-balita.show', $timbang) }}" class="text-xs font-semibold text-canopy-400 hover:underline">Detail &rarr;</a>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                                <div class="bg-canopy-900/70 rounded-xl p-2.5"><span class="text-canopy-200/70 block">Berat Badan</span><strong class="text-white text-sm">{{ $timbang->berat_badan }} kg</strong></div>
                                <div class="bg-canopy-900/70 rounded-xl p-2.5"><span class="text-canopy-200/70 block">Tinggi Badan</span><strong class="text-white text-sm">{{ $timbang->tinggi_badan }} cm</strong></div>
                                <div class="bg-canopy-900/70 rounded-xl p-2.5"><span class="text-canopy-200/70 block">Lingkar Kepala</span><strong class="text-white text-sm">{{ $timbang->lingkar_kepala }} cm</strong></div>
                                <div class="bg-canopy-900/70 rounded-xl p-2.5"><span class="text-canopy-200/70 block">PMT / Vit A</span><strong class="text-white text-sm">{{ $timbang->dapat_pmt === 'Ya' ? ($timbang->jenis_pmt ?: 'PMT') : 'Tidak' }} / {{ $timbang->vitamin_a ?: '-' }}</strong></div>
                            </div>

                            @if($timbang->pemeriksaanBidan)
                                <div class="rounded-xl bg-canopy-900/90 border border-canopy-700/70 p-3 text-xs space-y-1">
                                    <p class="font-semibold text-canopy-300">
                                        Status Gizi: BB/U ({{ $timbang->pemeriksaanBidan->status_bb_u }}) &bull; TB/U ({{ $timbang->pemeriksaanBidan->status_tb_u }}) &bull; BB/TB ({{ $timbang->pemeriksaanBidan->status_bb_tb }})
                                    </p>
                                    @if($timbang->pemeriksaanBidan->tindakan_bidan)
                                        <p class="text-canopy-100/90">Catatan Bidan: {{ $timbang->pemeriksaanBidan->tindakan_bidan }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-canopy-200/75">Belum ada catatan penimbangan untuk balita ini.</p>
            @endif
        </div>
    </div>
@endsection
