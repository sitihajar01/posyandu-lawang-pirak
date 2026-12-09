@extends('layouts.kader')

@section('title', 'Dashboard Kader — Portal Posyandu')
@section('subtitle', 'Ruang Kerja Kader')

@section('content')
    <!-- Banner Sambutan & Aksi Cepat -->
    <section class="rounded-3xl bg-gradient-to-br from-canopy-800 via-canopy-800 to-canopy-950 border border-canopy-700 p-6 sm:p-8 shadow-xl flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div class="space-y-2 max-w-2xl">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-canopy-950/75 border border-canopy-700 text-canopy-200 text-xs font-semibold">
                <span class="w-2 h-2 rounded-full bg-canopy-400"></span>
                Panel Pengelolaan Kader &bull; {{ now()->translatedFormat('F Y') }}
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">
                Dashboard Kader Posyandu
            </h1>
            <p class="text-sm text-canopy-100/80 leading-relaxed">
                Kelola jadwal pelayanan, pantau cakupan sasaran bulan ini, catat penimbangan rutin, dan cetak rekap laporan Posyandu.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('penimbangan-balita.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-sm font-bold transition shadow-sm">
                <span>+ Catat Penimbangan</span>
            </a>
            <a href="{{ route('jadwal.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-canopy-950/75 hover:bg-canopy-950 text-canopy-50 border border-canopy-700 text-sm font-semibold transition">
                <span>+ Tambah Jadwal</span>
            </a>
            <a href="{{ route('kader.laporan') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-canopy-700/80 hover:bg-canopy-700 text-white text-sm font-semibold transition">
                <span>Laporan Bulanan</span>
            </a>
        </div>
    </section>

    <!-- 5 Kartu Statistik Utama -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-5 space-y-2 shadow-md">
            <span class="text-[11px] font-bold uppercase tracking-wider text-canopy-200/80">Total Jadwal</span>
            <p class="text-3xl font-extrabold text-white leading-none">{{ $totalJadwal }}</p>
            <p class="text-xs text-canopy-200/75">Agenda posyandu</p>
        </div>

        <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-5 space-y-2 shadow-md">
            <span class="text-[11px] font-bold uppercase tracking-wider text-canopy-200/80">Data Balita</span>
            <p class="text-3xl font-extrabold text-white leading-none">{{ $totalBalita }}</p>
            <p class="text-xs text-canopy-400 font-semibold">{{ $sudahTimbangBulanIni }} ditimbang bulan ini</p>
        </div>

        <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-5 space-y-2 shadow-md">
            <span class="text-[11px] font-bold uppercase tracking-wider text-canopy-200/80">Ibu Hamil</span>
            <p class="text-3xl font-extrabold text-white leading-none">{{ $totalIbuHamil }}</p>
            <p class="text-xs text-canopy-200/75">Terdaftar aktif</p>
        </div>

        <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-5 space-y-2 shadow-md">
            <span class="text-[11px] font-bold uppercase tracking-wider text-canopy-200/80">Data Lansia</span>
            <p class="text-3xl font-extrabold text-white leading-none">{{ $totalLansia }}</p>
            <p class="text-xs text-canopy-200/75">Terdaftar aktif</p>
        </div>

        <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-5 space-y-2 shadow-md">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-300">Antrean Bidan</span>
            <p class="text-3xl font-extrabold text-white leading-none">{{ $menungguEvaluasi }}</p>
            <p class="text-xs text-canopy-200/75">Menunggu evaluasi gizi</p>
        </div>
    </section>

    <!-- Jadwal Terdekat & Grafik Kunjungan -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-6 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 shadow-lg flex flex-col justify-between gap-5">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-canopy-700/80">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-canopy-500/20 text-canopy-200 border border-canopy-400/30">
                        Jadwal Terdekat
                    </span>
                    @if($jadwalTerdekat)
                        <span class="text-xs font-semibold {{ ($jadwalTerdekat->status_sinkron ?? 'Menunggu Review') === 'Tersinkronisasi' ? 'text-canopy-400' : 'text-amber-300' }}">
                            Bidan: {{ $jadwalTerdekat->status_sinkron ?? 'Menunggu Review' }}
                        </span>
                    @endif
                </div>

                @if($jadwalTerdekat)
                    <div class="space-y-3">
                        <h2 class="text-xl font-bold text-white leading-snug">{{ $jadwalTerdekat->judul_kegiatan }}</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                            <div class="rounded-2xl bg-canopy-950/70 border border-canopy-700/70 p-3.5">
                                <span class="block text-[11px] uppercase tracking-wider text-canopy-200/70">Tanggal &amp; Sasaran</span>
                                <strong class="block text-white font-semibold mt-0.5">
                                    {{ \Carbon\Carbon::parse($jadwalTerdekat->tgl_kegiatan)->translatedFormat('d F Y') }} &bull; {{ $jadwalTerdekat->sasaran }}
                                </strong>
                            </div>
                            <div class="rounded-2xl bg-canopy-950/70 border border-canopy-700/70 p-3.5">
                                <span class="block text-[11px] uppercase tracking-wider text-canopy-200/70">Waktu &amp; Lokasi</span>
                                <strong class="block text-white font-semibold mt-0.5">
                                    {{ $jadwalTerdekat->jam_mulai ? substr($jadwalTerdekat->jam_mulai, 0, 5) . ' WIB' : 'Fleksibel' }} &bull; {{ $jadwalTerdekat->lokasi }}
                                </strong>
                            </div>
                        </div>
                        @if($jadwalTerdekat->catatan_bidan)
                            <p class="text-xs text-canopy-200 bg-canopy-950/60 border border-canopy-700/70 rounded-xl p-3">
                                <strong class="text-canopy-400">Catatan Bidan:</strong> {{ $jadwalTerdekat->catatan_bidan }}
                            </p>
                        @endif
                    </div>
                @else
                    <div class="rounded-2xl bg-canopy-950/60 border border-dashed border-canopy-700 p-6 text-center space-y-2">
                        <p class="font-bold text-white">Belum Ada Jadwal Mendatang</p>
                        <p class="text-xs text-canopy-200/80">Tambahkan jadwal kegiatan baru agar tampil ke Bidan dan Masyarakat.</p>
                    </div>
                @endif
            </div>

            <div class="pt-3 border-t border-canopy-700/80 flex items-center justify-between text-xs sm:text-sm">
                <span class="text-canopy-200/75">Sinkron otomatis ke portal warga</span>
                <a href="{{ route('jadwal.index') }}" class="font-semibold text-canopy-400 hover:text-canopy-200 transition">Kelola Jadwal &rarr;</a>
            </div>
        </div>

        <div class="lg:col-span-6 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 shadow-lg space-y-4">
            <div class="flex items-center justify-between border-b border-canopy-700/80 pb-3">
                <div>
                    <h2 class="text-base font-bold text-white">Tren Kunjungan Penimbangan (6 Bulan)</h2>
                    <p class="text-xs text-canopy-200/75">Jumlah pencatatan penimbangan balita per bulan</p>
                </div>
                <a href="{{ route('kader.laporan') }}" class="text-xs font-semibold text-canopy-400 hover:underline">Lihat Rekap &rarr;</a>
            </div>
            <div class="h-52">
                <canvas id="kaderKunjunganChart"></canvas>
            </div>
        </div>
    </section>

    <!-- Balita Belum Ditimbang Bulan Ini & Menu Modul Kerja -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 shadow-lg space-y-4">
            <div class="flex items-center justify-between border-b border-canopy-700/80 pb-3">
                <div>
                    <h2 class="text-base font-bold text-white">Balita Belum Ditimbang ({{ now()->translatedFormat('F Y') }})</h2>
                    <p class="text-xs text-canopy-200/75">Memudahkan Kader menindaklanjuti sasaran yang belum hadir</p>
                </div>
                <a href="{{ route('balita.index') }}" class="text-xs font-semibold text-canopy-400 hover:underline">Semua Balita &rarr;</a>
            </div>

            @if($balitaBelumTimbangBulanIni->count() > 0)
                <div class="space-y-2.5">
                    @foreach($balitaBelumTimbangBulanIni as $belum)
                        <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700/70 p-3.5 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-bold text-white text-sm">{{ $belum->nama_balita }}</p>
                                <p class="text-xs text-canopy-200/75">Ibu: {{ $belum->nama_ibu }} &bull; Usia {{ $belum->umur_bulan }} bln</p>
                            </div>
                            <a href="{{ route('penimbangan-balita.create', ['balita_id' => $belum->id]) }}"
                               class="px-3 py-1.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition shrink-0">
                                Timbang Sekarang
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl bg-canopy-950/50 border border-canopy-700/60 p-5 text-center text-xs sm:text-sm text-canopy-200">
                    Semua balita terdaftar sudah ditimbang pada bulan ini (atau belum ada data balita).
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 shadow-lg space-y-4">
            <div class="pb-3 border-b border-canopy-700/80">
                <span class="text-xs font-bold uppercase tracking-wider text-canopy-400">Menu Tugas Harian</span>
                <h2 class="text-base font-bold text-white mt-0.5">Akses Modul Posyandu</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <a href="{{ route('balita.index') }}" class="rounded-2xl bg-canopy-950/65 hover:bg-canopy-950 border border-canopy-700/80 hover:border-canopy-400/60 p-4 transition">
                    <p class="font-bold text-white">Data Balita</p>
                    <p class="text-xs text-canopy-200/75 mt-1">Biodata, KIA &amp; akun orang tua</p>
                </a>
                <a href="{{ route('ibu-hamil.index') }}" class="rounded-2xl bg-canopy-950/65 hover:bg-canopy-950 border border-canopy-700/80 hover:border-canopy-400/60 p-4 transition">
                    <p class="font-bold text-white">Ibu Hamil</p>
                    <p class="text-xs text-canopy-200/75 mt-1">Biodata, HPHT/HPL &amp; ANC</p>
                </a>
                <a href="{{ route('lansia.index') }}" class="rounded-2xl bg-canopy-950/65 hover:bg-canopy-950 border border-canopy-700/80 hover:border-canopy-400/60 p-4 transition">
                    <p class="font-bold text-white">Data Lansia</p>
                    <p class="text-xs text-canopy-200/75 mt-1">Biodata &amp; pemeriksaan rutin</p>
                </a>
                <a href="{{ route('pelayanan-rutin.ibu-hamil.create') }}" class="rounded-2xl bg-canopy-950/65 hover:bg-canopy-950 border border-canopy-700/80 hover:border-canopy-400/60 p-4 transition">
                    <p class="font-bold text-white">Periksa Ibu Hamil</p>
                    <p class="text-xs text-canopy-200/75 mt-1">Input BB, TD, LILA, TTD</p>
                </a>
                <a href="{{ route('pelayanan-rutin.lansia.create') }}" class="rounded-2xl bg-canopy-950/65 hover:bg-canopy-950 border border-canopy-700/80 hover:border-canopy-400/60 p-4 transition">
                    <p class="font-bold text-white">Periksa Lansia</p>
                    <p class="text-xs text-canopy-200/75 mt-1">Input TD, gula darah, kolesterol</p>
                </a>
                <a href="{{ route('kader.laporan') }}" class="rounded-2xl bg-canopy-950/65 hover:bg-canopy-950 border border-canopy-700/80 hover:border-canopy-400/60 p-4 transition">
                    <p class="font-bold text-white">Laporan Bulanan</p>
                    <p class="text-xs text-canopy-200/75 mt-1">Rekap SKDN &amp; cetak laporan</p>
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
    const ctxKader = document.getElementById('kaderKunjunganChart');
    if (ctxKader && typeof Chart !== 'undefined') {
        new Chart(ctxKader, {
            type: 'bar',
            data: {
                labels: @json($chartBulanLabels),
                datasets: [{
                    label: 'Penimbangan Balita',
                    data: @json($chartTimbangData),
                    backgroundColor: 'rgba(52, 211, 153, 0.75)',
                    borderColor: '#10B981',
                    borderWidth: 1.5,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { ticks: { color: '#A7F3D0', font: { size: 11 } }, grid: { display: false } },
                    y: { beginAtZero: true, ticks: { precision: 0, color: '#A7F3D0' }, grid: { color: 'rgba(27, 73, 56, 0.5)' } }
                }
            }
        });
    }
</script>
@endpush
