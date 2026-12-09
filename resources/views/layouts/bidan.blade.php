<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Bidan — Portal Posyandu')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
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
    <style>
        @media print {
            header, footer, .no-print { display: none !important; }
            body { background: #ffffff !important; color: #111827 !important; }
            .print-card { background: #ffffff !important; color: #111827 !important; border-color: #d1d5db !important; }
            .print-text-dark { color: #111827 !important; }
        }
    </style>
</head>
<body class="bg-canopy-900 text-canopy-50 antialiased min-h-screen flex flex-col justify-between selection:bg-canopy-400 selection:text-canopy-950">

    <header class="bg-canopy-950/95 backdrop-blur border-b border-canopy-700/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ route('bidan.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-canopy-400 to-canopy-500 text-canopy-950 flex items-center justify-center font-extrabold text-sm shadow-sm">
                        BD
                    </span>
                    <div class="leading-tight text-left">
                        <span class="block font-bold text-white text-sm sm:text-base">Portal Posyandu</span>
                        <span class="hidden sm:block text-[11px] text-canopy-200/80">@yield('subtitle', 'Ruang Klinis Bidan')</span>
                    </div>
                </a>

                <nav class="flex flex-wrap items-center gap-3 sm:gap-5 text-xs sm:text-sm font-medium">
                    <a href="{{ route('bidan.dashboard') }}"
                       class="{{ request()->routeIs('bidan.dashboard') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Dashboard
                    </a>
                    <a href="{{ route('pemeriksaan-bidan.index') }}"
                       class="{{ request()->routeIs('pemeriksaan-bidan.*') || request()->routeIs('bidan.ibu-hamil.*') || request()->routeIs('bidan.lansia.*') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Verifikasi &amp; Pemeriksaan
                    </a>
                    <a href="{{ route('bidan.sasaran.index') }}"
                       class="{{ request()->routeIs('bidan.sasaran.*') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Data Sasaran
                    </a>
                    <a href="{{ route('bidan.rujukan.index') }}"
                       class="{{ request()->routeIs('bidan.rujukan.*') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Kasus &amp; Rujukan
                    </a>
                    <a href="{{ route('bidan.jadwal.index') }}"
                       class="{{ request()->routeIs('bidan.jadwal.*') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Sinkronisasi Jadwal
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-xs bg-canopy-800 text-canopy-200 border border-canopy-700 font-semibold px-3 py-1 rounded-full">
                    Bidan: {{ Auth::user()->name ?? 'Tenaga Kesehatan' }}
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

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-7">
        @if(session('success'))
            <div class="no-print p-4 rounded-2xl bg-canopy-800 border border-canopy-400/50 text-canopy-100 text-xs sm:text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="no-print p-4 rounded-2xl bg-rose-950/80 border border-rose-500/40 text-rose-100 text-xs sm:text-sm space-y-1">
                <p class="font-bold">Periksa kembali data yang diinput:</p>
                <ul class="list-disc list-inside space-y-0.5 text-rose-200">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-canopy-950 text-canopy-200/75 text-xs py-4 border-t border-canopy-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
            <span>&copy; {{ date('Y') }} Portal Posyandu Desa Lawang Pirak</span>
            <span>Panel Bidan &bull; Validasi, Evaluasi Klinis &amp; Tindak Lanjut Kesehatan</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
