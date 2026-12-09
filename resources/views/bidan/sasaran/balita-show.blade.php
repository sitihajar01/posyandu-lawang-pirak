@extends('layouts.bidan')

@section('title', $balita->nama_balita . ' — Grafik & Riwayat Klinis')
@section('subtitle', 'Evaluasi Tren Pertumbuhan Balita')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-canopy-400">Profil Klinis Balita</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white">{{ $balita->nama_balita }}</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">NIK: {{ $balita->nik }} &bull; Usia {{ $balita->umur_bulan }} Bulan &bull; Ibu: {{ $balita->nama_ibu }}</p>
        </div>
        <a href="{{ route('bidan.sasaran.index') }}" class="px-4 py-2 rounded-xl bg-canopy-800 border border-canopy-700 text-xs sm:text-sm font-semibold text-canopy-100">
            &larr; Direktori Sasaran
        </a>
    </div>

    <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
        <h2 class="text-base font-bold text-white">Kurva Pertumbuhan Berat Badan &amp; Tinggi Badan</h2>
        @if($kronologis->count() > 0)
            <div class="h-64">
                <canvas id="bidanBalitaGrowthChart"></canvas>
            </div>
        @else
            <p class="text-sm text-canopy-200/75">Belum ada data penimbangan untuk ditampilkan pada grafik.</p>
        @endif
    </div>

    <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
        <h2 class="text-base font-bold text-white border-b border-canopy-700/70 pb-3">Riwayat Penimbangan &amp; Catatan Medis</h2>
        @forelse($balita->penimbangans as $timbang)
            <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700 p-4 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <strong class="text-white text-sm">{{ $timbang->tgl_timbang->translatedFormat('d F Y') }} (Usia {{ $timbang->umur_bulan }} bln)</strong>
                    @if($timbang->pemeriksaanBidan)
                        <a href="{{ route('pemeriksaan-bidan.edit', $timbang->pemeriksaanBidan) }}" class="px-3 py-1 rounded-lg bg-canopy-700 text-xs font-semibold text-white">
                            Edit Evaluasi
                        </a>
                    @else
                        <a href="{{ route('pemeriksaan-bidan.create', ['penimbangan_id' => $timbang->id]) }}" class="px-3 py-1 rounded-lg bg-canopy-500 text-canopy-950 text-xs font-bold">
                            Evaluasi Sekarang
                        </a>
                    @endif
                </div>
                <p class="text-xs text-canopy-200/85">BB: <strong class="text-white">{{ $timbang->berat_badan }} kg</strong> &bull; TB: <strong class="text-white">{{ $timbang->tinggi_badan }} cm</strong> &bull; LK: {{ $timbang->lingkar_kepala }} cm</p>
                @if($timbang->pemeriksaanBidan)
                    <p class="text-xs text-canopy-300">
                        Status: {{ $timbang->pemeriksaanBidan->status_bb_tb }} ({{ $timbang->pemeriksaanBidan->status_risiko }})
                        @if($timbang->pemeriksaanBidan->tindakan_bidan) &mdash; {{ $timbang->pemeriksaanBidan->tindakan_bidan }} @endif
                    </p>
                @endif
            </div>
        @empty
            <p class="text-sm text-canopy-200/75">Belum ada riwayat penimbangan.</p>
        @endforelse
    </div>
@endsection

@push('scripts')
@if($kronologis->count() > 0)
<script>
    const ctxGrowth = document.getElementById('bidanBalitaGrowthChart');
    if (ctxGrowth && typeof Chart !== 'undefined') {
        new Chart(ctxGrowth, {
            type: 'line',
            data: {
                labels: @json($kronologis->map(fn($p) => $p->tgl_timbang->translatedFormat('d M y'))->values()),
                datasets: [
                    {
                        label: 'Berat Badan (kg)',
                        data: @json($kronologis->pluck('berat_badan')->values()),
                        borderColor: '#34D399',
                        backgroundColor: 'rgba(52, 211, 153, 0.2)',
                        tension: 0.3,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Tinggi Badan (cm)',
                        data: @json($kronologis->pluck('tinggi_badan')->values()),
                        borderColor: '#60A5FA',
                        backgroundColor: 'rgba(96, 165, 250, 0.2)',
                        tension: 0.3,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { color: '#D1FAE5' } } },
                scales: {
                    x: { ticks: { color: '#A7F3D0' }, grid: { color: 'rgba(27,73,56,0.4)' } },
                    y: { position: 'left', ticks: { color: '#34D399' }, title: { display: true, text: 'BB (kg)', color: '#34D399' } },
                    y1: { position: 'right', ticks: { color: '#93C5FD' }, grid: { drawOnChartArea: false }, title: { display: true, text: 'TB (cm)', color: '#93C5FD' } }
                }
            }
        });
    }
</script>
@endif
@endpush
