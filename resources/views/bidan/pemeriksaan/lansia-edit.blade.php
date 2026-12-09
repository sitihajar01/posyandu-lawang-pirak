@extends('layouts.bidan')

@section('title', 'Verifikasi Lansia — Bidan')
@section('subtitle', 'Verifikasi & Tindak Lanjut Kesehatan Lansia')

@section('content')
    <div class="flex items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Verifikasi Pemeriksaan Lansia</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">{{ $pemeriksaan->lansia->nama_lansia }} &bull; {{ $pemeriksaan->tgl_periksa->translatedFormat('d F Y') }}</p>
        </div>
        <a href="{{ route('pemeriksaan-bidan.index', ['tab' => 'lansia']) }}" class="px-4 py-2 rounded-xl bg-canopy-800 border border-canopy-700 text-xs font-semibold text-canopy-100">
            &larr; Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-5 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-3 text-xs sm:text-sm">
            <h2 class="text-xs font-bold uppercase tracking-wider text-canopy-400 border-b border-canopy-700/70 pb-2">Hasil Pengukuran</h2>
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block text-xs">Tekanan Darah</span><strong class="text-white">{{ $pemeriksaan->tekanan_darah }}</strong></div>
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block text-xs">BB / TB</span><strong class="text-white">{{ $pemeriksaan->berat_badan }} kg / {{ $pemeriksaan->tinggi_badan }} cm</strong></div>
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block text-xs">Gula Darah</span><strong class="text-white">{{ $pemeriksaan->gula_darah ? $pemeriksaan->gula_darah . ' mg/dL' : '-' }}</strong></div>
                <div class="bg-canopy-950/65 rounded-xl p-3"><span class="text-canopy-200/70 block text-xs">Kolesterol / As. Urat</span><strong class="text-white">{{ $pemeriksaan->kolesterol ?? '-' }} / {{ $pemeriksaan->asam_urat ?? '-' }}</strong></div>
            </div>
        </div>

        <form action="{{ route('bidan.lansia.verify', $pemeriksaan) }}" method="POST" class="lg:col-span-7 rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 space-y-5">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-semibold text-canopy-100 mb-1.5">Status Risiko Kesehatan Lansia</label>
                @php $risiko = old('status_risiko', $pemeriksaan->status_risiko ?? 'Normal'); @endphp
                <select name="status_risiko" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                    <option value="Normal" {{ $risiko === 'Normal' ? 'selected' : '' }}>Normal</option>
                    <option value="Perlu Pemantauan" {{ $risiko === 'Perlu Pemantauan' ? 'selected' : '' }}>Perlu Pemantauan</option>
                    <option value="Risiko / Rujuk" {{ $risiko === 'Risiko / Rujuk' ? 'selected' : '' }}>Risiko / Rujuk</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-canopy-100 mb-1.5">Catatan Medis Bidan</label>
                <textarea name="catatan_kesehatan" rows="3" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 p-3 text-sm text-white">{{ old('catatan_kesehatan', $pemeriksaan->catatan_kesehatan) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-canopy-100 mb-1.5">Saran Pemantauan</label>
                <textarea name="saran_pemantauan" rows="2" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 p-3 text-sm text-white">{{ old('saran_pemantauan', $pemeriksaan->saran_pemantauan) }}</textarea>
            </div>
            <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700 p-4 space-y-2">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="rujukan_puskesmas" value="1" {{ old('rujukan_puskesmas', $pemeriksaan->rujukan_puskesmas) ? 'checked' : '' }} class="rounded border-canopy-600 bg-canopy-900">
                    <span class="text-xs sm:text-sm font-bold text-rose-200">Rekomendasikan Rujukan ke Puskesmas</span>
                </label>
                <input type="text" name="catatan_rujukan" value="{{ old('catatan_rujukan', $pemeriksaan->catatan_rujukan) }}" placeholder="Alasan rujukan..."
                       class="w-full rounded-xl bg-canopy-900 border border-canopy-700 px-3.5 py-2 text-sm text-white">
            </div>
            <div class="flex justify-end gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-sm font-bold transition cursor-pointer">Simpan Verifikasi Bidan</button>
            </div>
        </form>
    </div>
@endsection
