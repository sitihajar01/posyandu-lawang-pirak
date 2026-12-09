<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Jadwal — Portal Posyandu</title>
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

                <nav class="flex items-center gap-5 text-sm font-medium">
                    <a href="{{ route('kader.dashboard') }}" class="text-canopy-200/80 hover:text-white pb-1 transition">
                        Dashboard
                    </a>
                    <a href="{{ route('jadwal.index') }}" class="text-canopy-400 font-semibold border-b-2 border-canopy-400 pb-1">
                        Jadwal Posyandu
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
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Kolom Kiri: Card Tombol Kembali Terpisah Rapi + Judul + Panduan -->
            <aside class="lg:col-span-4 space-y-6 text-left">
                <!-- Card Tombol Kembali dengan Ikon -->
                <a
                    href="{{ route('jadwal.index') }}"
                    class="group flex items-center justify-between gap-3 w-full rounded-2xl bg-canopy-800/95 hover:bg-canopy-800 border border-canopy-700 hover:border-canopy-400/60 px-4 py-3.5 transition shadow-md"
                >
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-canopy-950 group-hover:bg-canopy-500 text-canopy-400 group-hover:text-canopy-950 border border-canopy-700 flex items-center justify-center transition shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                            </svg>
                        </span>
                        <div>
                            <span class="block text-xs sm:text-sm font-bold text-white group-hover:text-canopy-200 transition">
                                Kembali ke Jadwal
                            </span>
                            <span class="block text-[11px] text-canopy-200/70">
                                Lihat semua agenda posyandu
                            </span>
                        </div>
                    </div>
                    <span class="text-xs text-canopy-400 group-hover:translate-x-0.5 transition">&rarr;</span>
                </a>

                <!-- Judul & Deskripsi -->
                <div class="space-y-2.5 pt-1">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-canopy-500/15 text-canopy-200 border border-canopy-400/30">
                        Agenda Baru
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-bold text-white leading-tight tracking-tight">
                        Tambah Jadwal Posyandu
                    </h1>
                    <p class="text-xs sm:text-sm text-canopy-200/80 leading-relaxed">
                        Lengkapi detail kegiatan posyandu baru agar tampil di dashboard kader dan ringkasan jadwal.
                    </p>
                </div>

                <!-- Card Catatan Pengisian -->
                <div class="rounded-2xl bg-canopy-800/90 border border-canopy-700 p-5 space-y-3 text-xs">
                    <p class="font-bold uppercase tracking-wider text-canopy-400">Catatan Pengisian</p>
                    <ul class="space-y-2.5 text-canopy-100/85 leading-relaxed">
                        <li>&bull; Pilih <strong>Sasaran</strong> sesuai kelompok peserta kegiatan.</li>
                        <li>&bull; Masukkan <strong>Tanggal</strong> dan <strong>Lokasi</strong> pelaksanaan yang jelas.</li>
                        <li>&bull; <strong>Jam Mulai</strong> dan <strong>Keterangan</strong> bersifat opsional.</li>
                    </ul>
                </div>
            </aside>

            <!-- Kolom Kanan: Card Form Tambah Jadwal -->
            <section class="lg:col-span-8 bg-canopy-800/95 border border-canopy-700 rounded-3xl overflow-hidden shadow-xl text-left">
                <div class="px-6 sm:px-8 py-4 bg-canopy-950/70 border-b border-canopy-700/80 flex items-center justify-between gap-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-canopy-400">
                        Formulir Jadwal Baru
                    </span>
                    <span class="text-xs text-canopy-200/70">
                        Wajib isi bertanda *
                    </span>
                </div>

                <div class="p-6 sm:p-8">
                    @if ($errors->any())
                        <div class="mb-6 p-4 rounded-xl bg-rose-950/80 border border-rose-500/40 text-rose-100 text-xs sm:text-sm space-y-1">
                            <p class="font-bold">Periksa kembali data yang diinput:</p>
                            <ul class="list-disc list-inside space-y-0.5 text-rose-200">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('jadwal.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Judul Kegiatan -->
                        <div>
                            <label for="judul_kegiatan" class="block text-xs font-semibold text-canopy-100 mb-1.5">
                                Judul Kegiatan <span class="text-canopy-400">*</span>
                            </label>
                            <input
                                id="judul_kegiatan"
                                type="text"
                                name="judul_kegiatan"
                                value="{{ old('judul_kegiatan') }}"
                                required
                                placeholder="Contoh: Pelayanan Posyandu Rutin Bulanan"
                                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white placeholder-canopy-200/35 transition"
                            >
                        </div>

                        <!-- Sasaran & Tanggal Kegiatan -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="sasaran" class="block text-xs font-semibold text-canopy-100 mb-1.5">
                                    Sasaran <span class="text-canopy-400">*</span>
                                </label>
                                @php $sasaranLama = old('sasaran', 'Balita'); @endphp
                                <select
                                    id="sasaran"
                                    name="sasaran"
                                    required
                                    class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white transition"
                                >
                                    <option value="Balita" {{ $sasaranLama === 'Balita' ? 'selected' : '' }}>Balita</option>
                                    <option value="Ibu Hamil" {{ $sasaranLama === 'Ibu Hamil' ? 'selected' : '' }}>Ibu Hamil</option>
                                    <option value="Lansia" {{ $sasaranLama === 'Lansia' ? 'selected' : '' }}>Lansia</option>
                                    <option value="Semua" {{ $sasaranLama === 'Semua' ? 'selected' : '' }}>Semua</option>
                                </select>
                            </div>

                            <div>
                                <label for="tgl_kegiatan" class="block text-xs font-semibold text-canopy-100 mb-1.5">
                                    Tanggal Kegiatan <span class="text-canopy-400">*</span>
                                </label>
                                <input
                                    id="tgl_kegiatan"
                                    type="date"
                                    name="tgl_kegiatan"
                                    value="{{ old('tgl_kegiatan') }}"
                                    required
                                    class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white transition"
                                >
                            </div>
                        </div>

                        <!-- Jam Mulai & Lokasi -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="jam_mulai" class="block text-xs font-semibold text-canopy-100 mb-1.5">
                                    Jam Mulai <span class="text-canopy-200/60 font-normal">(Opsional)</span>
                                </label>
                                <input
                                    id="jam_mulai"
                                    type="time"
                                    name="jam_mulai"
                                    value="{{ old('jam_mulai') }}"
                                    class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white transition"
                                >
                            </div>

                            <div>
                                <label for="lokasi" class="block text-xs font-semibold text-canopy-100 mb-1.5">
                                    Lokasi <span class="text-canopy-400">*</span>
                                </label>
                                <input
                                    id="lokasi"
                                    type="text"
                                    name="lokasi"
                                    value="{{ old('lokasi') }}"
                                    required
                                    placeholder="Contoh: Pos Pelayanan / Aula Pertemuan"
                                    class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white placeholder-canopy-200/35 transition"
                                >
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div>
                            <label for="keterangan" class="block text-xs font-semibold text-canopy-100 mb-1.5">
                                Keterangan <span class="text-canopy-200/60 font-normal">(Opsional)</span>
                            </label>
                            <textarea
                                id="keterangan"
                                name="keterangan"
                                rows="3"
                                placeholder="Catatan tambahan untuk peserta atau kader..."
                                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none p-3.5 text-sm text-white placeholder-canopy-200/35 transition"
                            >{{ old('keterangan') }}</textarea>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="pt-4 border-t border-canopy-700/70 flex items-center justify-end gap-3">
                            <a href="{{ route('jadwal.index') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/60 hover:bg-canopy-700 border border-canopy-700 text-xs sm:text-sm font-medium text-canopy-200 hover:text-white transition">
                                Batal
                            </a>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                                Simpan Jadwal
                            </button>
                        </div>
                    </form>
                </div>
            </section>

        </div>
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