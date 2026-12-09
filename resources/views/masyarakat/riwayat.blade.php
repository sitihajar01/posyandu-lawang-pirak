@extends('layouts.masyarakat')

@section('title', 'Data & Riwayat Kesehatan — Masyarakat')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-emerald-100 pb-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">KMS Digital &amp; Rekam Posyandu</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Data &amp; Riwayat Kesehatan Keluarga</h1>
            <p class="text-xs sm:text-sm text-slate-500">Pantau grafik pertumbuhan anak, riwayat penimbangan, pemeriksaan ibu hamil/lansia, serta catatan dan anjuran Bidan.</p>
        </div>
        <a href="{{ route('masyarakat.dashboard') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-300 text-xs sm:text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
            &larr; Dashboard
        </a>
    </div>

    @if($balitas->count() === 0 && $ibuHamils->count() === 0 && $lansias->count() === 0)
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-10 text-center space-y-3">
            <p class="text-base font-bold text-slate-900">Belum Ada Data Sasaran Tertaut</p>
            <p class="text-xs sm:text-sm text-slate-500 max-w-lg mx-auto">
                Anda dapat menautkan data anak, ibu hamil, atau lansia melalui formulir NIK di halaman Dashboard Masyarakat, atau meminta Kader menautkan akun Anda.
            </p>
            <a href="{{ route('masyarakat.dashboard') }}" class="inline-flex px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-xs sm:text-sm font-bold">
                Tautkan Data via NIK
            </a>
        </div>
    @endif

    @foreach($balitas as $balita)
        @php $kronologis = $balita->penimbangans->sortBy('tgl_timbang')->values(); @endphp
        <section class="bg-white rounded-3xl border border-emerald-100 p-6 space-y-6 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Balita &bull; KMS Digital</span>
                    <h2 class="text-xl font-bold text-slate-900">{{ $balita->nama_balita }}</h2>
                    <p class="text-xs text-slate-500">NIK: {{ $balita->nik }} &bull; Usia {{ $balita->umur_bulan }} Bulan &bull; No. KIA: {{ $balita->no_buku_kia ?: '-' }}</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    {{ $balita->penimbangans->count() }} Kunjungan
                </span>
            </div>

            @if($kronologis->count() > 0)
                <div class="rounded-2xl bg-emerald-50/50 border border-emerald-100 p-4 space-y-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-emerald-800">Grafik Perkembangan Berat &amp; Tinggi Badan</h3>
                    <div class="h-56">
                        <canvas id="balitaChart{{ $balita->id }}"></canvas>
                    </div>
                </div>

                <div class="space-y-4">
                    @foreach($balita->penimbangans as $idx => $timbang)
                        @php
                            $prev = $balita->penimbangans->get($idx + 1);
                            $deltaBb = $prev ? round($timbang->berat_badan - $prev->berat_badan, 2) : null;
                        @endphp
                        <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <strong class="text-slate-900 text-sm">{{ $timbang->tgl_timbang->translatedFormat('d F Y') }}</strong>
                                    <span class="text-xs text-slate-500 ml-2">Usia {{ $timbang->umur_bulan }} bulan</span>
                                </div>
                                @if($timbang->pemeriksaanBidan)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $timbang->pemeriksaanBidan->status_risiko === 'Normal' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $timbang->pemeriksaanBidan->status_bb_tb }} ({{ $timbang->pemeriksaanBidan->status_risiko }})
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-200 text-slate-600">
                                        Menunggu Evaluasi Bidan
                                    </span>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                                <div class="bg-white rounded-xl p-3 border border-slate-200">
                                    <span class="text-slate-400 block">Berat Badan</span>
                                    <strong class="text-slate-900 text-sm">{{ $timbang->berat_badan }} kg</strong>
                                    @if(!is_null($deltaBb))
                                        <span class="block text-[11px] {{ $deltaBb > 0 ? 'text-emerald-600' : 'text-amber-600' }}">
                                            {{ $deltaBb > 0 ? '+' . $deltaBb : $deltaBb }} kg
                                        </span>
                                    @endif
                                </div>
                                <div class="bg-white rounded-xl p-3 border border-slate-200">
                                    <span class="text-slate-400 block">Tinggi Badan</span>
                                    <strong class="text-slate-900 text-sm">{{ $timbang->tinggi_badan }} cm</strong>
                                </div>
                                <div class="bg-white rounded-xl p-3 border border-slate-200">
                                    <span class="text-slate-400 block">Vit A / Imunisasi</span>
                                    <strong class="text-slate-900">{{ $timbang->vitamin_a ?: '-' }} / {{ $timbang->imunisasi_diberikan ?: '-' }}</strong>
                                </div>
                                <div class="bg-white rounded-xl p-3 border border-slate-200">
                                    <span class="text-slate-400 block">PMT</span>
                                    <strong class="text-slate-900">{{ $timbang->dapat_pmt === 'Ya' ? ($timbang->jenis_pmt ?: 'Ya') : 'Tidak' }}</strong>
                                </div>
                            </div>

                            @if($timbang->pemeriksaanBidan)
                                @php $eval = $timbang->pemeriksaanBidan; @endphp
                                <div class="bg-white rounded-xl border border-emerald-200 p-3.5 text-xs space-y-1">
                                    <p class="font-semibold text-emerald-800">
                                        Hasil Bidan: BB/U ({{ $eval->status_bb_u }}) &bull; TB/U ({{ $eval->status_tb_u }}) &bull; BB/TB ({{ $eval->status_bb_tb }})
                                    </p>
                                    @if($eval->tindakan_bidan)
                                        <p class="text-slate-700">Catatan Medis: {{ $eval->tindakan_bidan }}</p>
                                    @endif
                                    @if($eval->saran_pemantauan)
                                        <p class="text-slate-700">Anjuran: {{ $eval->saran_pemantauan }}</p>
                                    @endif
                                    @if($eval->rujukan_puskesmas)
                                        <p class="text-rose-700 font-bold">Rujukan Puskesmas: {{ $eval->catatan_rujukan ?: 'Harap tindak lanjut ke Puskesmas.' }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">Belum ada riwayat penimbangan tercatat.</p>
            @endif
        </section>
    @endforeach

    @foreach($ibuHamils as $ibu)
        @php
            $mingguHamil = $ibu->hpht ? (int) floor(\Carbon\Carbon::parse($ibu->hpht)->diffInDays(now()) / 7) : null;
        @endphp
        <section class="bg-white rounded-3xl border border-blue-100 p-6 space-y-4 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Ibu Hamil</span>
                    <h2 class="text-xl font-bold text-slate-900">{{ $ibu->nama_ibu }}</h2>
                    <p class="text-xs text-slate-500">
                        NIK: {{ $ibu->nik }}
                        @if($mingguHamil) &bull; Estimasi Usia Kehamilan: {{ $mingguHamil }} Minggu @endif
                        &bull; HPL: {{ $ibu->hpl ? $ibu->hpl->translatedFormat('d F Y') : '-' }}
                    </p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                    {{ $ibu->pemeriksaans->count() }} Pemeriksaan
                </span>
            </div>

            @forelse($ibu->pemeriksaans as $periksa)
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-2 text-xs sm:text-sm">
                    <div class="flex justify-between items-center">
                        <strong class="text-slate-900">{{ $periksa->tgl_periksa->translatedFormat('d F Y') }} (Usia {{ $periksa->usia_kehamilan_minggu }} mgg)</strong>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $periksa->status_risiko === 'Normal' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $periksa->diverifikasi_at ? $periksa->status_risiko : 'Menunggu Verifikasi Bidan' }}
                        </span>
                    </div>
                    <p class="text-slate-600 text-xs">BB: {{ $periksa->berat_badan }} kg &bull; TD: {{ $periksa->tekanan_darah }} &bull; LILA: {{ $periksa->lila }} cm &bull; TTD: {{ $periksa->tablet_tambah_darah ?? 0 }} tablet</p>
                    @if($periksa->catatan_kesehatan || $periksa->saran_pemantauan)
                        <div class="bg-white rounded-xl p-3 border border-slate-200 text-xs space-y-1">
                            @if($periksa->catatan_kesehatan)<p>Catatan: {{ $periksa->catatan_kesehatan }}</p>@endif
                            @if($periksa->saran_pemantauan)<p class="text-emerald-700">Anjuran Bidan: {{ $periksa->saran_pemantauan }}</p>@endif
                            @if($periksa->rujukan_puskesmas)<p class="text-rose-700 font-bold">Rujukan: {{ $periksa->catatan_rujukan ?: 'Rujuk ke Puskesmas' }}</p>@endif
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada riwayat pemeriksaan kehamilan.</p>
            @endforelse
        </section>
    @endforeach

    @foreach($lansias as $lansia)
        <section class="bg-white rounded-3xl border border-indigo-100 p-6 space-y-4 shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-700">Lansia</span>
                    <h2 class="text-xl font-bold text-slate-900">{{ $lansia->nama_lansia }}</h2>
                    <p class="text-xs text-slate-500">NIK: {{ $lansia->nik }} &bull; Usia {{ $lansia->umur_tahun }} Tahun</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    {{ $lansia->pemeriksaans->count() }} Pemeriksaan
                </span>
            </div>

            @forelse($lansia->pemeriksaans as $periksa)
                <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-2 text-xs sm:text-sm">
                    <div class="flex justify-between items-center">
                        <strong class="text-slate-900">{{ $periksa->tgl_periksa->translatedFormat('d F Y') }}</strong>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $periksa->status_risiko === 'Normal' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $periksa->diverifikasi_at ? $periksa->status_risiko : 'Menunggu Verifikasi Bidan' }}
                        </span>
                    </div>
                    <p class="text-slate-600 text-xs">TD: {{ $periksa->tekanan_darah }} &bull; BB: {{ $periksa->berat_badan }} kg &bull; Gula Darah: {{ $periksa->gula_darah ?? '-' }} &bull; Kolesterol: {{ $periksa->kolesterol ?? '-' }}</p>
                    @if($periksa->catatan_kesehatan || $periksa->saran_pemantauan)
                        <div class="bg-white rounded-xl p-3 border border-slate-200 text-xs space-y-1">
                            @if($periksa->catatan_kesehatan)<p>Catatan: {{ $periksa->catatan_kesehatan }}</p>@endif
                            @if($periksa->saran_pemantauan)<p class="text-emerald-700">Anjuran Bidan: {{ $periksa->saran_pemantauan }}</p>@endif
                            @if($periksa->rujukan_puskesmas)<p class="text-rose-700 font-bold">Rujukan: {{ $periksa->catatan_rujukan ?: 'Rujuk ke Puskesmas' }}</p>@endif
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada riwayat pemeriksaan lansia.</p>
            @endforelse
        </section>
    @endforeach
