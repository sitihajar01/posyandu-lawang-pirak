@extends('layouts.bidan')

@section('title', 'Dashboard Bidan — Portal Posyandu')
@section('subtitle', 'Validasi, Pemeriksaan & Tindak Lanjut')

@section('content')
    <section class="rounded-3xl bg-gradient-to-br from-canopy-800 via-canopy-800 to-canopy-950 border border-canopy-700 p-6 sm:p-8 shadow-xl flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-canopy-950/75 border border-canopy-700 text-canopy-200 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-canopy-400"></span>
                Panel Klinis Bidan Posyandu
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">
                Dashboard Bidan &amp; Tenaga Kesehatan
            </h1>
            <p class="text-sm text-canopy-100/80 leading-relaxed">
                Validasi hasil pengukuran Kader, input pemeriksaan ANC/Lansia, pantau tren pertumbuhan &amp; kasus rujukan, serta sinkronkan jadwal pelayanan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('pemeriksaan-bidan.index') }}" class="px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition shadow-sm">
                Verifikasi Antrean ({{ $antreanBalita + $antreanIbuHamil + $antreanLansia }})
            </a>
            <a href="{{ route('bidan.ibu-hamil.create') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/75 hover:bg-canopy-950 text-canopy-50 border border-canopy-700 text-xs sm:text-sm font-semibold transition">
                + Periksa Ibu Hamil
            </a>
            <a href="{{ route('bidan.lansia.create') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/75 hover:bg-canopy-950 text-canopy-50 border border-canopy-700 text-xs sm:text-sm font-semibold transition">
                + Periksa Lansia
            </a>
        </div>
    </section>

    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-5 space-y-2 shadow-md">
            <span class="text-xs font-bold uppercase tracking-wider text-canopy-200/80">Total Sasaran</span>
            <p class="text-3xl font-extrabold text-white">{{ $totalBalita + $totalIbuHamil + $totalLansia }}</p>
            <p class="text-xs text-canopy-200/75">{{ $totalBalita }} Balita &bull; {{ $totalIbuHamil }} Ibu Hamil &bull; {{ $totalLansia }} Lansia</p>
        </div>

        <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-5 space-y-2 shadow-md">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Menunggu Evaluasi</span>
            <p class="text-3xl font-extrabold text-white">{{ $antreanBalita + $antreanIbuHamil + $antreanLansia }}</p>
            <p class="text-xs text-canopy-200/75">{{ $antreanBalita }} Balita &bull; {{ $antreanIbuHamil }} Ibu Hamil &bull; {{ $antreanLansia }} Lansia</p>
        </div>

        <a href="{{ route('bidan.rujukan.index') }}" class="rounded-2xl bg-canopy-800/90 hover:bg-canopy-800 border border-canopy-700 hover:border-rose-400/50 p-5 space-y-2 shadow-md transition">
            <span class="text-xs font-bold uppercase tracking-wider text-rose-300">Kasus Pantau / Rujuk</span>
            <p class="text-3xl font-extrabold text-white">{{ $totalPerhatian }}</p>
            <p class="text-xs text-rose-200/80">Klik untuk daftar rujukan &rarr;</p>
        </a>

        <a href="{{ route('bidan.jadwal.index') }}" class="rounded-2xl bg-canopy-800/90 hover:bg-canopy-800 border border-canopy-700 hover:border-canopy-400/50 p-5 space-y-2 shadow-md transition">
            <span class="text-xs font-bold uppercase tracking-wider text-canopy-300">Jadwal Mendatang</span>
            <p class="text-3xl font-extrabold text-white">{{ $jadwalMendatang->count() }}</p>
            <p class="text-xs text-canopy-200/75">Sinkronkan layanan &rarr;</p>
        </a>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-5 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-canopy-700/80 pb-3">
                <h2 class="text-base font-bold text-white">Sebaran Status Risiko Klinis</h2>
                <a href="{{ route('bidan.rujukan.index') }}" class="text-xs font-semibold text-canopy-400 hover:underline">Daftar Rujukan &rarr;</a>
            </div>
            <div class="h-56">
                <canvas id="bidanRisikoChart"></canvas>
            </div>
        </div>

        <div class="lg:col-span-7 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-canopy-700/80 pb-3">
                <h2 class="text-base font-bold text-white">Penimbangan Terbaru dari Kader</h2>
                <a href="{{ route('pemeriksaan-bidan.index') }}" class="text-xs font-semibold text-canopy-400 hover:underline">Buka Semua Antrean &rarr;</a>
            </div>

            @if($penimbanganTerbaru->count() > 0)
                <div class="space-y-3">
                    @foreach($penimbanganTerbaru as $timbang)
                        <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700/70 p-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <a href="{{ route('bidan.sasaran.balita', $timbang->balita_id) }}" class="font-bold text-white text-sm hover:text-canopy-400 transition">
                                    {{ $timbang->balita->nama_balita ?? '-' }}
                                </a>
                                <p class="text-xs text-canopy-200/75">
                                    {{ $timbang->tgl_timbang->translatedFormat('d M Y') }} &bull; BB {{ $timbang->berat_badan }} kg &bull; TB {{ $timbang->tinggi_badan }} cm
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                @if($timbang->pemeriksaanBidan)
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $timbang->pemeriksaanBidan->status_risiko === 'Normal' ? 'bg-canopy-500/20 text-canopy-200 border border-canopy-400/30' : 'bg-rose-500/20 text-rose-200 border border-rose-400/30' }}">
                                        {{ $timbang->pemeriksaanBidan->status_risiko }}
                                    </span>
                                    <a href="{{ route('pemeriksaan-bidan.show', $timbang->pemeriksaanBidan) }}" class="px-3 py-1.5 rounded-lg bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs font-semibold transition">
                                        Lihat
                                    </a>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-500/15 text-amber-200 border border-amber-400/30">
                                        Belum Dievaluasi
                                    </span>
                                    <a href="{{ route('pemeriksaan-bidan.create', ['penimbangan_id' => $timbang->id]) }}" class="px-3 py-1.5 rounded-lg bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition">
                                        Evaluasi
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-canopy-200/75">Belum ada data penimbangan terbaru.</p>
            @endif
        </div>
    </section>

    <section class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-canopy-700/80 pb-3">
            <h2 class="text-base font-bold text-white">Jadwal Pelayanan Terdekat &amp; Status Sinkronisasi</h2>
            <a href="{{ route('bidan.jadwal.index') }}" class="text-xs font-semibold text-canopy-400 hover:underline">Kelola Sinkronisasi &rarr;</a>
        </div>

        @if($jadwalMendatang->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($jadwalMendatang as $jadwal)
                    <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700/70 p-4 space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-canopy-400">{{ $jadwal->sasaran }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ ($jadwal->status_sinkron ?? 'Menunggu Review') === 'Tersinkronisasi' ? 'bg-canopy-500/20 text-canopy-200' : 'bg-amber-500/15 text-amber-200' }}">
                                {{ $jadwal->status_sinkron ?? 'Menunggu Review' }}
                            </span>
                        </div>
                        <p class="font-bold text-white text-sm">{{ $jadwal->judul_kegiatan }}</p>
                        <p class="text-xs text-canopy-200/75">
                            {{ $jadwal->tgl_kegiatan->translatedFormat('d F Y') }} &bull; {{ $jadwal->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) . ' WIB' : 'Fleksibel' }} &bull; {{ $jadwal->lokasi }}
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-canopy-200/75">Belum ada jadwal mendatang yang dibuat Kader.</p>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    const ctxBidan = document.getElementById('bidanRisikoChart');
    if (ctxBidan && typeof Chart !== 'undefined') {
        new Chart(ctxBidan, {
            type: 'doughnut',
            data: {
                labels: ['Normal', 'Perlu Pemantauan', 'Risiko / Rujuk'],
                datasets: [{
                    data: [{{ $risikoNormal }}, {{ $risikoPantau }}, {{ $risikoRujuk }}],
                    backgroundColor: ['#10B981', '#F59E0B', '#F43F5E'],
                    borderColor: '#0E281E',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#D1FAE5', font: { size: 12 } }
                    }
                }
            }
        });
    }
</script>
@endpush
