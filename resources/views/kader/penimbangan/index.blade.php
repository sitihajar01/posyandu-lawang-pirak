@extends('layouts.kader')

@section('title', 'Penimbangan Balita — Kader Posyandu')
@section('subtitle', 'Pencatatan Pengukuran Rutin')

@section('content')
    <section class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-canopy-700/80 pb-5">
        <div class="space-y-1">
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Penimbangan &amp; Pelayanan Balita</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">
                Catat berat badan, tinggi badan, dan layanan rutin balita untuk diteruskan ke Bidan.
                @if($totalMenunggu > 0)
                    <span class="text-amber-300 font-semibold">({{ $totalMenunggu }} menunggu evaluasi Bidan)</span>
                @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <a href="{{ route('pelayanan-rutin.ibu-hamil.create') }}" class="px-3.5 py-2.5 rounded-xl bg-canopy-950/75 hover:bg-canopy-950 text-canopy-100 border border-canopy-700 text-xs font-semibold transition">
                + Periksa Ibu Hamil
            </a>
            <a href="{{ route('pelayanan-rutin.lansia.create') }}" class="px-3.5 py-2.5 rounded-xl bg-canopy-950/75 hover:bg-canopy-950 text-canopy-100 border border-canopy-700 text-xs font-semibold transition">
                + Periksa Lansia
            </a>
            <a href="{{ route('penimbangan-balita.create') }}" class="px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition shadow-sm">
                + Catat Penimbangan
            </a>
        </div>
    </section>

    <form method="GET" action="{{ route('penimbangan-balita.index') }}" class="flex flex-col sm:flex-row gap-3">
        <input
            type="text"
            name="q"
            value="{{ $search }}"
            placeholder="Cari nama balita atau NIK..."
            class="flex-1 rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white placeholder-canopy-200/40"
        >
        <select name="status" class="rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
            <option value="semua" {{ $status === 'semua' ? 'selected' : '' }}>Semua Status</option>
            <option value="belum" {{ $status === 'belum' ? 'selected' : '' }}>Menunggu Evaluasi Bidan</option>
            <option value="sudah" {{ $status === 'sudah' ? 'selected' : '' }}>Sudah Dievaluasi Bidan</option>
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-sm font-semibold transition cursor-pointer">
            Filter
        </button>
    </form>

    @if($penimbangans->count() > 0)
        <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-canopy-950/80 border-b border-canopy-700 text-canopy-200 uppercase text-[11px] tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5">Tanggal &amp; Balita</th>
                            <th class="px-5 py-3.5">Pengukuran</th>
                            <th class="px-5 py-3.5">Layanan (Vit A / Imunisasi / PMT)</th>
                            <th class="px-5 py-3.5">Status Bidan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-canopy-700/60">
                        @foreach($penimbangans as $timbang)
                            <tr class="hover:bg-canopy-950/40 transition">
                                <td class="px-5 py-4">
                                    <span class="block text-xs text-canopy-300 font-semibold">{{ $timbang->tgl_timbang->translatedFormat('d M Y') }}</span>
                                    <a href="{{ route('balita.show', $timbang->balita_id) }}" class="font-bold text-white hover:text-canopy-400 transition">
                                        {{ $timbang->balita->nama_balita ?? '-' }}
                                    </a>
                                    <span class="block text-xs text-canopy-200/75">Usia saat timbang: {{ $timbang->umur_bulan }} bln</span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="block font-bold text-white">{{ $timbang->berat_badan }} kg / {{ $timbang->tinggi_badan }} cm</span>
                                    <span class="block text-xs text-canopy-200/75">LK: {{ $timbang->lingkar_kepala }} cm @if($timbang->lingkar_lengan_atas) &bull; LILA: {{ $timbang->lingkar_lengan_atas }} cm @endif</span>
                                </td>
                                <td class="px-5 py-4 text-xs text-canopy-100 space-y-0.5">
                                    <div>Vit A: <strong class="text-white">{{ $timbang->vitamin_a ?: '-' }}</strong> &bull; ASI: <strong class="text-white">{{ $timbang->asi_eksklusif ?: '-' }}</strong></div>
                                    <div>Imunisasi: <strong class="text-white">{{ $timbang->imunisasi_diberikan ?: '-' }}</strong></div>
                                    <div>PMT: <strong class="text-white">{{ $timbang->dapat_pmt === 'Ya' ? ($timbang->jenis_pmt ?: 'Ya') : 'Tidak' }}</strong></div>
                                </td>
                                <td class="px-5 py-4">
                                    @if($timbang->pemeriksaanBidan)
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold bg-canopy-500/20 text-canopy-200 border border-canopy-400/30">
                                            {{ $timbang->pemeriksaanBidan->status_bb_tb }} ({{ $timbang->pemeriksaanBidan->status_risiko }})
                                        </span>
                                    @else
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-500/15 text-amber-200 border border-amber-400/30">
                                            Menunggu Bidan
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex flex-wrap justify-end gap-2">
                                        <a href="{{ route('penimbangan-balita.show', $timbang) }}" class="px-2.5 py-1.5 rounded-lg bg-canopy-950/80 hover:bg-canopy-700 border border-canopy-700 text-canopy-100 text-xs font-semibold transition">
                                            Detail
                                        </a>
                                        <a href="{{ route('penimbangan-balita.edit', $timbang) }}" class="px-2.5 py-1.5 rounded-lg bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs font-semibold transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('penimbangan-balita.destroy', $timbang) }}" method="POST" onsubmit="return confirm('Hapus catatan penimbangan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-950/80 hover:bg-rose-700 text-rose-200 hover:text-white border border-rose-700/50 text-xs font-semibold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pt-2">
            {{ $penimbangans->links() }}
        </div>
    @else
        <div class="rounded-3xl bg-canopy-800/70 border border-dashed border-canopy-600/80 p-10 text-center space-y-3">
            <p class="text-base font-bold text-white">Belum Ada Data Penimbangan</p>
            <p class="text-xs sm:text-sm text-canopy-200/80">Mulai catat hasil penimbangan balita pada sesi posyandu untuk diteruskan ke Bidan.</p>
            <a href="{{ route('penimbangan-balita.create') }}" class="inline-flex px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition">
                + Catat Penimbangan Pertama
            </a>
        </div>
    @endif
@endsection
