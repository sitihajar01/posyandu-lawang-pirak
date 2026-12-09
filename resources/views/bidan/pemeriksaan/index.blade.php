@extends('layouts.bidan')

@section('title', 'Verifikasi & Evaluasi Pemeriksaan — Bidan')
@section('subtitle', 'Verifikasi, Tren Pertumbuhan & Rujukan')

@section('content')
    <section class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-canopy-700/80 pb-5">
        <div class="space-y-1">
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Verifikasi &amp; Evaluasi Pemeriksaan</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Tinjau hasil pengukuran dari Kader, evaluasi potensi risiko atau tren pertumbuhan, dan berikan catatan medis / rujukan.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pemeriksaan-bidan.index', ['tab' => 'balita']) }}"
               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition {{ $tab === 'balita' ? 'bg-canopy-500 text-canopy-950' : 'bg-canopy-800 text-canopy-200 border border-canopy-700' }}">
                Balita ({{ $penimbanganPending->count() }} antrean)
            </a>
            <a href="{{ route('pemeriksaan-bidan.index', ['tab' => 'ibu-hamil']) }}"
               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition {{ $tab === 'ibu-hamil' ? 'bg-canopy-500 text-canopy-950' : 'bg-canopy-800 text-canopy-200 border border-canopy-700' }}">
                Ibu Hamil
            </a>
            <a href="{{ route('pemeriksaan-bidan.index', ['tab' => 'lansia']) }}"
               class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition {{ $tab === 'lansia' ? 'bg-canopy-500 text-canopy-950' : 'bg-canopy-800 text-canopy-200 border border-canopy-700' }}">
                Lansia
            </a>
        </div>
    </section>

    @if($tab === 'balita')
        <div class="space-y-6">
            <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-canopy-700/70 pb-3">
                    <h2 class="text-base font-bold text-white">Antrean Penimbangan Belum Dievaluasi ({{ $penimbanganPending->count() }})</h2>
                    <span class="text-xs text-canopy-200/75">Otomatis mendeteksi tren berat badan tidak naik</span>
                </div>

                @if($penimbanganPending->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($penimbanganPending as $item)
                            <div class="rounded-2xl bg-canopy-950/70 border border-canopy-700 p-4 space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <h3 class="font-bold text-white">{{ $item->balita->nama_balita ?? '-' }}</h3>
                                        <p class="text-xs text-canopy-200/75">{{ $item->tgl_timbang->translatedFormat('d F Y') }} &bull; Usia {{ $item->umur_bulan }} bln</p>
                                    </div>
                                    @if(!is_null($item->delta_bb))
                                        @if($item->delta_bb <= 0)
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-500/20 text-rose-200 border border-rose-400/40">
                                                BB Tidak Naik ({{ $item->delta_bb }} kg)
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-canopy-500/20 text-canopy-200 border border-canopy-400/30">
                                                Naik +{{ $item->delta_bb }} kg
                                            </span>
                                        @endif
                                    @endif
                                </div>

                                <div class="grid grid-cols-3 gap-2 text-xs">
                                    <div class="bg-canopy-900/80 rounded-xl p-2"><span class="text-canopy-200/70 block">BB</span><strong class="text-white">{{ $item->berat_badan }} kg</strong></div>
                                    <div class="bg-canopy-900/80 rounded-xl p-2"><span class="text-canopy-200/70 block">TB</span><strong class="text-white">{{ $item->tinggi_badan }} cm</strong></div>
                                    <div class="bg-canopy-900/80 rounded-xl p-2"><span class="text-canopy-200/70 block">LK</span><strong class="text-white">{{ $item->lingkar_kepala }} cm</strong></div>
                                </div>

                                <div class="flex items-center justify-between pt-2 border-t border-canopy-800">
                                    <span class="text-[11px] text-canopy-200/70">Kader: {{ $item->kader->name ?? '-' }}</span>
                                    <a href="{{ route('pemeriksaan-bidan.create', ['penimbangan_id' => $item->id]) }}" class="px-3.5 py-1.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition">
                                        Evaluasi &amp; Catat Medis &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-canopy-200/75">Semua data penimbangan balita sudah dievaluasi.</p>
                @endif
            </div>

            <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
                <h2 class="text-base font-bold text-white border-b border-canopy-700/70 pb-3">Riwayat Evaluasi Balita Selesai</h2>
                @if($evaluasiBalitas->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead class="text-canopy-200 uppercase text-[11px] border-b border-canopy-700">
                                <tr>
                                    <th class="py-3 pr-4">Balita &amp; Tanggal</th>
                                    <th class="py-3 pr-4">Status Gizi</th>
                                    <th class="py-3 pr-4">Risiko / Rujukan</th>
                                    <th class="py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-canopy-700/60">
                                @foreach($evaluasiBalitas as $eval)
                                    <tr>
                                        <td class="py-3 pr-4">
                                            <span class="font-bold text-white block">{{ $eval->penimbangan->balita->nama_balita ?? '-' }}</span>
                                            <span class="text-xs text-canopy-200/75">{{ $eval->penimbangan?->tgl_timbang?->translatedFormat('d M Y') }}</span>
                                        </td>
                                        <td class="py-3 pr-4 text-xs">
                                            <div>BB/U: <strong class="text-white">{{ $eval->status_bb_u }}</strong></div>
                                            <div>TB/U: <strong class="text-white">{{ $eval->status_tb_u }}</strong> &bull; BB/TB: <strong class="text-white">{{ $eval->status_bb_tb }}</strong></div>
                                        </td>
                                        <td class="py-3 pr-4">
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $eval->status_risiko === 'Normal' ? 'bg-canopy-500/20 text-canopy-200' : 'bg-rose-500/20 text-rose-200' }}">
                                                {{ $eval->status_risiko }}
                                            </span>
                                            @if($eval->rujukan_puskesmas)
                                                <span class="block text-[11px] text-rose-300 font-semibold mt-1">Rujuk Puskesmas</span>
                                            @endif
                                        </td>
                                        <td class="py-3 text-right space-x-2">
                                            <a href="{{ route('pemeriksaan-bidan.show', $eval) }}" class="px-2.5 py-1 rounded-lg bg-canopy-950 border border-canopy-700 text-xs text-canopy-100">Detail</a>
                                            <a href="{{ route('pemeriksaan-bidan.edit', $eval) }}" class="px-2.5 py-1 rounded-lg bg-canopy-700 text-xs text-white">Edit</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="pt-2">{{ $evaluasiBalitas->links() }}</div>
                @else
                    <p class="text-sm text-canopy-200/75">Belum ada riwayat evaluasi balita.</p>
                @endif
            </div>
        </div>
    @elseif($tab === 'ibu-hamil')
        <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-canopy-700/70 pb-3">
                <h2 class="text-base font-bold text-white">Verifikasi &amp; Tindak Lanjut Pemeriksaan Ibu Hamil</h2>
                <a href="{{ route('bidan.ibu-hamil.create') }}" class="px-3.5 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition">
                    + Input Pemeriksaan ANC Baru
                </a>
            </div>
            @if($pemeriksaanIbuHamils->count() > 0)
                <div class="space-y-3">
                    @foreach($pemeriksaanIbuHamils as $item)
                        @php $kekFlag = $item->lila < 23.5; @endphp
                        <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-white">{{ $item->ibuHamil->nama_ibu ?? '-' }}</span>
                                    <span class="text-xs text-canopy-200/75">{{ $item->tgl_periksa->translatedFormat('d M Y') }} &bull; {{ $item->usia_kehamilan_minggu }} mgg</span>
                                    @if($kekFlag)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-500/20 text-rose-200 border border-rose-400/30">LILA &lt; 23.5 cm (Risiko KEK)</span>
                                    @endif
                                    @if($item->diverifikasi_at)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-canopy-500/20 text-canopy-200">{{ $item->status_risiko }}</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/15 text-amber-200">Perlu Verifikasi Bidan</span>
                                    @endif
                                </div>
                                <p class="text-xs text-canopy-200/80">
                                    BB: {{ $item->berat_badan }} kg &bull; TD: {{ $item->tekanan_darah }} &bull; LILA: {{ $item->lila }} cm
                                    @if($item->saran_pemantauan) &bull; Saran: {{ $item->saran_pemantauan }} @endif
                                </p>
                            </div>
                            <a href="{{ route('bidan.ibu-hamil.edit', $item) }}" class="px-4 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition shrink-0">
                                {{ $item->diverifikasi_at ? 'Perbarui Tinjauan' : 'Verifikasi & Catat Medis' }}
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="pt-2">{{ $pemeriksaanIbuHamils->links() }}</div>
            @else
                <p class="text-sm text-canopy-200/75">Belum ada data pemeriksaan ibu hamil.</p>
            @endif
        </div>
    @else
        <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-canopy-700/70 pb-3">
                <h2 class="text-base font-bold text-white">Verifikasi &amp; Tindak Lanjut Pemeriksaan Lansia</h2>
                <a href="{{ route('bidan.lansia.create') }}" class="px-3.5 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition">
                    + Input Pemeriksaan Lansia Baru
                </a>
            </div>
            @if($pemeriksaanLansias->count() > 0)
                <div class="space-y-3">
                    @foreach($pemeriksaanLansias as $item)
                        @php $gulaTinggi = $item->gula_darah && $item->gula_darah >= 200; @endphp
                        <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-white">{{ $item->lansia->nama_lansia ?? '-' }}</span>
                                    <span class="text-xs text-canopy-200/75">{{ $item->tgl_periksa->translatedFormat('d M Y') }}</span>
                                    @if($gulaTinggi)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-rose-500/20 text-rose-200 border border-rose-400/30">Gula Darah Tinggi ({{ $item->gula_darah }})</span>
                                    @endif
                                    @if($item->diverifikasi_at)
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-canopy-500/20 text-canopy-200">{{ $item->status_risiko }}</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-500/15 text-amber-200">Perlu Verifikasi Bidan</span>
                                    @endif
                                </div>
                                <p class="text-xs text-canopy-200/80">
                                    TD: {{ $item->tekanan_darah }} &bull; BB: {{ $item->berat_badan }} kg &bull; GD: {{ $item->gula_darah ?? '-' }} &bull; Kol: {{ $item->kolesterol ?? '-' }}
                                </p>
                            </div>
                            <a href="{{ route('bidan.lansia.edit', $item) }}" class="px-4 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition shrink-0">
                                {{ $item->diverifikasi_at ? 'Perbarui Tinjauan' : 'Verifikasi & Catat Medis' }}
                            </a>
                        </div>
                    @endforeach
                </div>
                <div class="pt-2">{{ $pemeriksaanLansias->links() }}</div>
            @else
                <p class="text-sm text-canopy-200/75">Belum ada data pemeriksaan lansia.</p>
            @endif
        </div>
    @endif
@endsection
