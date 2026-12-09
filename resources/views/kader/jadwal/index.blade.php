<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Posyandu — Kader</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        canopy: {
                            50: '#ECFDF5',
                            100: '#D1FAE5',
                            200: '#A7F3D0',
                            400: '#34D399',
                            500: '#10B981',
                            700: '#1B4938',
                            800: '#14382B',
                            900: '#0E281E',
                            950: '#081A13',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-canopy-900 text-canopy-50 antialiased min-h-screen flex flex-col justify-between selection:bg-canopy-400 selection:text-canopy-950">

    <!-- Navbar Atas -->
    <header class="bg-canopy-950/95 backdrop-blur border-b border-canopy-700/80 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-6">
                <a href="{{ route('kader.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-canopy-500 text-canopy-950 flex items-center justify-center font-extrabold text-sm">
                        PY
                    </span>
                    <div class="leading-tight text-left">
                        <span class="block font-bold text-white text-sm sm:text-base">Portal Posyandu</span>
                        <span class="hidden sm:block text-[11px] text-canopy-200/80">Agenda Kader</span>
                    </div>
                </a>

                <nav class="flex flex-wrap items-center gap-4 sm:gap-5 text-xs sm:text-sm font-medium">
                    <a href="{{ route('kader.dashboard') }}" class="text-canopy-200/80 hover:text-white pb-1 transition">
                        Dashboard
                    </a>
                    <a href="{{ route('jadwal.index') }}" class="text-canopy-400 font-semibold border-b-2 border-canopy-400 pb-1">
                        Jadwal
                    </a>
                    <a href="{{ route('balita.index') }}" class="text-canopy-200/80 hover:text-white pb-1 transition">
                        Balita
                    </a>
                    <a href="{{ route('ibu-hamil.index') }}" class="text-canopy-200/80 hover:text-white pb-1 transition">
                        Ibu Hamil
                    </a>
                    <a href="{{ route('lansia.index') }}" class="text-canopy-200/80 hover:text-white pb-1 transition">
                        Lansia
                    </a>
                    <a href="{{ route('penimbangan-balita.index') }}" class="text-canopy-200/80 hover:text-white pb-1 transition">
                        Penimbangan
                    </a>
                    <a href="{{ route('kader.laporan') }}" class="text-canopy-200/80 hover:text-white pb-1 transition">
                        Laporan
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-xs bg-canopy-800 text-canopy-200 border border-canopy-700 font-semibold px-3 py-1 rounded-full">
                    Role: Kader
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm text-canopy-100 hover:bg-canopy-800 font-medium transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-7">

        <!-- Card Tombol Kembali Terpisah Rapi -->
        <div class="text-left">
            <a
                href="{{ route('kader.dashboard') }}"
                class="group inline-flex items-center gap-3 rounded-2xl bg-canopy-800/95 hover:bg-canopy-800 border border-canopy-700 hover:border-canopy-400/60 px-4 py-2.5 transition shadow-md"
            >
                <span class="w-8 h-8 rounded-xl bg-canopy-950 group-hover:bg-canopy-500 text-canopy-400 group-hover:text-canopy-950 border border-canopy-700 flex items-center justify-center transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                </span>
                <div class="leading-tight">
                    <span class="block text-xs font-bold text-white group-hover:text-canopy-200 transition">
                        Kembali ke Dashboard
                    </span>
                    <span class="block text-[11px] text-canopy-200/70">
                        Ringkasan utama kader
                    </span>
                </div>
            </a>
        </div>

        <!-- Header Halaman + Aksi -->
        <section class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-canopy-700/80 pb-5 text-left">
            <div class="space-y-1">
                <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">
                    Jadwal Posyandu
                </h1>
                <p class="text-xs sm:text-sm text-canopy-200/80">
                    Daftar kegiatan posyandu yang tersimpan dan tampil pada ringkasan jadwal.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <span class="px-3 py-2 rounded-xl bg-canopy-800 border border-canopy-700 text-xs font-semibold text-canopy-200">
                    {{ $jadwals->count() }} Jadwal
                </span>
                <a href="{{ route('jadwal.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition shadow-sm">
                    <span>+ Tambah Jadwal</span>
                </a>
            </div>
        </section>

        <!-- Notifikasi Sukses -->
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-canopy-800 border border-canopy-400/50 text-canopy-100 text-xs sm:text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Daftar Kartu Jadwal Beraksen -->
        @if($jadwals->count() > 0)
            <section class="space-y-4 text-left">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-canopy-400">
                        Agenda Terdaftar
                    </span>
                    <span class="text-xs text-canopy-200/70">
                        Geser ke samping pada layar kecil untuk melihat semua kartu
                    </span>
                </div>

                <div class="flex gap-5 overflow-x-auto pb-3 snap-x snap-mandatory md:grid md:grid-cols-2 lg:grid-cols-3 md:overflow-visible">
                    @foreach($jadwals as $jadwal)
                        @php
                            $tglCarbon = \Carbon\Carbon::parse($jadwal->tgl_kegiatan);
                            $isMendatang = $tglCarbon->startOfDay()->gte(now()->startOfDay());
                        @endphp

                        <article class="min-w-[295px] sm:min-w-[335px] md:min-w-0 snap-start rounded-3xl bg-canopy-800/95 border border-canopy-700 hover:border-canopy-400/60 overflow-hidden shadow-xl flex flex-col justify-between transition">
                            <!-- Garis Aksen Atas -->
                            <div class="h-1.5 w-full {{ $isMendatang ? 'bg-gradient-to-r from-canopy-500 via-canopy-400 to-canopy-200' : 'bg-canopy-700' }}"></div>

                            <div class="p-6 space-y-4 flex-1 flex flex-col justify-between">
                                <div class="space-y-4">
                                    <!-- Top Row: Sasaran & Status -->
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-canopy-500/20 text-canopy-200 border border-canopy-400/30">
                                            <span class="w-1.5 h-1.5 rounded-full bg-canopy-400"></span>
                                            {{ $jadwal->sasaran }}
                                        </span>

                                        @if($isMendatang)
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-canopy-400/15 text-canopy-400 border border-canopy-400/25">
                                                Mendatang
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-canopy-950/80 text-canopy-200/60 border border-canopy-700/70">
                                                Terlewat
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Blok Tanggal + Judul & Keterangan -->
                                    <div class="flex items-start gap-3.5">
                                        <div class="w-14 shrink-0 rounded-2xl bg-canopy-950/90 border border-canopy-700 py-2 text-center">
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-canopy-400">
                                                {{ $tglCarbon->translatedFormat('M') }}
                                            </span>
                                            <span class="block text-xl font-extrabold text-white leading-tight">
                                                {{ $tglCarbon->format('d') }}
                                            </span>
                                            <span class="block text-[10px] text-canopy-200/70">
                                                {{ $tglCarbon->format('Y') }}
                                            </span>
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <h2 class="text-lg font-bold text-white leading-snug break-words">
                                                {{ $jadwal->judul_kegiatan }}
                                            </h2>
                                            @if($jadwal->keterangan)
                                                <p class="text-xs text-canopy-200/80 mt-1.5 leading-relaxed bg-canopy-950/55 border border-canopy-700/60 rounded-xl px-3 py-2 break-words">
                                                    {{ $jadwal->keterangan }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Panel Waktu, Lokasi & Sinkronisasi Bidan -->
                                    <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700/70 p-3.5 space-y-2 text-xs">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="inline-flex items-center gap-1.5 text-canopy-200/75">
                                                <svg class="w-3.5 h-3.5 text-canopy-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>
                                                <span>Waktu</span>
                                            </span>
                                            <span class="font-semibold text-white">
                                                {{ $jadwal->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) . ' WIB' : 'Fleksibel' }}
                                            </span>
                                        </div>

                                        <div class="flex items-start justify-between gap-3 pt-2 border-t border-canopy-800">
                                            <span class="inline-flex items-center gap-1.5 text-canopy-200/75 shrink-0">
                                                <svg class="w-3.5 h-3.5 text-canopy-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                                </svg>
                                                <span>Lokasi</span>
                                            </span>
                                            <span class="font-semibold text-white text-right break-words">
                                                {{ $jadwal->lokasi }}
                                            </span>
                                        </div>

                                        <div class="flex items-center justify-between gap-3 pt-2 border-t border-canopy-800">
                                            <span class="text-canopy-200/75">Sinkronisasi Bidan</span>
                                            <span class="font-semibold {{ ($jadwal->status_sinkron ?? 'Menunggu Review') === 'Tersinkronisasi' ? 'text-canopy-400' : (($jadwal->status_sinkron ?? '') === 'Perlu Penyesuaian' ? 'text-amber-300' : 'text-canopy-200/80') }}">
                                                {{ $jadwal->status_sinkron ?? 'Menunggu Review' }}
                                            </span>
                                        </div>
                                        @if(!empty($jadwal->catatan_bidan))
                                            <p class="text-[11px] text-canopy-200/80 bg-canopy-900/70 rounded-lg p-2 border border-canopy-700/60">
                                                Catatan Bidan: {{ $jadwal->catatan_bidan }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Tombol Edit & Hapus -->
                                <div class="pt-4 mt-2 border-t border-canopy-700/70 flex items-center justify-end gap-2.5">
                                    <a href="{{ route('jadwal.edit', $jadwal) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs font-bold transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                                        </svg>
                                        <span>Edit</span>
                                    </a>

                                    <form action="{{ route('jadwal.destroy', $jadwal) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-950/80 hover:bg-rose-700 text-rose-200 hover:text-white border border-rose-700/50 text-xs font-semibold transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @else
            <div class="rounded-3xl bg-canopy-800/70 border border-dashed border-canopy-600/80 p-10 text-center space-y-3">
                <p class="text-base font-bold text-white">Belum Ada Jadwal Posyandu</p>
                <p class="text-xs sm:text-sm text-canopy-200/80 max-w-md mx-auto">
                    Tambahkan jadwal kegiatan baru agar muncul sebagai kartu agenda di halaman ini dan di ringkasan jadwal.
                </p>
                <div class="pt-1">
                    <a href="{{ route('jadwal.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition">
                        + Tambah Jadwal Pertama
                    </a>
                </div>
            </div>
        @endif

    </main>

    <!-- Footer -->
    <footer class="bg-canopy-950 text-canopy-200/75 text-xs py-4 border-t border-canopy-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
            <span>&copy; {{ date('Y') }} Portal Posyandu</span>
            <span>Agenda Kegiatan &bull; Kader</span>
        </div>
    </footer>

</body>
</html>