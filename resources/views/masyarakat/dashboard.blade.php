@extends('layouts.masyarakat')

@section('title', 'Dashboard Masyarakat — Posyandu Desa Lawang Pirak')

@section('content')
    <!-- Hero Banner Jadwal Terdekat -->
    <section class="rounded-3xl bg-gradient-to-br from-emerald-800 via-emerald-900 to-teal-950 text-white p-6 sm:p-8 shadow-xl relative overflow-hidden">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            @if(isset($jadwalTerdekat) && $jadwalTerdekat)
                @php
                    $hariLagi = now()->startOfDay()->diffInDays(\Carbon\Carbon::parse($jadwalTerdekat->tgl_kegiatan)->startOfDay(), false);
                    $badgeWaktu = $hariLagi === 0 ? 'Hari Ini!' : ($hariLagi === 1 ? 'Besok' : $hariLagi . ' Hari Lagi');
                @endphp
                <div class="space-y-2.5 max-w-2xl">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-emerald-400/20 border border-emerald-300/30 text-emerald-200 text-xs font-bold">
                            Jadwal Terdekat &bull; {{ $badgeWaktu }}
                        </span>
                        @if($jadwalTerdekat->status_sinkron === 'Tersinkronisasi')
                            <span class="px-3 py-1 rounded-full bg-white/10 text-emerald-100 text-xs font-semibold">
                                Siap Dilaksanakan (Bidan &amp; Kader)
                            </span>
                        @endif
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $jadwalTerdekat->judul_kegiatan }}</h1>
                    <div class="flex flex-wrap gap-x-5 gap-y-1 text-xs sm:text-sm text-emerald-100/90">
                        <span>Tanggal: <strong class="text-white">{{ \Carbon\Carbon::parse($jadwalTerdekat->tgl_kegiatan)->translatedFormat('l, d F Y') }}</strong></span>
                        <span>Waktu: <strong class="text-white">{{ $jadwalTerdekat->jam_mulai ? substr($jadwalTerdekat->jam_mulai, 0, 5) . ' WIB' : 'Fleksibel' }}</strong></span>
                        <span>Sasaran: <strong class="text-white">{{ $jadwalTerdekat->sasaran }}</strong></span>
                        <span>Lokasi: <strong class="text-white">{{ $jadwalTerdekat->lokasi }}</strong></span>
                    </div>
                    @if(!empty($jadwalTerdekat->keterangan))
                        <p class="text-xs text-emerald-100/80 pt-1">{{ $jadwalTerdekat->keterangan }}</p>
                    @endif
                </div>
                <div class="flex flex-wrap gap-3 shrink-0">
                    <a href="{{ route('masyarakat.jadwal') }}" class="px-5 py-2.5 rounded-xl bg-emerald-400 hover:bg-emerald-300 text-emerald-950 text-xs sm:text-sm font-bold transition shadow-sm">
                        Semua Jadwal ({{ $jumlahJadwalAktif ?? 1 }}) &rarr;
                    </a>
                    <a href="{{ route('masyarakat.edukasi') }}" class="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 text-xs sm:text-sm font-semibold transition">
                        Panduan Posyandu
                    </a>
                </div>
            @else
                <div class="space-y-2">
                    <span class="px-3 py-1 rounded-full bg-white/10 text-emerald-100 text-xs font-bold">Portal Posyandu Desa Lawang Pirak</span>
                    <h1 class="text-2xl sm:text-3xl font-bold">Pantau Kesehatan Keluarga Secara Mandiri</h1>
                    <p class="text-sm text-emerald-100/85">Belum ada jadwal kegiatan posyandu mendatang. Cek arsip jadwal atau lihat riwayat kesehatan keluarga Anda.</p>
                </div>
                <a href="{{ route('masyarakat.jadwal') }}" class="px-5 py-2.5 rounded-xl bg-emerald-400 text-emerald-950 text-sm font-bold shrink-0">
                    Cek Jadwal Kegiatan
                </a>
            @endif
        </div>
    </section>

    <!-- Pengingat / Tindak Lanjut Bidan jika ada -->
    @if(!empty($pengingatBidan))
        <section class="rounded-2xl bg-amber-50 border border-amber-200 p-5 space-y-3 shadow-sm">
            <div class="flex items-center justify-between gap-2">
                <h2 class="text-sm font-bold text-amber-900">Perhatian &amp; Anjuran Tindak Lanjut dari Bidan</h2>
                <a href="{{ route('masyarakat.riwayat') }}" class="text-xs font-bold text-amber-800 hover:underline">Lihat Detail &rarr;</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($pengingatBidan as $alert)
                    <div class="bg-white rounded-xl border border-amber-200 p-3.5 text-xs space-y-1">
                        <div class="flex items-center justify-between">
                            <strong class="text-slate-900 text-sm">{{ $alert['nama'] }} ({{ $alert['kategori'] }})</strong>
                            <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 font-bold">{{ $alert['status'] }}</span>
                        </div>
                        <p class="text-slate-600">{{ $alert['pesan'] ?: 'Mohon perhatikan jadwal kontrol berikutnya bersama Bidan.' }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Ringkasan 3 Kelompok Sasaran Keluarga -->
    @php
        $balitaUtama = isset($balitas) ? $balitas->first() : null;
        $ibuUtama = isset($ibuHamils) ? $ibuHamils->first() : null;
        $lansiaUtama = isset($lansias) ? $lansias->first() : null;
    @endphp

    <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Kartu Balita -->
        <div class="bg-white p-6 rounded-2xl border border-emerald-100 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Tumbuh Kembang</span>
                        <h3 class="font-bold text-slate-900 text-base">Data Balita</h3>
                    </div>
                    <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $balitaUtama ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-500' }}">
                        {{ $balitaUtama ? $balitas->count() . ' Terdaftar' : 'Belum Tertaut' }}
                    </span>
                </div>

                @if($balitaUtama)
                    @php $lastTimbang = $balitaUtama->penimbangans->first(); @endphp
                    <div class="space-y-2.5 text-sm text-slate-600">
                        <div class="flex justify-between"><span>Nama Balita</span><strong class="text-slate-900">{{ $balitaUtama->nama_balita }}</strong></div>
                        <div class="flex justify-between"><span>Usia</span><strong class="text-slate-900">{{ $balitaUtama->umur_bulan }} Bulan</strong></div>
                        <div class="flex justify-between"><span>BB / TB Terakhir</span><strong class="text-slate-900">{{ $lastTimbang ? $lastTimbang->berat_badan . ' kg / ' . $lastTimbang->tinggi_badan . ' cm' : '-' }}</strong></div>
                        <div class="flex justify-between pt-2.5 border-t border-slate-100">
                            <span>Status Gizi</span>
                            <strong class="text-emerald-700">{{ $lastTimbang?->pemeriksaanBidan?->status_bb_tb ?? 'Menunggu Evaluasi' }}</strong>
                        </div>
                    </div>
                @else
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">Belum ada data balita yang tertaut. Gunakan formulir NIK di bawah untuk menautkan data anak Anda.</p>
                @endif
            </div>
            <a href="{{ route('masyarakat.riwayat') }}" class="inline-flex items-center justify-center py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-bold transition">
                Lihat Grafik KMS &amp; Riwayat &rarr;
            </a>
        </div>

        <!-- Kartu Ibu Hamil -->
        <div class="bg-white p-6 rounded-2xl border border-emerald-100 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-blue-600">Kesehatan Ibu</span>
                        <h3 class="font-bold text-slate-900 text-base">Data Ibu Hamil</h3>
                    </div>
                    <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $ibuUtama ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-slate-100 text-slate-500' }}">
                        {{ $ibuUtama ? 'Aktif' : 'Belum Tertaut' }}
                    </span>
                </div>

                @if($ibuUtama)
                    @php
                        $lastIbu = $ibuUtama->pemeriksaans->first();
                        $mingguHamil = $ibuUtama->hpht ? (int) floor(\Carbon\Carbon::parse($ibuUtama->hpht)->diffInDays(now()) / 7) : null;
                    @endphp
                    <div class="space-y-2.5 text-sm text-slate-600">
                        <div class="flex justify-between"><span>Nama Ibu</span><strong class="text-slate-900">{{ $ibuUtama->nama_ibu }}</strong></div>
                        <div class="flex justify-between"><span>Usia Kehamilan</span><strong class="text-slate-900">{{ $mingguHamil ? $mingguHamil . ' Minggu' : '-' }}</strong></div>
                        <div class="flex justify-between"><span>Perkiraan Lahir (HPL)</span><strong class="text-slate-900">{{ $ibuUtama->hpl ? $ibuUtama->hpl->translatedFormat('d M Y') : '-' }}</strong></div>
                        <div class="flex justify-between pt-2.5 border-t border-slate-100">
                            <span>Periksa Terakhir</span>
                            <strong class="text-blue-700">{{ $lastIbu ? 'TD ' . $lastIbu->tekanan_darah . ' | LILA ' . $lastIbu->lila . ' cm' : 'Belum diperiksa' }}</strong>
                        </div>
                    </div>
                @else
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">Belum ada data ibu hamil yang tertaut ke akun Anda.</p>
                @endif
            </div>
            <a href="{{ route('masyarakat.riwayat') }}" class="inline-flex items-center justify-center py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-800 text-xs font-bold transition">
                Lihat Riwayat Kehamilan &rarr;
            </a>
        </div>

        <!-- Kartu Lansia -->
        <div class="bg-white p-6 rounded-2xl border border-emerald-100 shadow-sm flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Kesehatan Lansia</span>
                        <h3 class="font-bold text-slate-900 text-base">Data Lansia</h3>
                    </div>
                    <span class="text-xs px-2.5 py-1 rounded-full font-semibold {{ $lansiaUtama ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-100 text-slate-500' }}">
                        {{ $lansiaUtama ? 'Aktif' : 'Belum Tertaut' }}
                    </span>
                </div>

                @if($lansiaUtama)
                    @php $lastLansia = $lansiaUtama->pemeriksaans->first(); @endphp
                    <div class="space-y-2.5 text-sm text-slate-600">
                        <div class="flex justify-between"><span>Nama Lansia</span><strong class="text-slate-900">{{ $lansiaUtama->nama_lansia }}</strong></div>
                        <div class="flex justify-between"><span>Usia</span><strong class="text-slate-900">{{ $lansiaUtama->umur_tahun }} Tahun</strong></div>
                        <div class="flex justify-between"><span>Tekanan Darah</span><strong class="text-slate-900">{{ $lastLansia ? $lastLansia->tekanan_darah : '-' }}</strong></div>
                        <div class="flex justify-between pt-2.5 border-t border-slate-100">
                            <span>Gula Darah</span>
                            <strong class="text-indigo-700">{{ $lastLansia && $lastLansia->gula_darah ? $lastLansia->gula_darah . ' mg/dL' : '-' }}</strong>
                        </div>
                    </div>
                @else
                    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">Belum ada data lansia yang tertaut ke akun Anda.</p>
                @endif
            </div>
            <a href="{{ route('masyarakat.riwayat') }}" class="inline-flex items-center justify-center py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-800 text-xs font-bold transition">
                Lihat Riwayat Lansia &rarr;
            </a>
        </div>
    </section>

    <!-- Checklist Persiapan & Tautkan NIK -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4 bg-white p-6 rounded-2xl border border-emerald-100 shadow-sm space-y-3">
            <h3 class="font-bold text-slate-900 text-base">Persiapan Datang ke Posyandu</h3>
            <ul class="space-y-2.5 text-xs sm:text-sm text-slate-600">
                <li class="flex items-start gap-2"><span class="text-emerald-600 font-bold">&#10003;</span> Bawa <strong>Buku KIA / KMS</strong> setiap kali penimbangan atau pemeriksaan.</li>
                <li class="flex items-start gap-2"><span class="text-emerald-600 font-bold">&#10003;</span> Pastikan anak memakai pakaian ringan saat ditimbang.</li>
                <li class="flex items-start gap-2"><span class="text-emerald-600 font-bold">&#10003;</span> Catat keluhan kesehatan untuk dikonsultasikan langsung dengan Bidan.</li>
            </ul>
            <a href="{{ route('masyarakat.edukasi') }}" class="inline-block text-xs font-bold text-emerald-700 hover:underline pt-1">
                Baca Panduan Lengkap 5 Meja Posyandu &rarr;
            </a>
        </div>

        @auth
            <div class="lg:col-span-8 bg-white p-6 rounded-2xl border border-emerald-100 shadow-sm space-y-4">
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Tautkan Data Anak / Diri Sendiri / Orang Tua via NIK</h3>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Masukkan kategori sasaran, NIK (16 digit), dan tanggal lahir sesuai data yang sudah didaftarkan oleh Kader Posyandu.
                    </p>
                </div>

                <form action="{{ route('masyarakat.tautkan') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
                    @csrf
                    <div>
                        <label for="kategori" class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                        <select id="kategori" name="kategori" required class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                            <option value="balita" {{ old('kategori') === 'balita' ? 'selected' : '' }}>Balita</option>
                            <option value="ibu_hamil" {{ old('kategori') === 'ibu_hamil' ? 'selected' : '' }}>Ibu Hamil</option>
                            <option value="lansia" {{ old('kategori') === 'lansia' ? 'selected' : '' }}>Lansia</option>
                        </select>
                    </div>
                    <div>
                        <label for="nik" class="block text-xs font-semibold text-slate-600 mb-1">NIK (16 Digit)</label>
                        <input id="nik" type="text" name="nik" maxlength="16" value="{{ old('nik') }}" required placeholder="16 digit NIK"
                               class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    </div>
                    <div>
                        <label for="tgl_lahir" class="block text-xs font-semibold text-slate-600 mb-1">Tanggal Lahir</label>
                        <input id="tgl_lahir" type="date" name="tgl_lahir" value="{{ old('tgl_lahir') }}" required
                               class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm">
                    </div>
                    <div>
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition cursor-pointer">
                            Tautkan Data
                        </button>
                    </div>
                </form>
            </div>
        @endauth
    </section>
@endsection
