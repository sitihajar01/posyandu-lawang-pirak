@extends('layouts.kader')

@section('title', $lansia->nama_lansia . ' — Detail Lansia')
@section('subtitle', 'Profil & Riwayat Lansia')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-canopy-400">Detail Sasaran Lansia</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white">{{ $lansia->nama_lansia }}</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">NIK: {{ $lansia->nik }} &bull; Usia {{ $lansia->umur_tahun }} Tahun</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('pelayanan-rutin.lansia.create', ['lansia_id' => $lansia->id]) }}" class="px-4 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition">
                + Catat Pemeriksaan Rutin
            </a>
            <a href="{{ route('lansia.edit', $lansia) }}" class="px-4 py-2 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs sm:text-sm font-semibold transition">
                Edit Biodata
            </a>
            <a href="{{ route('lansia.index') }}" class="px-4 py-2 rounded-xl bg-canopy-800 hover:bg-canopy-700 border border-canopy-700 text-xs sm:text-sm font-semibold text-canopy-100 transition">
                &larr; Daftar Lansia
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <h2 class="text-sm font-bold uppercase tracking-wider text-canopy-400 border-b border-canopy-700/70 pb-3">Biodata Sasaran</h2>
            <dl class="space-y-3 text-xs sm:text-sm">
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">Tanggal Lahir</dt><dd class="font-semibold text-white">{{ $lansia->tgl_lahir->translatedFormat('d F Y') }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">Jenis Kelamin</dt><dd class="font-semibold text-white">{{ $lansia->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">Gol. Darah</dt><dd class="font-semibold text-white">{{ $lansia->golongan_darah ?: '-' }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-canopy-200/75">Akun Warga</dt><dd class="font-semibold text-canopy-300">{{ $lansia->user ? $lansia->user->name : 'Belum ditautkan' }}</dd></div>
                <div class="pt-2 border-t border-canopy-700/70">
                    <dt class="text-canopy-200/75 mb-1">Alamat</dt>
                    <dd class="text-white leading-relaxed">{{ $lansia->alamat }}</dd>
                </div>
            </dl>
        </div>

        <div class="lg:col-span-8 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-canopy-700/70 pb-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-canopy-400">Riwayat Pemeriksaan &amp; Tinjauan Bidan</h2>
                <span class="text-xs text-canopy-200/75">{{ $lansia->pemeriksaans->count() }} Kunjungan</span>
            </div>

            @if($lansia->pemeriksaans->count() > 0)
                <div class="space-y-4">
                    @foreach($lansia->pemeriksaans as $periksa)
                        <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700/80 p-4 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="text-sm font-bold text-white">{{ $periksa->tgl_periksa->translatedFormat('d F Y') }}</span>
                                @if($periksa->diverifikasi_at)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-canopy-500/20 text-canopy-200 border border-canopy-400/30">
                                        Diverifikasi Bidan ({{ $periksa->status_risiko }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/15 text-amber-200 border border-amber-400/30">
                                        Menunggu Verifikasi Bidan
                                    </span>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                                <div class="bg-canopy-900/70 rounded-xl p-2.5"><span class="text-canopy-200/70 block">Tekanan Darah</span><strong class="text-white text-sm">{{ $periksa->tekanan_darah }}</strong></div>
                                <div class="bg-canopy-900/70 rounded-xl p-2.5"><span class="text-canopy-200/70 block">BB / TB</span><strong class="text-white text-sm">{{ $periksa->berat_badan }} kg / {{ $periksa->tinggi_badan }} cm</strong></div>
                                <div class="bg-canopy-900/70 rounded-xl p-2.5"><span class="text-canopy-200/70 block">Gula Darah</span><strong class="text-white text-sm">{{ $periksa->gula_darah ? $periksa->gula_darah . ' mg/dL' : '-' }}</strong></div>
                                <div class="bg-canopy-900/70 rounded-xl p-2.5"><span class="text-canopy-200/70 block">Kolesterol / As. Urat</span><strong class="text-white text-sm">{{ $periksa->kolesterol ?? '-' }} / {{ $periksa->asam_urat ?? '-' }}</strong></div>
                            </div>

                            @if($periksa->catatan_kesehatan || $periksa->saran_pemantauan)
                                <div class="rounded-xl bg-canopy-900/90 border border-canopy-700/70 p-3 text-xs space-y-1">
                                    @if($periksa->catatan_kesehatan)
                                        <p class="text-canopy-100">Catatan: {{ $periksa->catatan_kesehatan }}</p>
                                    @endif
                                    @if($periksa->saran_pemantauan)
                                        <p class="text-canopy-300">Saran Bidan: {{ $periksa->saran_pemantauan }}</p>
                                    @endif
                                    @if($periksa->rujukan_puskesmas)
                                        <p class="text-rose-300 font-semibold">Rujukan Puskesmas: {{ $periksa->catatan_rujukan ?: 'Segera rujuk ke Puskesmas' }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-canopy-200/75">Belum ada riwayat pemeriksaan lansia.</p>
            @endif
        </div>
    </div>
@endsection
