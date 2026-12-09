@extends('layouts.bidan')

@section('title', 'Sinkronisasi Jadwal & Layanan — Bidan')
@section('subtitle', 'Kesesuaian Jadwal & Sasaran Prioritas')

@section('content')
    <section class="border-b border-canopy-700/80 pb-5 space-y-1">
        <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Sinkronisasi Jadwal &amp; Layanan</h1>
        <p class="text-xs sm:text-sm text-canopy-200/80">Pastikan jadwal kegiatan posyandu yang dibuat Kader selaras dengan jumlah sasaran aktif dan kebutuhan tindak lanjut medis.</p>
    </section>

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-4">
            <span class="text-xs text-canopy-200/75 block">Sasaran Balita Aktif</span>
            <strong class="text-2xl font-extrabold text-white">{{ $ringkasanSasaran['Balita'] }}</strong>
            <span class="block text-xs text-amber-300 mt-1">{{ $prioritasBalita }} butuh pemantauan/rujukan</span>
        </div>
        <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-4">
            <span class="text-xs text-canopy-200/75 block">Sasaran Ibu Hamil Aktif</span>
            <strong class="text-2xl font-extrabold text-white">{{ $ringkasanSasaran['Ibu Hamil'] }}</strong>
            <span class="block text-xs text-amber-300 mt-1">{{ $prioritasIbu }} butuh pemantauan/rujukan</span>
        </div>
        <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-4">
            <span class="text-xs text-canopy-200/75 block">Sasaran Lansia Aktif</span>
            <strong class="text-2xl font-extrabold text-white">{{ $ringkasanSasaran['Lansia'] }}</strong>
            <span class="block text-xs text-amber-300 mt-1">{{ $prioritasLansia }} butuh pemantauan/rujukan</span>
        </div>
    </section>

    @if($jadwals->count() > 0)
        <div class="space-y-4">
            @foreach($jadwals as $jadwal)
                <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    <div class="lg:col-span-6 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-canopy-500/20 text-canopy-200 border border-canopy-400/30">
                                Sasaran: {{ $jadwal->sasaran }} ({{ $ringkasanSasaran[$jadwal->sasaran] ?? 0 }} terdaftar)
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $jadwal->status_sinkron === 'Tersinkronisasi' ? 'bg-canopy-400/20 text-canopy-200' : ($jadwal->status_sinkron === 'Perlu Penyesuaian' ? 'bg-rose-500/20 text-rose-200' : 'bg-amber-500/15 text-amber-200') }}">
                                {{ $jadwal->status_sinkron ?? 'Menunggu Review' }}
                            </span>
                        </div>
                        <h2 class="text-lg font-bold text-white">{{ $jadwal->judul_kegiatan }}</h2>
                        <p class="text-xs sm:text-sm text-canopy-200/80">
                            {{ $jadwal->tgl_kegiatan->translatedFormat('l, d F Y') }} &bull;
                            {{ $jadwal->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) . ' WIB' : 'Fleksibel' }} &bull;
                            {{ $jadwal->lokasi }}
                        </p>
                        @if($jadwal->keterangan)
                            <p class="text-xs text-canopy-100/80 bg-canopy-950/55 rounded-xl p-3 border border-canopy-700/60">{{ $jadwal->keterangan }}</p>
                        @endif
                    </div>

                    <form action="{{ route('bidan.jadwal.sinkron', $jadwal) }}" method="POST" class="lg:col-span-6 space-y-3 bg-canopy-950/60 border border-canopy-700/70 rounded-2xl p-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="block text-xs font-semibold text-canopy-100 mb-1">Status Sinkronisasi Layanan</label>
                            <select name="status_sinkron" class="w-full rounded-xl bg-canopy-900 border border-canopy-700 px-3 py-2 text-xs sm:text-sm text-white">
                                <option value="Tersinkronisasi" {{ $jadwal->status_sinkron === 'Tersinkronisasi' ? 'selected' : '' }}>Tersinkronisasi (Siap Dilaksanakan)</option>
                                <option value="Perlu Penyesuaian" {{ $jadwal->status_sinkron === 'Perlu Penyesuaian' ? 'selected' : '' }}>Perlu Penyesuaian (Lihat Catatan Bidan)</option>
                                <option value="Menunggu Review" {{ $jadwal->status_sinkron === 'Menunggu Review' ? 'selected' : '' }}>Menunggu Review</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-canopy-100 mb-1">Catatan Bidan untuk Kader / Layanan</label>
                            <textarea name="catatan_bidan" rows="2" placeholder="Contoh: Siapkan vaksin DPT & vitamin A, prioritaskan balita BGM..."
                                      class="w-full rounded-xl bg-canopy-900 border border-canopy-700 p-2.5 text-xs sm:text-sm text-white">{{ $jadwal->catatan_bidan }}</textarea>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] text-canopy-200/70">
                                @if($jadwal->bidanSinkron)
                                    Terakhir oleh {{ $jadwal->bidanSinkron->name }}
                                @endif
                            </span>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition cursor-pointer">
                                Simpan Sinkronisasi
                            </button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-3xl bg-canopy-800/70 border border-dashed border-canopy-600/80 p-10 text-center">
            <p class="text-base font-bold text-white">Belum Ada Jadwal Posyandu</p>
            <p class="text-xs sm:text-sm text-canopy-200/80 mt-1">Jadwal yang dibuat Kader akan muncul di sini untuk disinkronkan oleh Bidan.</p>
        </div>
    @endif
@endsection
