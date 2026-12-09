<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="nik" class="block text-xs font-semibold text-canopy-100 mb-1.5">NIK (16 digit) <span class="text-canopy-400">*</span></label>
        <input id="nik" type="text" name="nik" maxlength="16" value="{{ old('nik', $lansia->nik ?? '') }}" required
               placeholder="16 digit NIK"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="nama_lansia" class="block text-xs font-semibold text-canopy-100 mb-1.5">Nama Lengkap Lansia <span class="text-canopy-400">*</span></label>
        <input id="nama_lansia" type="text" name="nama_lansia" value="{{ old('nama_lansia', $lansia->nama_lansia ?? '') }}" required
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div>
        <label for="tgl_lahir" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tanggal Lahir <span class="text-canopy-400">*</span></label>
        <input id="tgl_lahir" type="date" name="tgl_lahir"
               value="{{ old('tgl_lahir', isset($lansia) && $lansia->tgl_lahir ? $lansia->tgl_lahir->format('Y-m-d') : '') }}" required
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="jenis_kelamin" class="block text-xs font-semibold text-canopy-100 mb-1.5">Jenis Kelamin <span class="text-canopy-400">*</span></label>
        @php $jk = old('jenis_kelamin', $lansia->jenis_kelamin ?? 'L'); @endphp
        <select id="jenis_kelamin" name="jenis_kelamin" required
                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
            <option value="L" {{ $jk === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
            <option value="P" {{ $jk === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
        </select>
    </div>
    <div>
        <label for="golongan_darah" class="block text-xs font-semibold text-canopy-100 mb-1.5">Golongan Darah</label>
        @php $gol = old('golongan_darah', $lansia->golongan_darah ?? ''); @endphp
        <select id="golongan_darah" name="golongan_darah"
                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
            <option value="">-- Pilih --</option>
            @foreach(['A', 'B', 'AB', 'O', '-'] as $opsi)
                <option value="{{ $opsi }}" {{ $gol === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
            @endforeach
        </select>
    </div>
</div>

<div>
    <label for="user_id" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tautkan Akun Warga (Opsional)</label>
    @php $selectedUser = old('user_id', $lansia->user_id ?? ''); @endphp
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

<div>
    <label for="alamat" class="block text-xs font-semibold text-canopy-100 mb-1.5">Alamat Lengkap <span class="text-canopy-400">*</span></label>
    <textarea id="alamat" name="alamat" rows="2" required
              class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none p-3.5 text-sm text-white">{{ old('alamat', $lansia->alamat ?? '') }}</textarea>
</div>
