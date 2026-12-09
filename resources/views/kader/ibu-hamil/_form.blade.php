<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="nik" class="block text-xs font-semibold text-canopy-100 mb-1.5">NIK (16 digit) <span class="text-canopy-400">*</span></label>
        <input id="nik" type="text" name="nik" maxlength="16" value="{{ old('nik', $ibuHamil->nik ?? '') }}" required
               placeholder="16 digit NIK"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="no_buku_kia" class="block text-xs font-semibold text-canopy-100 mb-1.5">Nomor Buku KIA</label>
        <input id="no_buku_kia" type="text" name="no_buku_kia" value="{{ old('no_buku_kia', $ibuHamil->no_buku_kia ?? '') }}"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div class="sm:col-span-2">
        <label for="nama_ibu" class="block text-xs font-semibold text-canopy-100 mb-1.5">Nama Lengkap Ibu <span class="text-canopy-400">*</span></label>
        <input id="nama_ibu" type="text" name="nama_ibu" value="{{ old('nama_ibu', $ibuHamil->nama_ibu ?? '') }}" required
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="tgl_lahir" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tanggal Lahir <span class="text-canopy-400">*</span></label>
        <input id="tgl_lahir" type="date" name="tgl_lahir"
               value="{{ old('tgl_lahir', isset($ibuHamil) && $ibuHamil->tgl_lahir ? $ibuHamil->tgl_lahir->format('Y-m-d') : '') }}" required
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
    <div>
        <label for="nama_suami" class="block text-xs font-semibold text-canopy-100 mb-1.5">Nama Suami</label>
        <input id="nama_suami" type="text" name="nama_suami" value="{{ old('nama_suami', $ibuHamil->nama_suami ?? '') }}"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="hpht" class="block text-xs font-semibold text-canopy-100 mb-1.5">HPHT (Hari Pertama Haid Terakhir)</label>
        <input id="hpht" type="date" name="hpht"
               value="{{ old('hpht', isset($ibuHamil) && $ibuHamil->hpht ? $ibuHamil->hpht->format('Y-m-d') : '') }}"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
    <div>
        <label for="hpl" class="block text-xs font-semibold text-canopy-100 mb-1.5">HPL (Perkiraan Lahir)</label>
        <input id="hpl" type="date" name="hpl"
               value="{{ old('hpl', isset($ibuHamil) && $ibuHamil->hpl ? $ibuHamil->hpl->format('Y-m-d') : '') }}"
               class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
    <div>
        <label for="golongan_darah" class="block text-xs font-semibold text-canopy-100 mb-1.5">Golongan Darah</label>
        @php $gol = old('golongan_darah', $ibuHamil->golongan_darah ?? ''); @endphp
        <select id="golongan_darah" name="golongan_darah"
                class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none px-4 py-2.5 text-sm text-white">
            <option value="">-- Pilih --</option>
            @foreach(['A', 'B', 'AB', 'O', '-'] as $opsi)
                <option value="{{ $opsi }}" {{ $gol === $opsi ? 'selected' : '' }}>{{ $opsi }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="user_id" class="block text-xs font-semibold text-canopy-100 mb-1.5">Tautkan Akun Warga (Opsional)</label>
        @php $selectedUser = old('user_id', $ibuHamil->user_id ?? ''); @endphp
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
              class="w-full rounded-xl bg-canopy-950/75 border border-canopy-700 focus:border-canopy-400 focus:outline-none p-3.5 text-sm text-white">{{ old('alamat', $ibuHamil->alamat ?? '') }}</textarea>
</div>
