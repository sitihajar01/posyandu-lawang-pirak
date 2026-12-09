@extends('layouts.kader')

@section('title', 'Catat Pemeriksaan Ibu Hamil — Kader Posyandu')
@section('subtitle', 'Pelayanan Rutin Ibu Hamil')

@section('content')
    <div class="flex items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Catat Pengukuran Rutin Ibu Hamil</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Hasil pengukuran rutin ini diteruskan ke Bidan untuk verifikasi dan tindak lanjut kesehatan.</p>
        </div>
        <a href="{{ route('ibu-hamil.index') }}" class="px-4 py-2 rounded-xl bg-canopy-800 hover:bg-canopy-700 border border-canopy-700 text-xs font-semibold text-canopy-100 transition">
            &larr; Daftar Ibu Hamil
        </a>
    </div>

    <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 sm:p-8 shadow-xl">
        <form action="{{ route('pelayanan-rutin.ibu-hamil.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="sm:col-span-2">
                    <label for="ibu_hamil_id" class="block text-xs font-semibold text-canopy-100 mb-1.5">Pilih Ibu Hamil <span class="text-canopy-400">*</span></label>
                    @php $chosenIbu = old('ibu_hamil_id', $selectedId ?? ''); @endphp
                    <select id="ibu_hamil_id" name="ibu_hamil_id" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
                        <option value="">-- Pilih Ibu Hamil --</option>
                        @foreach($ibuHamils as $ibu)
                            <option value="{{ $ibu->id }}" {{ (string) $chosenIbu === (string) $ibu->id ? 'selected' : '' }}>
                                {{ $ibu->nama_ibu }} — NIK {{ $ibu->nik }}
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
                    <input id="tekanan_darah" type="text" name="tekanan_darah" value="{{ old('tekanan_darah') }}" placeholder="120/80" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="lila" class="block text-xs font-semibold text-canopy-100 mb-1.5">LILA (cm) <span class="text-canopy-400">*</span></label>
                    <input id="lila" type="number" step="0.01" name="lila" value="{{ old('lila') }}" placeholder="24.5" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                <div>
                    <label for="usia_kehamilan_minggu" class="block text-xs font-semibold text-canopy-100 mb-1.5">Usia Kehamilan (mgg)</label>
                    <input id="usia_kehamilan_minggu" type="number" name="usia_kehamilan_minggu" value="{{ old('usia_kehamilan_minggu') }}" placeholder="Otomatis dari HPHT" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="tinggi_fundus_uteri" class="block text-xs font-semibold text-canopy-100 mb-1.5">TFU (cm)</label>
                    <input id="tinggi_fundus_uteri" type="number" step="0.01" name="tinggi_fundus_uteri" value="{{ old('tinggi_fundus_uteri') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="tablet_tambah_darah" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tablet Tambah Darah</label>
                    <input id="tablet_tambah_darah" type="number" name="tablet_tambah_darah" value="{{ old('tablet_tambah_darah', 30) }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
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
                    <input id="jenis_pmt" type="text" name="jenis_pmt" value="{{ old('jenis_pmt') }}" placeholder="Contoh: Susu Ibu Hamil / Biskuit" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
                <div>
                    <label for="catatan_kesehatan" class="block text-xs font-semibold text-canopy-100 mb-1.5">Catatan Keluhan / Kondisi</label>
                    <input id="catatan_kesehatan" type="text" name="catatan_kesehatan" value="{{ old('catatan_kesehatan') }}" placeholder="Catatan singkat untuk Bidan..." class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
            </div>

            <div class="pt-4 border-t border-canopy-700/70 flex justify-end gap-3">
                <a href="{{ route('ibu-hamil.index') }}" class="px-4 py-2.5 rounded-xl bg-canopy-950/60 hover:bg-canopy-700 border border-canopy-700 text-xs sm:text-sm font-medium text-canopy-200 transition">Batal</a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-xs sm:text-sm font-bold transition cursor-pointer">Simpan Pengukuran</button>
            </div>
        </form>
    </div>
@endsection
