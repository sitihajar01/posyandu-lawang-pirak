<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Posyandu — Layanan Kesehatan Ibu, Anak & Lansia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        canopy: {
                            50: '#E7F3EE',
                            100: '#C5E2D6',
                            200: '#8EC5AF',
                            400: '#49987A',
                            600: '#24634D',
                            700: '#1A4B3A',
                            800: '#13362A',
                            900: '#0D261D',
                            950: '#081A14',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-canopy-900 text-canopy-50 antialiased selection:bg-canopy-400 selection:text-canopy-950">

    <!-- Top Navigation Bar -->
    <header class="bg-canopy-950/90 backdrop-blur border-b border-canopy-700/70 sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="#beranda" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-canopy-600 text-white flex items-center justify-center font-bold text-sm border border-canopy-400/30">
                    PY
                </span>
                <div class="leading-tight text-left">
                    <span class="block font-bold text-white text-sm sm:text-base">Portal Posyandu</span>
                    <span class="hidden sm:block text-[11px] text-canopy-200/80">Kesehatan Keluarga Umum</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-canopy-100/80">
                <a href="#layanan" class="hover:text-white transition">Layanan</a>
                <a href="#jadwal" class="hover:text-white transition">Jadwal</a>
                <a href="#alur" class="hover:text-white transition">Alur Daftar</a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-xl bg-canopy-600 text-white text-sm font-semibold hover:bg-canopy-400 hover:text-canopy-950 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl text-canopy-100 hover:bg-canopy-800 text-sm font-semibold transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-canopy-600 text-white text-sm font-semibold hover:bg-canopy-400 hover:text-canopy-950 transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero Section (Satu Gambar di Atas, Tanpa Tulisan di Dalam Gambar) -->
    <section id="beranda" class="bg-gradient-to-b from-canopy-800 to-canopy-900 border-b border-canopy-700/60">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-5 text-left">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-canopy-700/80 border border-canopy-400/30 text-canopy-100 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-canopy-200"></span>
                    Portal Pelayanan Kesehatan Umum
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-bold text-white leading-[1.15] tracking-tight">
                    Pemantauan Posyandu <span class="text-canopy-200">Terpadu</span> untuk Ibu, Anak & Lansia
                </h1>

                <p class="text-sm sm:text-base text-canopy-100/85 leading-relaxed">
                    Jelajahi informasi layanan kesehatan, lihat jadwal kegiatan yang tersedia, lalu masuk atau daftar akun untuk memantau dan mengelola layanan sesuai peran.
                </p>

                <div class="pt-1 flex flex-wrap items-center gap-3">
                    <a href="{{ route('register') }}" class="px-5 py-3 rounded-xl bg-canopy-600 text-white text-sm font-semibold hover:bg-canopy-400 hover:text-canopy-950 transition">
                        Daftar Akun
                    </a>
                    <a href="{{ route('login') }}" class="px-5 py-3 rounded-xl bg-canopy-800 text-canopy-50 border border-canopy-600/70 text-sm font-semibold hover:bg-canopy-700 transition">
                        Masuk
                    </a>
                    <a href="#jadwal" class="px-3 py-3 text-sm font-semibold text-canopy-200 hover:text-white transition">
                        Lihat Jadwal &darr;
                    </a>
                </div>

                <div class="pt-4 border-t border-canopy-700/80 grid grid-cols-3 gap-4">
                    <div>
                        <p class="text-base font-bold text-white">Umum</p>
                        <p class="text-xs text-canopy-200/75">Terbuka untuk semua</p>
                    </div>
                    <div>
                        <p class="text-base font-bold text-white">Berkala</p>
                        <p class="text-xs text-canopy-200/75">Jadwal & catatan</p>
                    </div>
                    <div>
                        <p class="text-base font-bold text-white">3 Peran</p>
                        <p class="text-xs text-canopy-200/75">Warga, Kader & Bidan</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="bg-canopy-800 p-3 rounded-3xl border border-canopy-700">
                    <div class="rounded-2xl overflow-hidden bg-canopy-950 aspect-[4/3]">
                        <img
                            src="{{ asset('images/hero-posyandu.jpg') }}"
                            alt="Pendampingan kesehatan ibu dan anak"
                            class="w-full h-full object-cover"
                            onerror="if(!this.dataset.fallback){this.dataset.fallback='1';this.src='https://images.unsplash.com/photo-1516627145497-ae6968895b74?auto=format&fit=crop&w=1200&q=85';}else{this.style.display='none';}"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Bagian Layanan -->
    <section id="layanan" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-canopy-700/80 pb-5">
            <div class="text-left">
                <span class="text-xs font-bold uppercase tracking-wider text-canopy-200">Program & Layanan</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-white mt-1">Layanan Utama Posyandu</h2>
            </div>
            <p class="text-sm text-canopy-100/80 max-w-md md:text-right">
                Layanan kesehatan dasar yang disiapkan untuk pencatatan dan pemantauan rutin.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
            <div class="bg-canopy-800/90 rounded-2xl border border-canopy-700 p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="w-9 h-9 rounded-lg bg-canopy-700 text-canopy-100 font-bold text-xs flex items-center justify-center">01</span>
                    <span class="text-xs font-semibold text-canopy-200">Balita</span>
                </div>
                <h3 class="text-lg font-bold text-white">Tumbuh Kembang Anak</h3>
                <p class="text-sm text-canopy-100/80 leading-relaxed">
                    Pencatatan berat badan, tinggi badan, status gizi, serta riwayat kunjungan dan pemeriksaan balita secara rutin.
                </p>
            </div>

            <div class="bg-canopy-800/90 rounded-2xl border border-canopy-700 p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="w-9 h-9 rounded-lg bg-canopy-700 text-canopy-100 font-bold text-xs flex items-center justify-center">02</span>
                    <span class="text-xs font-semibold text-canopy-200">Ibu Hamil</span>
                </div>
                <h3 class="text-lg font-bold text-white">Kesehatan Ibu Hamil</h3>
                <p class="text-sm text-canopy-100/80 leading-relaxed">
                    Informasi jadwal kegiatan posyandu dan catatan pemeriksaan kesehatan selama masa kehamilan.
                </p>
            </div>

            <div class="bg-canopy-800/90 rounded-2xl border border-canopy-700 p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="w-9 h-9 rounded-lg bg-canopy-700 text-canopy-100 font-bold text-xs flex items-center justify-center">03</span>
                    <span class="text-xs font-semibold text-canopy-200">Lansia</span>
                </div>
                <h3 class="text-lg font-bold text-white">Layanan Lansia</h3>
                <p class="text-sm text-canopy-100/80 leading-relaxed">
                    Pemantauan kondisi kesehatan dan informasi kegiatan posyandu bagi lanjut usia secara berkala.
                </p>
            </div>
        </div>
    </section>

    <!-- Bagian Jadwal (Scroll Ke Samping) -->
    <section id="jadwal" class="bg-canopy-800/60 border-y border-canopy-700/80 py-14">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 border-b border-canopy-700/70 pb-5">
                <div class="text-left">
                    <span class="text-xs font-bold uppercase tracking-wider text-canopy-200">Agenda Kegiatan</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-white mt-1">Jadwal Posyandu Mendatang</h2>
                </div>
                <p class="text-xs sm:text-sm text-canopy-200/80 sm:text-right">
                    Geser kartu ke samping untuk melihat jadwal lainnya.
                </p>
            </div>

            @if(isset($jadwalsPublik) && $jadwalsPublik->count() > 0)
                <div class="flex gap-5 overflow-x-auto pb-3 snap-x snap-mandatory">
                    @foreach($jadwalsPublik as $item)
                        <div class="min-w-[300px] sm:min-w-[340px] snap-start rounded-2xl border border-canopy-700 bg-canopy-800 p-5 flex flex-col justify-between gap-4 text-left">
                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-canopy-700 text-canopy-100">
                                        {{ $item->sasaran ?? 'Semua' }}
                                    </span>
                                    <span class="text-xs font-medium text-canopy-200/80">
                                        {{ \Carbon\Carbon::parse($item->tgl_kegiatan)->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="font-bold text-white text-base">{{ $item->judul_kegiatan }}</h3>
                                <p class="text-xs text-canopy-100/85 leading-relaxed">
                                    <strong class="text-white">Lokasi:</strong> {{ $item->lokasi }}
                                    @if(!empty($item->jam_mulai))
                                        <br><strong class="text-white">Waktu:</strong> {{ substr($item->jam_mulai, 0, 5) }} WIB
                                    @endif
                                </p>
                                @if(!empty($item->keterangan))
                                    <p class="text-xs text-canopy-200/75 pt-1">{{ $item->keterangan }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-canopy-600 bg-canopy-800/70 p-8 text-center space-y-1.5">
                    <p class="text-sm font-semibold text-white">Belum Ada Jadwal Terpublikasi</p>
                    <p class="text-xs text-canopy-200/80">
                        Jadwal kegiatan akan tampil otomatis di sini setelah ditambahkan melalui sistem.
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- Alur Penggunaan -->
    <section id="alur" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-8">
        <div class="text-center max-w-xl mx-auto space-y-1.5">
            <span class="text-xs font-bold uppercase tracking-wider text-canopy-200">Langkah Mudah</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-white">Cara Memulai Menggunakan Portal</h2>
            <p class="text-sm text-canopy-100/80">
                Ikuti tiga langkah singkat berikut untuk mulai menggunakan layanan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-left">
            <div class="bg-canopy-800/90 p-6 rounded-2xl border border-canopy-700">
                <span class="inline-flex w-8 h-8 rounded-lg bg-canopy-600 text-white text-xs font-bold items-center justify-center">1</span>
                <h3 class="font-bold text-white mt-3.5">Lihat Layanan & Jadwal</h3>
                <p class="text-sm text-canopy-100/80 mt-1.5 leading-relaxed">
                    Pelajari layanan kesehatan serta jadwal posyandu yang tersedia pada halaman utama.
                </p>
            </div>

            <div class="bg-canopy-800/90 p-6 rounded-2xl border border-canopy-700">
                <span class="inline-flex w-8 h-8 rounded-lg bg-canopy-600 text-white text-xs font-bold items-center justify-center">2</span>
                <h3 class="font-bold text-white mt-3.5">Daftar atau Masuk Akun</h3>
                <p class="text-sm text-canopy-100/80 mt-1.5 leading-relaxed">
                    Gunakan menu <strong>Daftar</strong> untuk membuat akun baru atau <strong>Masuk</strong> bila akun sudah ada.
                </p>
            </div>

            <div class="bg-canopy-800/90 p-6 rounded-2xl border border-canopy-700">
                <span class="inline-flex w-8 h-8 rounded-lg bg-canopy-600 text-white text-xs font-bold items-center justify-center">3</span>
                <h3 class="font-bold text-white mt-3.5">Akses Sesuai Peran</h3>
                <p class="text-sm text-canopy-100/80 mt-1.5 leading-relaxed">
                    Masuk ke dashboard sesuai peran untuk memantau informasi atau mengelola pelayanan.
                </p>
            </div>
        </div>
    </section>

    <!-- Footer Baru (Tanpa Link Menu Navigasi & Tanpa Tombol Daftar/Masuk) -->
    <footer class="bg-canopy-950 text-canopy-100 border-t border-canopy-700/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-left">
            <div class="space-y-1.5">
                <h2 class="text-base font-bold text-white">Portal Posyandu</h2>
                <p class="text-xs sm:text-sm text-canopy-200/80 leading-relaxed">
                    Platform informasi dan pencatatan kegiatan posyandu terbuka untuk umum.
                </p>
            </div>

            <div class="space-y-1.5 md:text-center">
                <p class="text-xs font-bold uppercase tracking-wider text-canopy-200">Cakupan Sasaran</p>
                <p class="text-xs sm:text-sm text-canopy-100/90">
                    Balita &bull; Ibu Hamil &bull; Lansia
                </p>
            </div>

            <div class="space-y-1.5 md:text-right">
                <p class="text-xs font-bold uppercase tracking-wider text-canopy-200">Peran Pengguna</p>
                <p class="text-xs sm:text-sm text-canopy-100/90">
                    Masyarakat &bull; Kader &bull; Bidan
                </p>
            </div>
        </div>

        <div class="bg-black/25 text-canopy-200/75 text-xs py-4 border-t border-canopy-800">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
                <span>&copy; {{ date('Y') }} Portal Posyandu</span>
                <span>Sistem Informasi Pelayanan Posyandu</span>
            </div>
        </div>
    </footer>

</body>
</html>