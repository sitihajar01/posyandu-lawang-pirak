<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div>
        <label for="status_bb_u" class="block text-xs font-semibold text-canopy-100 mb-1.5">Status BB/U <span class="text-canopy-400">*</span></label>
        @php $bbu = old('status_bb_u', $pemeriksaan->status_bb_u ?? 'Berat Badan Normal'); @endphp
        <select id="status_bb_u" name="status_bb_u" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-3 py-2.5 text-sm text-white">
            @foreach(['Berat Badan Normal', 'Berat Badan Kurang', 'Berat Badan Sangat Kurang', 'Risiko Berat Badan Lebih'] as $opt)
                <option value="{{ $opt }}" {{ $bbu === $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="status_tb_u" class="block text-xs font-semibold text-canopy-100 mb-1.5">Status TB/U <span class="text-canopy-400">*</span></label>
        @php $tbu = old('status_tb_u', $pemeriksaan->status_tb_u ?? 'Normal'); @endphp
        <select id="status_tb_u" name="status_tb_u" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-3 py-2.5 text-sm text-white">
            @foreach(['Normal', 'Pendek (Stunted)', 'Sangat Pendek (Severely Stunted)', 'Tinggi'] as $opt)
                <option value="{{ $opt }}" {{ $tbu === $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="status_bb_tb" class="block text-xs font-semibold text-canopy-100 mb-1.5">Status BB/TB (Gizi) <span class="text-canopy-400">*</span></label>
        @php $bbtb = old('status_bb_tb', $pemeriksaan->status_bb_tb ?? 'Gizi Baik'); @endphp
        <select id="status_bb_tb" name="status_bb_tb" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-3 py-2.5 text-sm text-white">
            @foreach(['Gizi Baik', 'Gizi Kurang', 'Gizi Buruk', 'Berisiko Gizi Lebih', 'Gizi Lebih / Obesitas'] as $opt)
                <option value="{{ $opt }}" {{ $bbtb === $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
        </select>
    </div>
</div>

<div>
    <label for="status_risiko" class="block text-xs font-semibold text-canopy-100 mb-1.5">Kesimpulan Evaluasi / Risiko <span class="text-canopy-400">*</span></label>
    @php $risiko = old('status_risiko', $pemeriksaan->status_risiko ?? 'Normal'); @endphp
    <select id="status_risiko" name="status_risiko" required class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 px-4 py-2.5 text-sm text-white">
        <option value="Normal" {{ $risiko === 'Normal' ? 'selected' : '' }}>Normal — Pertumbuhan Terpantau Baik</option>
        <option value="Perlu Pemantauan" {{ $risiko === 'Perlu Pemantauan' ? 'selected' : '' }}>Perlu Pemantauan — Pantau BB &amp; Asupan Gizi</option>
        <option value="Risiko / Rujuk" {{ $risiko === 'Risiko / Rujuk' ? 'selected' : '' }}>Risiko / Rujuk — Perlu Tindak Lanjut Medis</option>
    </select>
</div>

<div>
    <label for="tindakan_bidan" class="block text-xs font-semibold text-canopy-100 mb-1.5">Catatan Medis &amp; Tindakan Bidan</label>
    <textarea id="tindakan_bidan" name="tindakan_bidan" rows="3"
              placeholder="Contoh: BB stagnan 2 bulan berturut-turut, diberikan konseling MP-ASI padat energi dan evaluasi ulang bulan depan."
              class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 p-3.5 text-sm text-white">{{ old('tindakan_bidan', $pemeriksaan->tindakan_bidan ?? '') }}</textarea>
</div>

<div>
    <label for="saran_pemantauan" class="block text-xs font-semibold text-canopy-100 mb-1.5">Saran Pemantauan untuk Orang Tua &amp; Kader</label>
    <textarea id="saran_pemantauan" name="saran_pemantauan" rows="2"
              placeholder="Contoh: Pastikan anak mendapat PMT pemulihan setiap hari dan timbang ulang tepat jadwal bulan depan."
              class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 p-3.5 text-sm text-white">{{ old('saran_pemantauan', $pemeriksaan->saran_pemantauan ?? '') }}</textarea>
</div>

<div class="rounded-2xl bg-canopy-950/65 border border-canopy-700 p-4 space-y-3">
    <label class="inline-flex items-center gap-2.5 cursor-pointer">
        <input type="checkbox" name="rujukan_puskesmas" value="1"
               {{ old('rujukan_puskesmas', $pemeriksaan->rujukan_puskesmas ?? false) ? 'checked' : '' }}
               class="rounded border-canopy-600 bg-canopy-900 text-canopy-400">
        <span class="text-xs sm:text-sm font-bold text-rose-200">Rekomendasikan Rujukan ke Puskesmas</span>
    </label>
    <div>
        <label for="catatan_rujukan" class="block text-xs text-canopy-200/80 mb-1">Alasan / Catatan Rujukan Puskesmas (jika dirujuk)</label>
        <input id="catatan_rujukan" type="text" name="catatan_rujukan" value="{{ old('catatan_rujukan', $pemeriksaan->catatan_rujukan ?? '') }}"
               placeholder="Contoh: Rujuk ke Poli Gizi / Dokter Puskesmas Lawang Pirak"
               class="w-full rounded-xl bg-canopy-900 border border-canopy-700 px-3.5 py-2 text-sm text-white">
    </div>
</div>
