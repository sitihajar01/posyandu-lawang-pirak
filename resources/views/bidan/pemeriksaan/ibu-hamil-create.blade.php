@extends('layouts.bidan')

@section('title', 'Input Pemeriksaan Ibu Hamil — Bidan')
@section('subtitle', 'Pemeriksaan ANC & Evaluasi Bidan')

@section('content')
    <div class="flex items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Input Pemeriksaan Ibu Hamil (ANC)</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Indikator klinis: LILA &lt; 23.5 cm (risiko KEK), TD &ge; 140/90 mmHg (waspada hipertensi).</p>
        </div>
        <a href="{{ route('pemeriksaan-bidan.index', ['tab' => 'ibu-hamil']) }}" class="px-4 py-2 rounded-xl bg-canopy-800 border border-canopy-700 text-xs font-semibold text-canopy-100">
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 sm:p-8 shadow-xl">
        <form action="{{ route('bidan.ibu-hamil.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-canopy-100 mb-1.5">Pilih Ibu Hamil <span class="text-canopy-400">*</span></label>
                    @php $chosenIbu = old('ibu_hamil_id', $selectedId ?? ''); @endphp
                    <select name="ibu_hamil_id" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                        <option value="">-- Pilih Ibu Hamil --</option>
                        @foreach($ibuHamils as $ibu)
                            <option value="{{ $ibu->id }}" {{ (string) $chosenIbu === (string) $ibu->id ? 'selected' : '' }}>
                                {{ $ibu->nama_ibu }} — NIK {{ $ibu->nik }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-canopy-100 mb-1.5">Tanggal Periksa <span class="text-canopy-400">*</span></label>
                    <input type="date" name="tgl_periksa" value="{{ old('tgl_periksa', now()->format('Y-m-d')) }}" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Berat Badan (kg) *</label><input type="number" step="0.01" name="berat_badan" value="{{ old('berat_badan') }}" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Tinggi Badan (cm) *</label><input type="number" step="0.01" name="tinggi_badan" value="{{ old('tinggi_badan') }}" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Tekanan Darah *</label><input type="text" name="tekanan_darah" value="{{ old('tekanan_darah') }}" placeholder="120/80" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">LILA (cm) *</label><input type="number" step="0.01" name="lila" value="{{ old('lila') }}" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Usia Kehamilan (mgg)</label><input type="number" name="usia_kehamilan_minggu" value="{{ old('usia_kehamilan_minggu') }}" placeholder="Otomatis dari HPHT" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">TFU (cm)</label><input type="number" step="0.01" name="tinggi_fundus_uteri" value="{{ old('tinggi_fundus_uteri') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Tablet Tambah Darah</label><input type="number" name="tablet_tambah_darah" value="{{ old('tablet_tambah_darah', 30) }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Dapat PMT *</label><select name="dapat_pmt" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"><option value="Tidak">Tidak</option><option value="Ya">Ya</option></select></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Status Risiko *</label><select name="status_risiko" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"><option value="Normal">Normal</option><option value="Perlu Pemantauan">Perlu Pemantauan</option><option value="Risiko / Rujuk">Risiko / Rujuk</option></select></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Jenis PMT</label><input type="text" name="jenis_pmt" value="{{ old('jenis_pmt') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Catatan Medis Bidan</label><textarea name="catatan_kesehatan" rows="2" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 p-3 text-sm text-white">{{ old('catatan_kesehatan') }}</textarea></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Saran Pemantauan</label><textarea name="saran_pemantauan" rows="2" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 p-3 text-sm text-white">{{ old('saran_pemantauan') }}</textarea></div>
            </div>

            <div class="rounded-2xl bg-canopy-950/65 border border-canopy-700 p-4 space-y-2">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="rujukan_puskesmas" value="1" class="rounded border-canopy-600 bg-canopy-900">
                    <span class="text-xs sm:text-sm font-bold text-rose-200">Rekomendasikan Rujukan ke Puskesmas</span>
                </label>
                <input type="text" name="catatan_rujukan" value="{{ old('catatan_rujukan') }}" placeholder="Alasan rujukan..." class="w-full rounded-xl bg-canopy-900 border border-canopy-700 px-3.5 py-2 text-sm text-white">
            </div>

            <div class="flex justify-end gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-sm font-bold transition cursor-pointer">Simpan Pemeriksaan ANC</button>
            </div>
        </form>
    </div>
@endsection
