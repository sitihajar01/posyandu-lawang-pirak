@extends('layouts.masyarakat')

@section('title', 'Jadwal Kegiatan Posyandu — Masyarakat')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-emerald-100 pb-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-700">Agenda Desa Lawang Pirak</span>
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Jadwal Kegiatan Posyandu</h1>
            <p class="text-xs sm:text-sm text-slate-500">Cek tanggal, jam mulai, lokasi, sasaran layanan, dan status kesiapan tim Posyandu.</p>
        </div>

        <form method="GET" action="{{ route('masyarakat.jadwal') }}" class="flex items-center gap-2">
            <select name="sasaran" onchange="this.form.submit()" class="rounded-xl border border-emerald-200 bg-white px-4 py-2 text-xs sm:text-sm font-semibold text-slate-700 shadow-sm">
                @foreach(['Semua', 'Balita', 'Ibu Hamil', 'Lansia'] as $opt)
                    <option value="{{ $opt }}" {{ $sasaranFilter === $opt ? 'selected' : '' }}>Sasaran: {{ $opt }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <section class="space-y-4">
        <h2 class="text-base font-bold text-slate-900">Jadwal Mendatang ({{ $jadwalMendatang->count() }})</h2>
        @if($jadwalMendatang->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($jadwalMendatang as $jadwal)
                    <article class="bg-white rounded-2xl border border-emerald-100 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div class="h-1.5 w-full bg-gradient-to-r from-emerald-500 to-teal-500"></div>
                        <div class="p-5 space-y-4 flex-1 flex flex-col justify-between">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $jadwal->sasaran }}
                                    </span>
                                    @if($jadwal->status_sinkron === 'Tersinkronisasi')
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                            Terjadwal &amp; Siap
                                        </span>
                                    @endif
                                </div>

                                <div class="flex items-start gap-3">
                                    <div class="w-14 shrink-0 rounded-xl bg-emerald-900 text-white py-2 text-center">
                                        <span class="block text-[10px] uppercase font-bold text-emerald-300">{{ $jadwal->tgl_kegiatan->translatedFormat('M') }}</span>
                                        <span class="block text-xl font-extrabold leading-tight">{{ $jadwal->tgl_kegiatan->format('d') }}</span>
                                        <span class="block text-[10px] text-emerald-200">{{ $jadwal->tgl_kegiatan->format('Y') }}</span>
                                    </div>
                                    <div>
                                        <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-snug">{{ $jadwal->judul_kegiatan }}</h3>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $jadwal->tgl_kegiatan->translatedFormat('l') }}</p>
                                    </div>
                                </div>

                                <div class="text-xs text-slate-600 space-y-1.5 bg-slate-50 rounded-xl p-3 border border-slate-100">
                                    <div class="flex justify-between"><span>Jam Mulai</span><strong class="text-slate-900">{{ $jadwal->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) . ' WIB' : 'Fleksibel' }}</strong></div>
                                    <div class="flex justify-between gap-3"><span>Lokasi</span><strong class="text-slate-900 text-right">{{ $jadwal->lokasi }}</strong></div>
                                </div>

                                @if($jadwal->keterangan)
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $jadwal->keterangan }}</p>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                Belum ada jadwal mendatang untuk kategori sasaran ini.
            </div>
        @endif
    </section>

    @if($jadwalSebelumnya->count() > 0)
        <section class="space-y-3 pt-4 border-t border-emerald-100">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Kegiatan Sebelumnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($jadwalSebelumnya as $lama)
                    <div class="bg-white/90 rounded-xl border border-slate-200 p-4 text-xs space-y-1">
                        <span class="font-semibold text-slate-400">{{ $lama->tgl_kegiatan->translatedFormat('d F Y') }} &bull; {{ $lama->sasaran }}</span>
                        <p class="font-bold text-slate-800">{{ $lama->judul_kegiatan }}</p>
                        <p class="text-slate-500">{{ $lama->lokasi }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
