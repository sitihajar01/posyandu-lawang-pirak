@extends('layouts.bidan')

@section('title', 'Evaluasi Penimbangan Balita — Bidan')
@section('subtitle', 'Evaluasi Pertumbuhan, Status Gizi & Rujukan')

@section('content')
    <div class="flex items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Evaluasi Penimbangan &amp; Catatan Medis Balita</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Tinjau tren pertumbuhan, tetapkan status gizi dan risiko, serta berikan saran pemantauan atau rujukan.</p>
        </div>
        <a href="{{ route('pemeriksaan-bidan.index') }}" class="px-4 py-2 rounded-xl bg-canopy-800 hover:bg-canopy-700 border border-canopy-700 text-xs font-semibold text-canopy-100 transition">
            &larr; Kembali
        </a>
    </div>

    @if(!$penimbangan)
        <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <h2 class="text-base font-bold text-white">Pilih Data Penimbangan untuk Dievaluasi</h2>
            @if($daftarPending->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($daftarPending as $pending)
                        <a href="{{ route('pemeriksaan-bidan.create', ['penimbangan_id' => $pending->id]) }}"
                           class="block rounded-2xl bg-canopy-950/70 hover:bg-canopy-950 border border-canopy-700 hover:border-canopy-400 p-4 transition">
                            <p class="font-bold text-white">{{ $pending->balita->nama_balita ?? '-' }}</p>
                            <p class="text-xs text-canopy-200/80 mt-1">
                                {{ $pending->tgl_timbang->translatedFormat('d F Y') }} &bull; BB {{ $pending->berat_badan }} kg &bull; TB {{ $pending->tinggi_badan }} cm
                            </p>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-canopy-200/75">Tidak ada antrean penimbangan yang menunggu evaluasi.</p>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <aside class="lg:col-span-5 space-y-5">
                <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
                    <div class="border-b border-canopy-700/70 pb-3">
                        <span class="text-xs font-bold uppercase tracking-wider text-canopy-400">Data Penimbangan Kader</span>
                        <h2 class="text-xl font-bold text-white mt-0.5">{{ $penimbangan->balita->nama_balita }}</h2>
                        <p class="text-xs text-canopy-200/75">NIK: {{ $penimbangan->balita->nik }} &bull; Usia {{ $penimbangan->umur_bulan }} bulan</p>
                    </div>
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="bg-canopy-950/70 rounded-xl p-3"><span class="text-canopy-200/70 block">Tanggal</span><strong class="text-white">{{ $penimbangan->tgl_timbang->translatedFormat('d M Y') }}</strong></div>
                        <div class="bg-canopy-950/70 rounded-xl p-3"><span class="text-canopy-200/70 block">Berat Badan</span><strong class="text-white text-base">{{ $penimbangan->berat_badan }} kg</strong></div>
                        <div class="bg-canopy-950/70 rounded-xl p-3"><span class="text-canopy-200/70 block">Tinggi Badan</span><strong class="text-white text-base">{{ $penimbangan->tinggi_badan }} cm</strong></div>
                        <div class="bg-canopy-950/70 rounded-xl p-3"><span class="text-canopy-200/70 block">Lingkar Kepala / LILA</span><strong class="text-white">{{ $penimbangan->lingkar_kepala }} / {{ $penimbangan->lingkar_lengan_atas ?: '-' }} cm</strong></div>
                    </div>
                    <div class="text-xs text-canopy-200/80 space-y-1 pt-2 border-t border-canopy-700/70">
                        <p>Vitamin A: <strong class="text-white">{{ $penimbangan->vitamin_a ?: '-' }}</strong></p>
                        <p>Imunisasi: <strong class="text-white">{{ $penimbangan->imunisasi_diberikan ?: '-' }}</strong></p>
                        <p>PMT: <strong class="text-white">{{ $penimbangan->dapat_pmt === 'Ya' ? ($penimbangan->jenis_pmt ?: 'Ya') : 'Tidak' }}</strong></p>
                    </div>
                </div>

                <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-3">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-canopy-400">Tren Pertumbuhan Terakhir</h3>
                    @foreach($riwayatBalita as $idx => $rw)
                        @php
                            $nextOlder = $riwayatBalita->get($idx + 1);
                            $delta = $nextOlder ? round($rw->berat_badan - $nextOlder->berat_badan, 2) : null;
                        @endphp
                        <div class="rounded-xl bg-canopy-950/65 border border-canopy-700/70 p-3 flex items-center justify-between text-xs">
                            <div>
                                <span class="font-semibold text-white">{{ $rw->tgl_timbang->translatedFormat('d M Y') }}</span>
                                <span class="text-canopy-200/70 ml-1">({{ $rw->umur_bulan }} bln)</span>
                            </div>
                            <div class="text-right">
                                <strong class="text-white">{{ $rw->berat_badan }} kg / {{ $rw->tinggi_badan }} cm</strong>
                                @if(!is_null($delta))
                                    <span class="block text-[11px] {{ $delta > 0 ? 'text-canopy-400' : 'text-rose-300 font-semibold' }}">
                                        {{ $delta > 0 ? '+' . $delta . ' kg (Naik)' : $delta . ' kg (Tidak Naik/Turun)' }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </aside>

            <section class="lg:col-span-7 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 sm:p-8 shadow-xl">
                <form action="{{ route('pemeriksaan-bidan.store') }}" method="POST" class="space-y-6">
                    @csrf
                    <input type="hidden" name="penimbangan_balita_id" value="{{ $penimbangan->id }}">
                    @include('bidan.pemeriksaan._form', ['pemeriksaan' => null])
                    <div class="pt-4 border-t border-canopy-700/70 flex justify-end gap-3">
                        <a href="{{ route('pemeriksaan-bidan.index') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/60 hover:bg-canopy-700 border border-canopy-700 text-xs sm:text-sm font-medium text-canopy-200 transition">Batal</a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition cursor-pointer">Simpan Evaluasi Bidan</button>
                    </div>
                </form>
            </section>
        </div>
    @endif
@endsection
