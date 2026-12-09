@extends('layouts.kader')

@section('title', 'Laporan Bulanan Posyandu — Kader')
@section('subtitle', 'Rekapitulasi SKDN & Layanan Bulanan')

@section('content')
    <section class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-canopy-700/80 pb-5">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-canopy-400">Laporan Posyandu Desa Lawang Pirak</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-white print-text-dark">Rekapitulasi Bulanan: {{ $periodeLabel }}</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80 print-text-dark">Ringkasan capaian penimbangan balita (S/D/N), pemberian Vitamin A, PMT, imunisasi, ibu hamil, dan lansia.</p>
        </div>

        <div class="no-print flex flex-wrap items-center gap-2.5">
            <form method="GET" action="{{ route('kader.laporan') }}" class="flex items-center gap-2">
                <select name="bulan" class="rounded-xl bg-canopy-950/75 border border-canopy-700 px-3 py-2 text-xs sm:text-sm text-white">
                    @for($b = 1; $b <= 12; $b++)
                        <option value="{{ $b }}" {{ $bulan === $b ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::createFromDate(2026, $b, 1)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
                <input type="number" name="tahun" value="{{ $tahun }}" min="2020" max="2035" class="w-24 rounded-xl bg-canopy-950/75 border border-canopy-700 px-3 py-2 text-xs sm:text-sm text-white">
                <button type="submit" class="px-4 py-2 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs sm:text-sm font-semibold transition cursor-pointer">
                    Tampilkan
                </button>
            </form>
            <button type="button" onclick="window.print()" class="px-4 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition cursor-pointer">
                Cetak Laporan
            </button>
        </div>
    </section>

    <!-- Ringkasan SKDN & Layanan -->
    <section class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3.5">
        <div class="print-card rounded-2xl bg-canopy-800/90 border border-canopy-700 p-4">
            <span class="text-[11px] uppercase text-canopy-200/75 print-text-dark block">Sasaran Balita (S)</span>
            <strong class="text-2xl font-extrabold text-white print-text-dark">{{ $totalBalitaTerdaftar }}</strong>
        </div>
        <div class="print-card rounded-2xl bg-canopy-800/90 border border-canopy-700 p-4">
            <span class="text-[11px] uppercase text-canopy-200/75 print-text-dark block">Ditimbang (D)</span>
            <strong class="text-2xl font-extrabold text-white print-text-dark">{{ $jumlahBalitaDitimbang }}</strong>
        </div>
        <div class="print-card rounded-2xl bg-canopy-800/90 border border-canopy-700 p-4">
            <span class="text-[11px] uppercase text-canopy-200/75 print-text-dark block">BB Naik (N)</span>
            <strong class="text-2xl font-extrabold text-canopy-400 print-text-dark">{{ $jumlahNaikBb }}</strong>
        </div>
        <div class="print-card rounded-2xl bg-canopy-800/90 border border-canopy-700 p-4">
            <span class="text-[11px] uppercase text-canopy-200/75 print-text-dark block">Vitamin A</span>
            <strong class="text-2xl font-extrabold text-white print-text-dark">{{ $jumlahVitA }}</strong>
        </div>
        <div class="print-card rounded-2xl bg-canopy-800/90 border border-canopy-700 p-4">
            <span class="text-[11px] uppercase text-canopy-200/75 print-text-dark block">Imunisasi</span>
            <strong class="text-2xl font-extrabold text-white print-text-dark">{{ $jumlahImunisasi }}</strong>
        </div>
        <div class="print-card rounded-2xl bg-canopy-800/90 border border-canopy-700 p-4">
            <span class="text-[11px] uppercase text-canopy-200/75 print-text-dark block">Dapat PMT</span>
            <strong class="text-2xl font-extrabold text-white print-text-dark">{{ $jumlahPmtBalita }}</strong>
        </div>
        <div class="print-card rounded-2xl bg-canopy-800/90 border border-canopy-700 p-4">
            <span class="text-[11px] uppercase text-rose-300 print-text-dark block">Rujukan Bidan</span>
            <strong class="text-2xl font-extrabold text-white print-text-dark">{{ $jumlahRujukanBulanIni }}</strong>
        </div>
    </section>

    <!-- Tabel Penimbangan Balita -->
    <section class="print-card rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
        <h2 class="text-base font-bold text-white print-text-dark">Daftar Penimbangan Balita ({{ $penimbangans->count() }})</h2>
        @if($penimbangans->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="border-b border-canopy-700 text-canopy-200 print-text-dark uppercase text-[11px]">
                        <tr>
                            <th class="py-2.5 pr-4">Tanggal</th>
                            <th class="py-2.5 pr-4">Nama Balita</th>
                            <th class="py-2.5 pr-4">Usia</th>
                            <th class="py-2.5 pr-4">BB / TB</th>
                            <th class="py-2.5 pr-4">Vit A / Imunisasi / PMT</th>
                            <th class="py-2.5">Status Bidan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-canopy-700/60">
                        @foreach($penimbangans as $row)
                            <tr>
                                <td class="py-2.5 pr-4">{{ $row->tgl_timbang->translatedFormat('d M Y') }}</td>
                                <td class="py-2.5 pr-4 font-semibold">{{ $row->balita->nama_balita ?? '-' }}</td>
                                <td class="py-2.5 pr-4">{{ $row->umur_bulan }} bln</td>
                                <td class="py-2.5 pr-4">{{ $row->berat_badan }} kg / {{ $row->tinggi_badan }} cm</td>
                                <td class="py-2.5 pr-4 text-xs">{{ $row->vitamin_a ?: '-' }} / {{ $row->imunisasi_diberikan ?: '-' }} / {{ $row->dapat_pmt }}</td>
                                <td class="py-2.5 text-xs">{{ $row->pemeriksaanBidan ? $row->pemeriksaanBidan->status_bb_tb . ' (' . $row->pemeriksaanBidan->status_risiko . ')' : 'Menunggu' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-canopy-200/75 print-text-dark">Tidak ada catatan penimbangan pada periode {{ $periodeLabel }}.</p>
        @endif
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="print-card rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-3">
            <h2 class="text-base font-bold text-white print-text-dark">Pemeriksaan Ibu Hamil ({{ $pemeriksaanIbuHamils->count() }})</h2>
            @forelse($pemeriksaanIbuHamils as $ih)
                <div class="rounded-xl bg-canopy-950/55 border border-canopy-700/60 p-3 text-xs flex justify-between gap-2">
                    <div>
                        <strong class="text-white print-text-dark">{{ $ih->ibuHamil->nama_ibu ?? '-' }}</strong>
                        <span class="block text-canopy-200/75 print-text-dark">{{ $ih->tgl_periksa->translatedFormat('d M Y') }} &bull; TD {{ $ih->tekanan_darah }} &bull; LILA {{ $ih->lila }} cm</span>
                    </div>
                    <span class="font-semibold">{{ $ih->status_risiko }}</span>
                </div>
            @empty
                <p class="text-xs text-canopy-200/75 print-text-dark">Belum ada pemeriksaan ibu hamil pada periode ini.</p>
            @endforelse
        </section>

        <section class="print-card rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-3">
            <h2 class="text-base font-bold text-white print-text-dark">Pemeriksaan Lansia ({{ $pemeriksaanLansias->count() }})</h2>
            @forelse($pemeriksaanLansias as $ln)
                <div class="rounded-xl bg-canopy-950/55 border border-canopy-700/60 p-3 text-xs flex justify-between gap-2">
                    <div>
                        <strong class="text-white print-text-dark">{{ $ln->lansia->nama_lansia ?? '-' }}</strong>
                        <span class="block text-canopy-200/75 print-text-dark">{{ $ln->tgl_periksa->translatedFormat('d M Y') }} &bull; TD {{ $ln->tekanan_darah }} &bull; GD {{ $ln->gula_darah ?? '-' }}</span>
                    </div>
                    <span class="font-semibold">{{ $ln->status_risiko }}</span>
                </div>
            @empty
                <p class="text-xs text-canopy-200/75 print-text-dark">Belum ada pemeriksaan lansia pada periode ini.</p>
            @endforelse
        </section>
    </div>
@endsection
