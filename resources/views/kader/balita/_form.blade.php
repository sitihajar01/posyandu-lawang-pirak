<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="nik" class="block text-xs font-semibold text-canopy-100 mb-1.5">NIK Balita (16 digit) <span class="text-canopy-400">*</span></label>
        <input id="nik" type="text" name="nik" maxlength="16" value="{{ old('nik', $balita->nik ?? '') }}" required
               placeholder="16 digit NIK"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="no_buku_kia" class="block text-xs font-semibold text-canopy-100 mb-1.5">Nomor Buku KIA</label>
        <input id="no_buku_kia" type="text" name="no_buku_kia" value="{{ old('no_buku_kia', $balita->no_buku_kia ?? '') }}"
               placeholder="Contoh: KIA-2026-001"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div class="sm:col-span-2">
        <label for="nama_balita" class="block text-xs font-semibold text-canopy-100 mb-1.5">Nama Lengkap Balita <span class="text-canopy-400">*</span></label>
        <input id="nama_balita" type="text" name="nama_balita" value="{{ old('nama_balita', $balita->nama_balita ?? '') }}" required
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="jenis_kelamin" class="block text-xs font-semibold text-canopy-100 mb-1.5">Jenis Kelamin <span class="text-canopy-400">*</span></label>
        @php $jk = old('jenis_kelamin', $balita->jenis_kelamin ?? 'L'); @endphp
        <select id="jenis_kelamin" name="jenis_kelamin" required
                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
            <option value="L" {{ $jk === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
            <option value="P" {{ $jk === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div>
        <label for="tgl_lahir" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tanggal Lahir <span class="text-canopy-400">*</span></label>
        <input id="tgl_lahir" type="date" name="tgl_lahir"
               value="{{ old('tgl_lahir', isset($balita) && $balita->tgl_lahir ? $balita->tgl_lahir->format('Y-m-d') : '') }}" required
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="berat_lahir" class="block text-xs font-semibold text-canopy-100 mb-1.5">Berat Lahir (kg)</label>
        <input id="berat_lahir" type="number" step="0.01" name="berat_lahir" value="{{ old('berat_lahir', $balita->berat_lahir ?? '') }}"
               placeholder="3.20"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="panjang_lahir" class="block text-xs font-semibold text-canopy-100 mb-1.5">Panjang Lahir (cm)</label>
        <input id="panjang_lahir" type="number" step="0.01" name="panjang_lahir" value="{{ old('panjang_lahir', $balita->panjang_lahir ?? '') }}"
               placeholder="49.50"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div>
        <label for="nama_ibu" class="block text-xs font-semibold text-canopy-100 mb-1.5">Nama Ibu <span class="text-canopy-400">*</span></label>
        <input id="nama_ibu" type="text" name="nama_ibu" value="{{ old('nama_ibu', $balita->nama_ibu ?? '') }}" required
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="nama_ayah" class="block text-xs font-semibold text-canopy-100 mb-1.5">Nama Ayah</label>
        <input id="nama_ayah" type="text" name="nama_ayah" value="{{ old('nama_ayah', $balita->nama_ayah ?? '') }}"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="user_id" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tautkan Akun Warga (Opsional)</label>
        @php $selectedUser = old('user_id', $balita->user_id ?? ''); @endphp
        <select id="user_id" name="user_id"
                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
            <option value="">-- Belum ditautkan --</option>
            @foreach($wargaUsers as $warga)
                <option value="{{ $warga->id }}" {{ (string) $selectedUser === (string) $warga->id ? 'selected' : '' }}>
                    {{ $warga->name }} ({{ $warga->email }})
                </option>
            @endforeach
        </select>
    </div>
</div>

<div>
    <label for="alamat" class="block text-xs font-semibold text-canopy-100 mb-1.5">Alamat Lengkap <span class="text-canopy-400">*</span></label>
    <textarea id="alamat" name="alamat" rows="2" required
              class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none p-3.5 text-sm text-white">{{ old('alamat', $balita->alamat ?? '') }}</textarea>
</div>
