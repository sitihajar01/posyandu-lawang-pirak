@extends('layouts.kader')

@section('title', 'Data Balita — Kader Posyandu')
@section('subtitle', 'Master Sasaran Balita')

@section('content')
    <section class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-canopy-700/80 pb-5">
        <div class="space-y-1">
            <h1 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Data Sasaran Balita</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Kelola biodata balita, buku KIA, dan tautan akun keluarga agar cepat dicari saat posyandu.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 shrink-0">
            <a href="{{ route('penimbangan-balita.create') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/75 hover:bg-canopy-950 text-canopy-100 border border-canopy-700 text-xs sm:text-sm font-semibold transition">
                + Catat Penimbangan
            </a>
            <a href="{{ route('balita.create') }}" class="px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition shadow-sm">
                + Tambah Balita
            </a>
        </div>
    </section>

    <form method="GET" action="{{ route('balita.index') }}" class="flex flex-col sm:flex-row gap-3">
        <input
            type="text"
            name="q"
            value="{{ $search }}"
            placeholder="Cari nama balita, NIK, no. buku KIA, atau nama ibu..."
            class="flex-1 rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white placeholder-canopy-200/40"
        >
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-sm font-semibold transition cursor-pointer">
            Cari
        </button>
        @if($search !== '')
            <a href="{{ route('balita.index') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/70 border border-canopy-700 text-sm text-canopy-200 hover:text-white text-center transition">
                Reset
            </a>
        @endif
    </form>

    @if($balitas->count() > 0)
        <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-canopy-950/80 border-b border-canopy-700 text-canopy-200 uppercase text-[11px] tracking-wider">
                        <tr>
                            <th class="px-5 py-3.5">Balita / NIK</th>
                            <th class="px-5 py-3.5">Usia &amp; JK</th>
                            <th class="px-5 py-3.5">Orang Tua</th>
                            <th class="px-5 py-3.5">Timbang Terakhir</th>
                            <th class="px-5 py-3.5">Akun Warga</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-canopy-700/60">
                        @foreach($balitas as $balita)
                            @php $lastTimbang = $balita->latestPenimbangan; @endphp
                            <tr class="hover:bg-canopy-950/40 transition">
                                <td class="px-5 py-4">
                                    <a href="{{ route('balita.show', $balita) }}" class="font-bold text-white hover:text-canopy-400 transition">
                                        {{ $balita->nama_balita }}
                                    </a>
                                    <div class="text-xs text-canopy-200/75 mt-0.5">
                                        NIK: {{ $balita->nik }}
                                        @if($balita->no_buku_kia)
                                            &bull; KIA: {{ $balita->no_buku_kia }}
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-canopy-100">
                                    <span class="font-semibold text-white">{{ $balita->umur_bulan }} bln</span>
                                    <span class="block text-xs text-canopy-200/75">{{ $balita->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                </td>
                                <td class="px-5 py-4 text-canopy-100">
                                    <span class="block text-white font-medium">Ibu: {{ $balita->nama_ibu }}</span>
                                    @if($balita->nama_ayah)
                                        <span class="block text-xs text-canopy-200/70">Ayah: {{ $balita->nama_ayah }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @if($lastTimbang)
                                        <span class="block font-semibold text-white">{{ $lastTimbang->berat_badan }} kg / {{ $lastTimbang->tinggi_badan }} cm</span>
                                        <span class="block text-[11px] text-canopy-200/75">{{ $lastTimbang->tgl_timbang->translatedFormat('d M Y') }}</span>
                                    @else
                                        <span class="text-xs text-canopy-200/60">Belum ditimbang</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    @if($balita->user)
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-semibold bg-canopy-500/20 text-canopy-200 border border-canopy-400/30">
                                            {{ $balita->user->name }}
                                        </span>
                                    @else
                                        <span class="text-xs text-canopy-200/60">Belum ditautkan</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex flex-wrap justify-end gap-2">
                                        <a href="{{ route('penimbangan-balita.create', ['balita_id' => $balita->id]) }}" class="px-2.5 py-1.5 rounded-lg bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs font-bold transition">
                                            Timbang
                                        </a>
                                        <a href="{{ route('balita.show', $balita) }}" class="px-2.5 py-1.5 rounded-lg bg-canopy-950/80 hover:bg-canopy-700 border border-canopy-700 text-canopy-100 text-xs font-semibold transition">
                                            Detail
                                        </a>
                                        <a href="{{ route('balita.edit', $balita) }}" class="px-2.5 py-1.5 rounded-lg bg-canopy-700 hover:bg-canopy-500 text-white hover:text-canopy-950 text-xs font-semibold transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('balita.destroy', $balita) }}" method="POST" onsubmit="return confirm('Hapus data balita ini?')">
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
            {{ $balitas->links() }}
        </div>
    @else
        <div class="rounded-3xl bg-canopy-800/70 border border-dashed border-canopy-600/80 p-10 text-center space-y-3">
            <p class="text-base font-bold text-white">Belum Ada Data Balita</p>
            <p class="text-xs sm:text-sm text-canopy-200/80">Tambahkan data balita sasaran agar bisa dilakukan penimbangan rutin dan pemantauan gizi.</p>
            <a href="{{ route('balita.create') }}" class="inline-flex px-4 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition">
                + Tambah Balita Pertama
            </a>
        </div>
    @endif
@endsection
