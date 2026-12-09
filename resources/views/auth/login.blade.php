<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Portal Posyandu</title>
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
<body class="bg-canopy-900 text-canopy-50 antialiased min-h-screen flex flex-col justify-between selection:bg-canopy-400 selection:text-canopy-950">

    <!-- Header Ringkas -->
    <header class="bg-canopy-950/90 border-b border-canopy-700/70">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-canopy-600 text-white flex items-center justify-center font-bold text-sm border border-canopy-400/30">
                    PY
                </span>
                <div class="leading-tight text-left">
                    <span class="block font-bold text-white text-sm sm:text-base">Portal Posyandu</span>
                    <span class="hidden sm:block text-[11px] text-canopy-200/80">Kesehatan Keluarga Umum</span>
                </div>
            </a>

            <div class="flex items-center gap-3 text-sm font-medium">
                <a href="{{ url('/') }}" class="text-canopy-100 hover:text-white transition">
                    Beranda
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-canopy-700 text-white border border-canopy-600/70 hover:bg-canopy-600 transition">
                        Daftar
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Konten Utama Login -->
    <main class="flex-1 flex items-center justify-center px-4 py-12 bg-gradient-to-b from-canopy-800/80 to-canopy-900">
        <div class="w-full max-w-md bg-canopy-800/95 border border-canopy-700 rounded-3xl p-6 sm:p-8 shadow-xl space-y-6">

            <div class="space-y-1.5 text-left">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-canopy-700/80 border border-canopy-400/30 text-canopy-100 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-canopy-200"></span>
                    Akses Akun Posyandu
                </span>
                <h1 class="text-2xl font-bold text-white pt-1">Masuk ke Akun Anda</h1>
                <p class="text-xs sm:text-sm text-canopy-200/80">
                    Silakan masukkan email dan kata sandi untuk melanjutkan ke dashboard.
                </p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="p-3.5 rounded-xl bg-canopy-700/80 border border-canopy-400/40 text-canopy-50 text-xs sm:text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4 text-left">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-canopy-100 mb-1.5">
                        Email
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="nama@email.com"
                        class="w-full rounded-xl bg-canopy-950/80 border border-canopy-600/80 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white placeholder-canopy-200/40"
                    >
                    @error('email')
                        <p class="text-xs text-rose-300 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-canopy-100 mb-1.5">
                        Kata Sandi
                    </label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-xl bg-canopy-950/80 border border-canopy-600/80 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white placeholder-canopy-200/40"
                    >
                    @error('password')
                        <p class="text-xs text-rose-300 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between gap-3 pt-1 text-xs">
                    <label for="remember_me" class="inline-flex items-center gap-2 text-canopy-100/90 cursor-pointer select-none">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            class="rounded border-canopy-600 bg-canopy-950 text-canopy-400 focus:ring-0"
                        >
                        <span>Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-canopy-200 hover:text-white underline transition">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>

                <!-- Tombol Masuk -->
                <div class="pt-2">
                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-canopy-600 hover:bg-canopy-400 text-white hover:text-canopy-950 font-bold text-sm transition cursor-pointer">
                        Masuk
                    </button>
                </div>
            </form>

            @if (Route::has('register'))
                <div class="pt-4 border-t border-canopy-700/80 text-center text-xs text-canopy-200/85">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-white hover:underline">
                        Daftar sekarang
                    </a>
                </div>
            @endif

        </div>
    </main>

    <!-- Footer Ringkas -->
    <footer class="bg-canopy-950 text-canopy-200/75 text-xs py-4 border-t border-canopy-800">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
            <span>&copy; {{ date('Y') }} Portal Posyandu</span>
            <span>Layanan Kesehatan Ibu, Anak & Lansia</span>
        </div>
    </footer>

</body>
</html>