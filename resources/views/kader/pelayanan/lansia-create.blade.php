@extends('layouts.kader')

@section('title', 'Catat Pemeriksaan Lansia — Kader Posyandu')
@section('subtitle', 'Pelayanan Rutin Lansia')

@section('content')
    <div class="flex items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Catat Pengukuran Rutin Lansia</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Hasil pengukuran rutin ini diteruskan ke Bidan untuk verifikasi dan tindak lanjut kesehatan.</p>
        </div>
        <a href="{{ route('lansia.index') }}" class="px-4 py-2 rounded-xl bg-canopy-800 hover:bg-canopy-700 border border-canopy-700 text-xs font-semibold text-canopy-100 transition">
            &larr; Daftar Lansia
        </a>
    </div>

    <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 sm:p-8 shadow-xl">
        <form action="{{ route('pelayanan-rutin.lansia.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="sm:col-span-2">
                    <label for="lansia_id" class="block text-xs font-semibold text-canopy-100 mb-1.5">Pilih Lansia <span class="text-canopy-400">*</span></label>
                    @php $chosenLansia = old('lansia_id', $selectedId ?? ''); @endphp
                    <select id="lansia_id" name="lansia_id" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
                        <option value="">-- Pilih Lansia --</option>
                        @foreach($lansias as $lansia)
                            <option value="{{ $lansia->id }}" {{ (string) $chosenLansia === (string) $lansia->id ? 'selected' : '' }}>
                                {{ $lansia->nama_lansia }} — NIK {{ $lansia->nik }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tgl_periksa" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tanggal Periksa <span class="text-canopy-400">*</span></label>
                    <input id="tgl_periksa" type="date" name="tgl_periksa" value="{{ old('tgl_periksa', now()->format('Y-m-d')) }}" required
                           class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                <div>
                    <label for="berat_badan" class="block text-xs font-semibold text-canopy-100 mb-1.5">Berat Badan (kg) <span class="text-canopy-400">*</span></label>
                    <input id="berat_badan" type="number" step="0.01" name="berat_badan" value="{{ old('berat_badan') }}" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="tinggi_badan" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tinggi Badan (cm) <span class="text-canopy-400">*</span></label>
                    <input id="tinggi_badan" type="number" step="0.01" name="tinggi_badan" value="{{ old('tinggi_badan') }}" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="tekanan_darah" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tekanan Darah <span class="text-canopy-400">*</span></label>
                    <input id="tekanan_darah" type="text" name="tekanan_darah" value="{{ old('tekanan_darah') }}" placeholder="130/80" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="lingkar_perut" class="block text-xs font-semibold text-canopy-100 mb-1.5">Lingkar Perut (cm)</label>
                    <input id="lingkar_perut" type="number" step="0.01" name="lingkar_perut" value="{{ old('lingkar_perut') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                <div>
                    <label for="gula_darah" class="block text-xs font-semibold text-canopy-100 mb-1.5">Gula Darah (mg/dL)</label>
                    <input id="gula_darah" type="number" name="gula_darah" value="{{ old('gula_darah') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="kolesterol" class="block text-xs font-semibold text-canopy-100 mb-1.5">Kolesterol (mg/dL)</label>
                    <input id="kolesterol" type="number" name="kolesterol" value="{{ old('kolesterol') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="asam_urat" class="block text-xs font-semibold text-canopy-100 mb-1.5">Asam Urat (mg/dL)</label>
                    <input id="asam_urat" type="number" step="0.1" name="asam_urat" value="{{ old('asam_urat') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="dapat_pmt" class="block text-xs font-semibold text-canopy-100 mb-1.5">Dapat PMT <span class="text-canopy-400">*</span></label>
                    <select id="dapat_pmt" name="dapat_pmt" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                        <option value="Tidak" {{ old('dapat_pmt', 'Tidak') === 'Tidak' ? 'selected' : '' }}>Tidak</option>
                        <option value="Ya" {{ old('dapat_pmt') === 'Ya' ? 'selected' : '' }}>Ya</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="jenis_pmt" class="block text-xs font-semibold text-canopy-100 mb-1.5">Jenis PMT</label>
                    <input id="jenis_pmt" type="text" name="jenis_pmt" value="{{ old('jenis_pmt') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="catatan_kesehatan" class="block text-xs font-semibold text-canopy-100 mb-1.5">Catatan Keluhan / Kondisi</label>
                    <input id="catatan_kesehatan" type="text" name="catatan_kesehatan" value="{{ old('catatan_kesehatan') }}" placeholder="Catatan singkat untuk Bidan..." class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
            </div>

            <div class="pt-4 border-t border-canopy-700/70 flex justify-end gap-3">
                <a href="{{ route('lansia.index') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/60 hover:bg-canopy-700 border border-canopy-700 text-xs sm:text-sm font-medium text-canopy-200 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition cursor-pointer">Simpan Pengukuran</button>
            </div>
        </form>
    </div>
@endsection
