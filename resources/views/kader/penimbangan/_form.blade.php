<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div class="sm:col-span-2">
        <label for="balita_id" class="block text-xs font-semibold text-canopy-100 mb-1.5">Pilih Balita <span class="text-canopy-400">*</span></label>
        @php $balitaId = old('balita_id', $penimbangan->balita_id ?? $selectedBalitaId ?? ''); @endphp
        <select id="balita_id" name="balita_id" required
                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
            <option value="">-- Pilih Balita --</option>
            @foreach($balitas as $balita)
                <option value="{{ $balita->id }}" {{ (string) $balitaId === (string) $balita->id ? 'selected' : '' }}>
                    {{ $balita->nama_balita }} — NIK {{ $balita->nik }} (Ibu: {{ $balita->nama_ibu }})
                </option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="tgl_timbang" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tanggal Penimbangan <span class="text-canopy-400">*</span></label>
        <input id="tgl_timbang" type="date" name="tgl_timbang"
               value="{{ old('tgl_timbang', isset($penimbangan) && $penimbangan->tgl_timbang ? $penimbangan->tgl_timbang->format('Y-m-d') : now()->format('Y-m-d')) }}" required
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-4 gap-5">
    <div>
        <label for="berat_badan" class="block text-xs font-semibold text-canopy-100 mb-1.5">Berat Badan (kg) <span class="text-canopy-400">*</span></label>
        <input id="berat_badan" type="number" step="0.01" name="berat_badan" value="{{ old('berat_badan', $penimbangan->berat_badan ?? '') }}" required
               placeholder="10.50"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="tinggi_badan" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tinggi / Panjang (cm) <span class="text-canopy-400">*</span></label>
        <input id="tinggi_badan" type="number" step="0.01" name="tinggi_badan" value="{{ old('tinggi_badan', $penimbangan->tinggi_badan ?? '') }}" required
               placeholder="82.00"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="lingkar_kepala" class="block text-xs font-semibold text-canopy-100 mb-1.5">Lingkar Kepala (cm) <span class="text-canopy-400">*</span></label>
        <input id="lingkar_kepala" type="number" step="0.01" name="lingkar_kepala" value="{{ old('lingkar_kepala', $penimbangan->lingkar_kepala ?? '') }}" required
               placeholder="46.00"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="lingkar_lengan_atas" class="block text-xs font-semibold text-canopy-100 mb-1.5">LILA (cm) <span class="text-canopy-200/60">(Opsional)</span></label>
        <input id="lingkar_lengan_atas" type="number" step="0.01" name="lingkar_lengan_atas" value="{{ old('lingkar_lengan_atas', $penimbangan->lingkar_lengan_atas ?? '') }}"
               placeholder="14.50"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div>
        <label for="umur_bulan" class="block text-xs font-semibold text-canopy-100 mb-1.5">Umur (Bulan) <span class="text-canopy-200/60">(Otomatis jika kosong)</span></label>
        <input id="umur_bulan" type="number" name="umur_bulan" value="{{ old('umur_bulan', $penimbangan->umur_bulan ?? '') }}"
               placeholder="Hitung otomatis"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="asi_eksklusif" class="block text-xs font-semibold text-canopy-100 mb-1.5">ASI Eksklusif</label>
        @php $asi = old('asi_eksklusif', $penimbangan->asi_eksklusif ?? ''); @endphp
        <select id="asi_eksklusif" name="asi_eksklusif"
                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
            <option value="">-- Tidak Dicatat --</option>
            <option value="Ya" {{ $asi === 'Ya' ? 'selected' : '' }}>Ya</option>
            <option value="Tidak" {{ $asi === 'Tidak' ? 'selected' : '' }}>Tidak</option>
        </select>
    </div>
    <div>
        <label for="vitamin_a" class="block text-xs font-semibold text-canopy-100 mb-1.5">Vitamin A</label>
        @php $vit = old('vitamin_a', $penimbangan->vitamin_a ?? ''); @endphp
        <select id="vitamin_a" name="vitamin_a"
                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
            <option value="">-- Tidak Diberikan --</option>
            <option value="Kapsul Biru (6-11 bln)" {{ $vit === 'Kapsul Biru (6-11 bln)' ? 'selected' : '' }}>Kapsul Biru (6-11 bln)</option>
            <option value="Kapsul Merah (12-59 bln)" {{ $vit === 'Kapsul Merah (12-59 bln)' ? 'selected' : '' }}>Kapsul Merah (12-59 bln)</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div>
        <label for="imunisasi_diberikan" class="block text-xs font-semibold text-canopy-100 mb-1.5">Imunisasi Diberikan</label>
        <input id="imunisasi_diberikan" type="text" name="imunisasi_diberikan" value="{{ old('imunisasi_diberikan', $penimbangan->imunisasi_diberikan ?? '') }}"
               placeholder="Contoh: DPT-HB-Hib 3 / Campak"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="dapat_pmt" class="block text-xs font-semibold text-canopy-100 mb-1.5">Pemberian Makanan Tambahan (PMT) <span class="text-canopy-400">*</span></label>
        @php $pmt = old('dapat_pmt', $penimbangan->dapat_pmt ?? 'Tidak'); @endphp
        <select id="dapat_pmt" name="dapat_pmt" required
                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
            <option value="Tidak" {{ $pmt === 'Tidak' ? 'selected' : '' }}>Tidak</option>
            <option value="Ya" {{ $pmt === 'Ya' ? 'selected' : '' }}>Ya</option>
        </select>
    </div>
    <div>
        <label for="jenis_pmt" class="block text-xs font-semibold text-canopy-100 mb-1.5">Jenis PMT (jika Ya)</label>
        <input id="jenis_pmt" type="text" name="jenis_pmt" value="{{ old('jenis_pmt', $penimbangan->jenis_pmt ?? '') }}"
               placeholder="Contoh: Bubur Kacang Hijau / Biskuit"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
</div>
