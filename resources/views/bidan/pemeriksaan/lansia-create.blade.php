@extends('layouts.bidan')

@section('title', 'Input Pemeriksaan Lansia — Bidan')
@section('subtitle', 'Pemeriksaan Kesehatan & Evaluasi Lansia')

@section('content')
    <div class="flex items-center justify-between gap-4 border-b border-canopy-700/80 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-white">Input Pemeriksaan Kesehatan Lansia</h1>
            <p class="text-xs sm:text-sm text-canopy-200/80">Indikator klinis: TD &ge; 140/90 mmHg (Hipertensi), Gula Darah &ge; 200 mg/dL, Asam Urat L &gt; 7 / P &gt; 6 mg/dL.</p>
        </div>
        <a href="{{ route('pemeriksaan-bidan.index', ['tab' => 'lansia']) }}" class="px-4 py-2 rounded-xl bg-canopy-800 border border-canopy-700 text-xs font-semibold text-canopy-100">
            &larr; Kembali
        </a>
    </div>

    <div class="rounded-3xl bg-canopy-800/95 border border-canopy-700 p-6 sm:p-8 shadow-xl">
        <form action="{{ route('bidan.lansia.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-canopy-100 mb-1.5">Pilih Lansia <span class="text-canopy-400">*</span></label>
                    @php $chosenLansia = old('lansia_id', $selectedId ?? ''); @endphp
                    <select name="lansia_id" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
                        <option value="">-- Pilih Lansia --</option>
                        @foreach($lansias as $lansia)
                            <option value="{{ $lansia->id }}" {{ (string) $chosenLansia === (string) $lansia->id ? 'selected' : '' }}>
                                {{ $lansia->nama_lansia }} — NIK {{ $lansia->nik }}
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
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Tekanan Darah *</label><input type="text" name="tekanan_darah" value="{{ old('tekanan_darah') }}" placeholder="130/80" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Lingkar Perut (cm)</label><input type="number" step="0.01" name="lingkar_perut" value="{{ old('lingkar_perut') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Gula Darah (mg/dL)</label><input type="number" name="gula_darah" value="{{ old('gula_darah') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Kolesterol (mg/dL)</label><input type="number" name="kolesterol" value="{{ old('kolesterol') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
                <div><label class="block text-xs font-semibold text-canopy-100 mb-1.5">Asam Urat (mg/dL)</label><input type="number" step="0.1" name="asam_urat" value="{{ old('asam_urat') }}" class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white"></div>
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
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-canopy-500 hover:bg-canopy-400 text-canopy-950 text-sm font-bold transition cursor-pointer">Simpan Pemeriksaan Lansia</button>
            </div>
        </form>
    </div>
@endsection
