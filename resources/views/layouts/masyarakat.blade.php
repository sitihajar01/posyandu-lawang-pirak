<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Masyarakat — Posyandu Desa Lawang Pirak')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body class="bg-emerald-50/40 font-sans text-slate-800 min-h-screen flex flex-col justify-between antialiased">

    <header class="bg-white/95 backdrop-blur border-b border-emerald-100 sticky top-0 z-30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-wrap justify-between items-center gap-4">
            <div class="flex flex-wrap items-center gap-6">
                <a href="{{ route('masyarakat.dashboard') }}" class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-600 to-teal-700 text-white flex items-center justify-center font-extrabold text-sm shadow-sm">
                        PY
                    </span>
                    <div class="leading-tight">
                        <span class="block text-base sm:text-lg font-bold text-slate-900">Posyandu Lawang Pirak</span>
                        <span class="hidden sm:block text-[11px] text-emerald-700 font-medium">Portal Keluarga &amp; Kesehatan Warga</span>
                    </div>
                </a>

                <nav class="flex flex-wrap items-center gap-4 sm:gap-5 text-xs sm:text-sm font-medium">
                    <a href="{{ route('masyarakat.dashboard') }}"
                       class="{{ request()->routeIs('masyarakat.dashboard') || request()->routeIs('prototype.masyarakat') ? 'text-emerald-700 font-bold border-b-2 border-emerald-600' : 'text-slate-600 hover:text-emerald-700' }} pb-1 transition">
                        Dashboard
                    </a>
                    <a href="{{ route('masyarakat.jadwal') }}"
                       class="{{ request()->routeIs('masyarakat.jadwal') ? 'text-emerald-700 font-bold border-b-2 border-emerald-600' : 'text-slate-600 hover:text-emerald-700' }} pb-1 transition">
                        Jadwal Kegiatan
                    </a>
                    <a href="{{ route('masyarakat.riwayat') }}"
                       class="{{ request()->routeIs('masyarakat.riwayat') ? 'text-emerald-700 font-bold border-b-2 border-emerald-600' : 'text-slate-600 hover:text-emerald-700' }} pb-1 transition">
                        Data &amp; Riwayat
                    </a>
                    <a href="{{ route('masyarakat.edukasi') }}"
                       class="{{ request()->routeIs('masyarakat.edukasi') ? 'text-emerald-700 font-bold border-b-2 border-emerald-600' : 'text-slate-600 hover:text-emerald-700' }} pb-1 transition">
                        Info &amp; Edukasi
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <span class="text-xs bg-emerald-50 text-emerald-800 border border-emerald-200 font-semibold px-3 py-1 rounded-full">
                        {{ Auth::user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs sm:text-sm text-slate-600 hover:bg-rose-50 hover:text-rose-700 font-medium transition cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs sm:text-sm font-semibold hover:bg-emerald-700 transition">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-7">
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-medium shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm space-y-1 shadow-sm">
                <p class="font-bold">Periksa kembali data yang dimasukkan:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-emerald-100 py-5 text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-2">
            <span>&copy; {{ date('Y') }} Posyandu Desa Lawang Pirak</span>
            <span>Portal Informasi Jadwal &amp; Pemantauan Kesehatan Keluarga</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
