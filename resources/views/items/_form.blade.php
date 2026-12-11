@csrf

<div class="items-form-grid">
    <label class="items-field">
        <span>Nama barang <b>*</b></span>
        <input type="text" name="nama_barang" value="{{ old('nama_barang', $item->nama_barang ?? '') }}" maxlength="150" required>
        @error('nama_barang') <small>{{ $message }}</small> @enderror
    </label>

    <label class="items-field">
        <span>Kategori <b>*</b></span>
        <input type="text" name="kategori" value="{{ old('kategori', $item->kategori ?? '') }}" list="items-categories" maxlength="100" placeholder="Contoh: Elektronik" required>
        <datalist id="items-categories">
            @foreach ($categories as $category)
                <option value="{{ $category }}">
            @endforeach
        </datalist>
        @error('kategori') <small>{{ $message }}</small> @enderror
    </label>

    <label class="items-field">
        <span>Jenis barang <b>*</b></span>
        <select name="jenis" required>
            <option value="">Pilih jenis barang</option>
            <option value="lost" @selected(old('jenis', $item->jenis ?? '') === 'lost')>Hilang</option>
            <option value="found" @selected(old('jenis', $item->jenis ?? 'found') === 'found')>Ditemukan</option>
        </select>
        @error('jenis') <small>{{ $message }}</small> @enderror
    </label>

    <label class="items-field">
        <span>Warna</span>
        <input type="text" name="warna" value="{{ old('warna', $item->warna ?? '') }}" maxlength="100" placeholder="Contoh: Hitam">
        @error('warna') <small>{{ $message }}</small> @enderror
    </label>

    <label class="items-field">
        <span>Merek</span>
        <input type="text" name="merek" value="{{ old('merek', $item->merek ?? '') }}" maxlength="100" placeholder="Contoh: Lenovo">
        @error('merek') <small>{{ $message }}</small> @enderror
    </label>

    <label class="items-field items-field--wide">
        <span>Deskripsi <b>*</b></span>
        <textarea name="deskripsi" rows="5" maxlength="5000" required>{{ old('deskripsi', $item->deskripsi ?? '') }}</textarea>
        @error('deskripsi') <small>{{ $message }}</small> @enderror
    </label>

    <label class="items-field items-field--wide">
        <span>Foto barang <small>(JPG, PNG, WEBP · maks. 5 MB)</small></span>
        <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" data-photo-input>
        <span class="items-photo-preview" data-photo-preview hidden>
            <img src="" alt="Pratinjau foto barang">
            <span>Pratinjau foto yang dipilih</span>
        </span>
        @if (isset($item) && $item->foto_url)
            <span class="items-current-photo">
                <img src="{{ $item->foto_url }}" alt="Foto {{ $item->nama_barang }}">
                <span>Foto saat ini</span>
            </span>
            <label class="items-check">
                <input type="checkbox" name="remove_foto" value="1" @checked(old('remove_foto'))>
                Hapus foto saat ini
            </label>
        @endif
        @error('foto') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="items-form-actions">
    <a class="items-button items-button--quiet" href="{{ isset($item) ? route('items.show', $item) : route('items.index') }}">Batal</a>
    <button class="items-button items-button--primary" type="submit">{{ $submitLabel }}</button>
</div>
