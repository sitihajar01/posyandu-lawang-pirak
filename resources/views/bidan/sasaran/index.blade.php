@extends('layouts.bidan')

@section('title', 'Data Sasaran Klinis — Bidan')
@section('subtitle', 'Profil Kesehatan Balita, Ibu Hamil & Lansia')

@section('content')
    <section class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-canopy-700/80 pb-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-white">Direktori Sasaran Posyandu</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Lihat profil lengkap sasaran, grafik pertumbuhan KMS Balita, atau input pemeriksaan medis langsung.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('bidan.ibu-hamil.create') }}" class="px-4 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition">
                + Input Periksa Ibu Hamil
            </a>
            <a href="{{ route('bidan.lansia.create') }}" class="px-4 py-2 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs sm:text-sm font-semibold transition">
                + Input Periksa Lansia
            </a>
        </div>
    </section>

    <form method="GET" action="{{ route('bidan.sasaran.index') }}" class="flex flex-col sm:flex-row gap-3">
        <input type="hidden" name="kategori" value="{{ $kategori }}">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama atau NIK sasaran..."
               class="flex-1 rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white placeholder-canopy-200/40">
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-sm font-semibold transition cursor-pointer">
            Cari
        </button>
    </form>

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('bidan.sasaran.index', ['kategori' => 'balita', 'q' => $search]) }}"
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold {{ $kategori === 'balita' ? 'bg-canopy-500 text-canopy-950' : 'bg-canopy-800 text-canopy-200 border border-canopy-700' }}">
            Balita ({{ $balitas->count() }})
        </a>
        <a href="{{ route('bidan.sasaran.index', ['kategori' => 'ibu-hamil', 'q' => $search]) }}"
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold {{ $kategori === 'ibu-hamil' ? 'bg-canopy-500 text-canopy-950' : 'bg-canopy-800 text-canopy-200 border border-canopy-700' }}">
            Ibu Hamil ({{ $ibuHamils->count() }})
        </a>
        <a href="{{ route('bidan.sasaran.index', ['kategori' => 'lansia', 'q' => $search]) }}"
           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold {{ $kategori === 'lansia' ? 'bg-canopy-500 text-canopy-950' : 'bg-canopy-800 text-canopy-200 border border-canopy-700' }}">
            Lansia ({{ $lansias->count() }})
        </a>
    </div>

    @if($kategori === 'balita')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($balitas as $balita)
                @php $last = $balita->latestPenimbangan; @endphp
                <div class="rounded-2xl bg-canopy-800/95 border border-canopy-700 p-5 space-y-3 flex flex-col justify-between">
                    <div class="space-y-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-canopy-400">Usia {{ $balita->umur_bulan }} bln</span>
                            @if($last?->pemeriksaanBidan)
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-bold {{ $last->pemeriksaanBidan->status_risiko === 'Normal' ? 'bg-canopy-500/20 text-canopy-200' : 'bg-rose-500/20 text-rose-200' }}">
                                    {{ $last->pemeriksaanBidan->status_risiko }}
                                </span>
                            @endif
                        </div>
                        <h3 class="text-lg font-bold text-white">{{ $balita->nama_balita }}</h3>
                        <p class="text-xs text-canopy-200/75">NIK: {{ $balita->nik }} &bull; Ibu: {{ $balita->nama_ibu }}</p>
                        <p class="text-xs text-canopy-100 pt-1">
                            Terakhir: {{ $last ? $last->berat_badan . ' kg / ' . $last->tinggi_badan . ' cm (' . $last->tgl_timbang->translatedFormat('d M Y') . ')' : 'Belum pernah ditimbang' }}
                        </p>
                    </div>
                    <a href="{{ route('bidan.sasaran.balita', $balita) }}" class="inline-flex justify-center px-3.5 py-2 rounded-xl bg-canopy-950/75 hover:bg-canopy-500 text-canopy-200 hover:text-canopy-950 border border-canopy-700 text-xs font-bold transition">
                        Lihat Grafik &amp; Riwayat Klinis &rarr;
                    </a>
                </div>
            @empty
                <p class="text-sm text-canopy-200/75 col-span-full">Tidak ada data balita ditemukan.</p>
            @endforelse
        </div>
    @elseif($kategori === 'ibu-hamil')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($ibuHamils as $ibu)
                @php $last = $ibu->latestPemeriksaan; @endphp
                <div class="rounded-2xl bg-canopy-800/95 border border-canopy-700 p-5 space-y-3 flex flex-col justify-between">
                    <div class="space-y-1">
                        <span class="text-xs font-bold text-canopy-400">HPL: {{ $ibu->hpl ? $ibu->hpl->translatedFormat('d M Y') : '-' }}</span>
                        <h3 class="text-lg font-bold text-white">{{ $ibu->nama_ibu }}</h3>
                        <p class="text-xs text-canopy-200/75">NIK: {{ $ibu->nik }} &bull; Gol. Darah: {{ $ibu->golongan_darah ?: '-' }}</p>
                        <p class="text-xs text-canopy-100 pt-1">
                            Terakhir: {{ $last ? 'TD ' . $last->tekanan_darah . ' | LILA ' . $last->lila . ' cm' : 'Belum diperiksa' }}
                        </p>
                    </div>
                    <a href="{{ route('bidan.ibu-hamil.create', ['ibu_hamil_id' => $ibu->id]) }}" class="inline-flex justify-center px-3.5 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition">
                        + Catat Pemeriksaan ANC
                    </a>
                </div>
            @empty
                <p class="text-sm text-canopy-200/75 col-span-full">Tidak ada data ibu hamil ditemukan.</p>
            @endforelse
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($lansias as $lansia)
                @php $last = $lansia->latestPemeriksaan; @endphp
                <div class="rounded-2xl bg-canopy-800/95 border border-canopy-700 p-5 space-y-3 flex flex-col justify-between">
                    <div class="space-y-1">
                        <span class="text-xs font-bold text-canopy-400">Usia {{ $lansia->umur_tahun }} Tahun</span>
                        <h3 class="text-lg font-bold text-white">{{ $lansia->nama_lansia }}</h3>
                        <p class="text-xs text-canopy-200/75">NIK: {{ $lansia->nik }}</p>
                        <p class="text-xs text-canopy-100 pt-1">
                            Terakhir: {{ $last ? 'TD ' . $last->tekanan_darah . ' | GD ' . ($last->gula_darah ?? '-') : 'Belum diperiksa' }}
                        </p>
                    </div>
                    <a href="{{ route('bidan.lansia.create', ['lansia_id' => $lansia->id]) }}" class="inline-flex justify-center px-3.5 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition">
                        + Catat Pemeriksaan Lansia
                    </a>
                </div>
            @empty
                <p class="text-sm text-canopy-200/75 col-span-full">Tidak ada data lansia ditemukan.</p>
            @endforelse
        </div>
    @endif
@endsection
