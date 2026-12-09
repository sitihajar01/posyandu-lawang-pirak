<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Kader — Portal Posyandu')</title>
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
            .print-card { background: #ffffff !important; color: #111827 !important; border-color: #d1d5db !important; box-shadow: none !important; }
            .print-text-dark { color: #111827 !important; }
        }
    </style>
</head>
<body class="bg-canopy-900 text-canopy-50 antialiased min-h-screen flex flex-col justify-between selection:bg-canopy-400 selection:text-canopy-950">

    <header class="bg-canopy-950/95 backdrop-blur border-b border-canopy-700/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ route('kader.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-canopy-400 to-canopy-500 text-canopy-950 flex items-center justify-center font-extrabold text-sm shadow-sm">
                        PY
                    </span>
                    <div class="leading-tight text-left">
                        <span class="block font-bold text-white text-sm sm:text-base">Portal Posyandu</span>
                        <span class="hidden sm:block text-[11px] text-canopy-200/80">@yield('subtitle', 'Ruang Kerja Kader')</span>
                    </div>
                </a>

                <nav class="flex flex-wrap items-center gap-3 sm:gap-5 text-xs sm:text-sm font-medium">
                    <a href="{{ route('kader.dashboard') }}"
                       class="{{ request()->routeIs('kader.dashboard') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Dashboard
                    </a>
                    <a href="{{ route('jadwal.index') }}"
                       class="{{ request()->routeIs('jadwal.*') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Jadwal
                    </a>
                    <a href="{{ route('balita.index') }}"
                       class="{{ request()->routeIs('balita.*') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Balita
                    </a>
                    <a href="{{ route('ibu-hamil.index') }}"
                       class="{{ request()->routeIs('ibu-hamil.*') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Ibu Hamil
                    </a>
                    <a href="{{ route('lansia.index') }}"
                       class="{{ request()->routeIs('lansia.*') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Lansia
                    </a>
                    <a href="{{ route('penimbangan-balita.index') }}"
                       class="{{ request()->routeIs('penimbangan-balita.*') || request()->routeIs('pelayanan-rutin.*') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Penimbangan
                    </a>
                    <a href="{{ route('kader.laporan') }}"
                       class="{{ request()->routeIs('kader.laporan') ? 'text-canopy-400 font-semibold border-b-2 border-canopy-400' : 'text-canopy-200/80 hover:text-white' }} pb-1 transition">
                        Laporan
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-xs bg-canopy-800 text-canopy-200 border border-canopy-700 font-semibold px-3 py-1 rounded-full">
                    Kader: {{ Auth::user()->name ?? 'Petugas' }}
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
            <span>Panel Kader &bull; Operasional, Pendataan &amp; Rekap Bulanan</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
