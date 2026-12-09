@extends('layouts.kader')

@section('title', 'Data Lansia — Kader Posyandu')
@section('subtitle', 'Master Sasaran Lansia')

@section('content')
    <section class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-canopy-700/80 pb-5">
        <div class="space-y-1">
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Data Sasaran Lansia</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Kelola biodata warga lanjut usia serta pencatatan pemeriksaan kesehatan rutin.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('pelayanan-rutin.lansia.create') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/75 hover:bg-canopy-950 text-canopy-100 border border-canopy-700 text-xs sm:text-sm font-semibold transition">
                + Catat Pemeriksaan Rutin
            </a>
            <a href="{{ route('lansia.create') }}" class="px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition shadow-sm">
                + Tambah Lansia
            </a>
        </div>
    </section>

    <form method="GET" action="{{ route('lansia.index') }}" class="flex flex-col sm:flex-row gap-3">
        <input
            type="text"
            name="q"
            value="{{ $search }}"
            placeholder="Cari nama lansia, NIK, atau alamat..."
            class="flex-1 rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white placeholder-canopy-200/40"
        >
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-sm font-semibold transition cursor-pointer">
            Cari
        </button>
        @if($search !== '')
            <a href="{{ route('lansia.index') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/70 border border-canopy-700 text-sm text-canopy-200 hover:text-white text-center transition">
                Reset
            </a>
        @endif
    </form>

    @if($lansias->count() > 0)
        <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-canopy-950/80 border-b border-canopy-700 text-canopy-200 uppercase text-[11px] tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5">Nama Lansia / NIK</th>
                            <th class="px-5 py-3.5">Usia &amp; JK</th>
                            <th class="px-5 py-3.5">Gol. Darah &amp; Alamat</th>
                            <th class="px-5 py-3.5">Periksa Terakhir</th>
                            <th class="px-5 py-3.5">Akun Warga</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-canopy-700/60">
                        @foreach($lansias as $lansia)
                            @php $lastPeriksa = $lansia->latestPemeriksaan; @endphp
                            <tr class="hover:bg-canopy-950/40 transition">
                                <td class="px-5 py-4">
                                    <a href="{{ route('lansia.show', $lansia) }}" class="font-bold text-white hover:text-canopy-400 transition">
                                        {{ $lansia->nama_lansia }}
                                    </a>
                                    <div class="text-xs text-canopy-200/75 mt-0.5">NIK: {{ $lansia->nik }}</div>
                                </td>
                                <td class="px-5 py-4 text-canopy-100">
                                    <span class="font-semibold text-white">{{ $lansia->umur_tahun }} thn</span>
                                    <span class="block text-xs text-canopy-200/75">{{ $lansia->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                </td>
                                <td class="px-5 py-4 text-xs text-canopy-100">
                                    <span class="block font-medium text-white">Gol. Darah: {{ $lansia->golongan_darah ?: '-' }}</span>
                                    <span class="block text-canopy-200/75 truncate max-w-xs">{{ $lansia->alamat }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    @if($lastPeriksa)
                                        <span class="block font-semibold text-white">TD {{ $lastPeriksa->tekanan_darah }} &bull; BB {{ $lastPeriksa->berat_badan }} kg</span>
                                        <span class="block text-[11px] text-canopy-200/75">{{ $lastPeriksa->tgl_periksa->translatedFormat('d M Y') }}</span>
                                    @else
                                        <span class="text-xs text-canopy-200/60">Belum ada pemeriksaan</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @if($lansia->user)
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold bg-canopy-500/20 text-canopy-200 border border-canopy-400/30">
                                            {{ $lansia->user->name }}
                                        </span>
                                    @else
                                        <span class="text-xs text-canopy-200/60">Belum ditautkan</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex flex-wrap justify-end gap-2">
                                        <a href="{{ route('pelayanan-rutin.lansia.create', ['lansia_id' => $lansia->id]) }}" class="px-2.5 py-1.5 rounded-lg bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition">
                                            Periksa
                                        </a>
                                        <a href="{{ route('lansia.show', $lansia) }}" class="px-2.5 py-1.5 rounded-lg bg-canopy-950/80 hover:bg-canopy-700 border border-canopy-700 text-canopy-100 text-xs font-semibold transition">
                                            Detail
                                        </a>
                                        <a href="{{ route('lansia.edit', $lansia) }}" class="px-2.5 py-1.5 rounded-lg bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs font-semibold transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('lansia.destroy', $lansia) }}" method="POST" onsubmit="return confirm('Hapus data lansia ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-950/80 hover:bg-rose-700 text-rose-200 hover:text-white border border-rose-700/50 text-xs font-semibold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="pt-2">
            {{ $lansias->links() }}
        </div>
    @else
        <div class="rounded-3xl bg-canopy-800/70 border border-dashed border-canopy-600/80 p-10 text-center space-y-3">
            <p class="text-base font-bold text-white">Belum Ada Data Lansia</p>
            <p class="text-xs sm:text-sm text-canopy-200/80">Tambahkan data lansia sasaran agar mudah dicatat saat layanan posyandu lansia.</p>
            <a href="{{ route('lansia.create') }}" class="inline-flex px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition">
                + Tambah Lansia Pertama
            </a>
        </div>
    @endif
@endsection
