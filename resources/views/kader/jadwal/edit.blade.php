<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Jadwal — Portal Posyandu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        forest: {
                            50: '#ECF5F0',
                            100: '#D1E7DC',
                            200: '#A3CFB9',
                            600: '#2A7A58',
                            700: '#1F5D43',
                            800: '#164330',
                            900: '#0E2D20',
                            950: '#081C14',
                        },
                        mint: {
                            300: '#86EFAC',
                            400: '#4ADE80',
                            500: '#22C55E',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-forest-900 text-forest-50 antialiased min-h-screen flex flex-col justify-between selection:bg-mint-400 selection:text-forest-950">

    <!-- Header Atas -->
    <header class="bg-forest-950/90 border-b border-forest-700/80 sticky top-0 z-30 backdrop-blur-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('kader.dashboard') }}" class="flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-lg bg-mint-400 text-forest-950 font-extrabold text-xs flex items-center justify-center shadow-sm">
                    PY
                </span>
                <span class="font-bold text-white text-sm sm:text-base tracking-tight">Portal Posyandu</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-xs sm:text-sm text-forest-200">
                <a href="{{ route('kader.dashboard') }}" class="hover:text-mint-300 transition">Dashboard</a>
                <a href="{{ route('jadwal.index') }}" class="text-mint-300 font-semibold">Jadwal</a>
                <a href="{{ route('balita.index') }}" class="hover:text-mint-300 transition">Balita</a>
                <a href="{{ route('penimbangan-balita.index') }}" class="hover:text-mint-300 transition">Penimbangan</a>
            </nav>

            <div class="flex items-center gap-3">
                <span class="px-2.5 py-1 rounded-md text-xs font-semibold bg-forest-800 text-mint-300 border border-forest-700">
                    Kader
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-forest-200 hover:text-white transition cursor-pointer">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-9">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Kolom Kiri: Tombol Kembali Berikon, Judul & Card Ringkasan Rapi -->
            <aside class="lg:col-span-4 space-y-5 text-left">
                <a
                    href="{{ route('jadwal.index') }}"
                    class="group inline-flex items-center gap-2.5 px-4 py-2.5 rounded-xl bg-forest-800 hover:bg-forest-700/90 text-forest-50 hover:text-mint-300 border border-forest-700 hover:border-mint-400/50 text-xs font-semibold transition shadow-sm"
                >
                    <span class="w-6 h-6 rounded-lg bg-forest-950/80 group-hover:bg-mint-400 text-mint-300 group-hover:text-forest-950 flex items-center justify-center transition">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                    </span>
                    <span>Kembali ke Daftar Jadwal</span>
                </a>

                <div class="space-y-2 pt-0.5">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-mint-400/15 text-mint-300 border border-mint-400/30">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                        </svg>
                        <span>Perbarui Agenda</span>
                    </span>

                    <h1 class="text-2xl sm:text-3xl font-bold text-white leading-tight tracking-tight">
                        Ubah Jadwal Posyandu
                    </h1>

                    <p class="text-xs sm:text-sm text-forest-200/80 leading-relaxed">
                        Sesuaikan rincian kegiatan, sasaran, waktu, atau lokasi pelayanan dengan rapi.
                    </p>
                </div>

                <!-- Card Ringkasan Jadwal Saat Ini -->
                <div class="rounded-2xl bg-forest-800/95 border border-forest-700 overflow-hidden shadow-xl">
                    <div class="px-5 py-3.5 bg-forest-950/70 border-b border-forest-700/80 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2 text-xs font-semibold text-forest-100">
                            <svg class="w-4 h-4 text-mint-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                            <span>Ringkasan Jadwal</span>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-mint-400/15 text-mint-300 border border-mint-400/25">
                            #{{ $jadwal->id }}
                        </span>
                    </div>

                    <div class="p-5 space-y-4">
                        <div class="bg-forest-900/60 border border-forest-700/60 rounded-xl p-3.5">
                            <p class="text-[11px] uppercase tracking-wider text-forest-200/60 font-semibold">Kegiatan</p>
                            <p class="text-base font-bold text-white leading-snug mt-0.5">
                                {{ $jadwal->judul_kegiatan }}
                            </p>
                            @if($jadwal->keterangan)
                                <p class="text-xs text-forest-200/75 mt-1.5 leading-relaxed border-t border-forest-700/60 pt-2">
                                    {{ $jadwal->keterangan }}
                                </p>
                            @endif
                        </div>

                        <div class="grid grid-cols-1 gap-2 text-xs">
                            <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-forest-900/45 border border-forest-700/50">
                                <span class="text-forest-200/75">Sasaran</span>
                                <span class="px-2.5 py-0.5 rounded-full font-semibold bg-mint-400/15 text-mint-300 border border-mint-400/30">
                                    {{ $jadwal->sasaran }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-forest-900/45 border border-forest-700/50">
                                <span class="text-forest-200/75">Tanggal</span>
                                <span class="font-semibold text-white">
                                    {{ \Carbon\Carbon::parse($jadwal->tgl_kegiatan)->translatedFormat('d M Y') }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-forest-900/45 border border-forest-700/50">
                                <span class="text-forest-200/75">Jam Mulai</span>
                                <span class="font-semibold text-white">
                                    {{ $jadwal->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) . ' WIB' : '-' }}
                                </span>
                            </div>

                            <div class="flex items-start justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-forest-900/45 border border-forest-700/50">
                                <span class="text-forest-200/75 shrink-0">Lokasi</span>
                                <span class="font-semibold text-white text-right">
                                    {{ $jadwal->lokasi }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Kolom Kanan: Card Form Edit -->
            <section class="lg:col-span-8 bg-forest-800/95 border border-forest-700 rounded-2xl overflow-hidden shadow-xl text-left">
                <div class="px-6 sm:px-8 py-4 bg-forest-950/60 border-b border-forest-700/80 flex items-center justify-between gap-3">
                    <span class="text-xs font-semibold uppercase tracking-wider text-mint-300">
                        Formulir Perubahan Jadwal
                    </span>
                    <span class="text-xs text-forest-200/65">
                        Wajib isi bertanda *
                    </span>
                </div>

                <div class="p-6 sm:p-8">
                    @if ($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-rose-950/80 border border-rose-500/40 text-rose-100 text-xs sm:text-sm space-y-1">
                            <p class="font-bold">Periksa kembali isian:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-rose-200">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('jadwal.update', $jadwal) }}" method="POST" class="space-y-7">
                        @csrf
                        @method('PUT')

                        <!-- Judul Kegiatan -->
                        <div>
                            <label for="judul_kegiatan" class="block text-xs font-semibold text-forest-100 mb-1">
                                Judul Kegiatan <span class="text-mint-400">*</span>
                            </label>
                            <input
                                id="judul_kegiatan"
                                type="text"
                                name="judul_kegiatan"
                                value="{{ old('judul_kegiatan', $jadwal->judul_kegiatan) }}"
                                required
                                class="w-full bg-forest-900/40 border-0 border-b-2 border-forest-700 focus:border-mint-400 focus:outline-none px-2 py-2.5 text-base font-medium text-white transition"
                            >
                        </div>

                        <!-- Pilihan Sasaran -->
                        @php $sasaranDipilih = old('sasaran', $jadwal->sasaran); @endphp
                        <div>
                            <span class="block text-xs font-semibold text-forest-100 mb-2.5">
                                Sasaran Pelayanan <span class="text-mint-400">*</span>
                            </span>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach(['Semua', 'Balita', 'Ibu Hamil', 'Lansia'] as $opsiSasaran)
                                    <label class="cursor-pointer">
                                        <input
                                            type="radio"
                                            name="sasaran"
                                            value="{{ $opsiSasaran }}"
                                            {{ $sasaranDipilih === $opsiSasaran ? 'checked' : '' }}
                                            class="peer sr-only"
                                        >
                                        <span class="inline-block px-4 py-2 rounded-full text-xs font-semibold border border-forest-700 bg-forest-900/75 text-forest-200 hover:border-forest-200/40 peer-checked:bg-mint-400 peer-checked:text-forest-950 peer-checked:border-mint-400 transition">
                                            {{ $opsiSasaran }}
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Tanggal, Jam Mulai & Lokasi -->
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            <div>
                                <label for="tgl_kegiatan" class="block text-xs font-semibold text-forest-100 mb-1">
                                    Tanggal <span class="text-mint-400">*</span>
                                </label>
                                <input
                                    id="tgl_kegiatan"
                                    type="date"
                                    name="tgl_kegiatan"
                                    value="{{ old('tgl_kegiatan', \Carbon\Carbon::parse($jadwal->tgl_kegiatan)->format('Y-m-d')) }}"
                                    required
                                    class="w-full bg-forest-900/40 border-0 border-b-2 border-forest-700 focus:border-mint-400 focus:outline-none px-2 py-2 text-sm text-white transition"
                                >
                            </div>

                            <div>
                                <label for="jam_mulai" class="block text-xs font-semibold text-forest-100 mb-1">
                                    Jam Mulai
                                </label>
                                <input
                                    id="jam_mulai"
                                    type="time"
                                    name="jam_mulai"
                                    value="{{ old('jam_mulai', $jadwal->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '') }}"
                                    class="w-full bg-forest-900/40 border-0 border-b-2 border-forest-700 focus:border-mint-400 focus:outline-none px-2 py-2 text-sm text-white transition"
                                >
                            </div>

                            <div>
                                <label for="lokasi" class="block text-xs font-semibold text-forest-100 mb-1">
                                    Lokasi <span class="text-mint-400">*</span>
                                </label>
                                <input
                                    id="lokasi"
                                    type="text"
                                    name="lokasi"
                                    value="{{ old('lokasi', $jadwal->lokasi) }}"
                                    required
                                    class="w-full bg-forest-900/40 border-0 border-b-2 border-forest-700 focus:border-mint-400 focus:outline-none px-2 py-2 text-sm text-white transition"
                                >
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div>
                            <label for="keterangan" class="block text-xs font-semibold text-forest-100 mb-1.5">
                                Keterangan <span class="text-forest-200/60 font-normal">(opsional)</span>
                            </label>
                            <textarea
                                id="keterangan"
                                name="keterangan"
                                rows="3"
                                class="w-full rounded-xl bg-forest-900/75 border border-forest-700 focus:border-mint-400 focus:outline-none p-3.5 text-sm text-white transition"
                            >{{ old('keterangan', $jadwal->keterangan) }}</textarea>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="pt-4 border-t border-forest-700/70 flex items-center justify-end gap-3">
                            <a href="{{ route('jadwal.index') }}" class="px-4 py-2.5 rounded-xl bg-forest-900/60 hover:bg-forest-700 border border-forest-700 text-xs sm:text-sm font-medium text-forest-200 hover:text-white transition">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-mint-400 hover:bg-mint-300 text-forest-950 text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-forest-700/60 py-4 text-xs text-forest-200/70">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <span>&copy; {{ date('Y') }} Portal Posyandu</span>
            <span>Jadwal &bull; Kader</span>
        </div>
    </footer>

</body>
</html>