@endsection

@push('scripts')
@foreach($balitas as $balita)
    @php $kronologis = $balita->penimbangans->sortBy('tgl_timbang')->values(); @endphp
    @if($kronologis->count() > 0)
        <script>
            (function () {
                const el = document.getElementById('balitaChart{{ $balita->id }}');
                if (!el || typeof Chart === 'undefined') return;
                new Chart(el, {
                    type: 'line',
                    data: {
                        labels: @json($kronologis->map(fn($p) => $p->tgl_timbang->translatedFormat('d M y'))->values()),
                        datasets: [
                            {
                                label: 'Berat Badan (kg)',
                                data: @json($kronologis->pluck('berat_badan')->values()),
                                borderColor: '#059669',
                                backgroundColor: 'rgba(16, 185, 129, 0.15)',
                                tension: 0.3,
                                yAxisID: 'y'
                            },
                            {
                                label: 'Tinggi Badan (cm)',
                                data: @json($kronologis->pluck('tinggi_badan')->values()),
                                borderColor: '#2563EB',
                                backgroundColor: 'rgba(37, 99, 235, 0.15)',
                                tension: 0.3,
                                yAxisID: 'y1'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { position: 'left', title: { display: true, text: 'BB (kg)' } },
                            y1: { position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'TB (cm)' } }
                        }
                    }
                });
            })();
        </script>
    @endif
@endforeach
@endpush
