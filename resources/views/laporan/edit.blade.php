@extends('layouts.app')

@section('title', 'Edit Laporan | FINDIT-KAMPUS')

@section('content')
<style>
    .lpr-page { --lpr-navy: #123D52; --lpr-teal: #0F8B7D; --lpr-text-teal: #0A7569; --lpr-ink: #203b48; --lpr-muted: #566F7B; --lpr-line: #dce7eb; --lpr-surface: #F4F7F9; color: var(--lpr-ink); background: var(--lpr-surface); }
    .lpr-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 24px; margin-bottom: 26px; }
    .lpr-eyebrow { margin: 0 0 10px; color: var(--lpr-text-teal); font-size: .75rem; font-weight: 800; letter-spacing: .14em; }
    .lpr-title { margin: 0 0 10px; color: var(--lpr-navy); font-size: clamp(2rem, 4vw, 3rem); line-height: 1.05; letter-spacing: -.04em; }
    .lpr-intro { max-width: 620px; margin: 0; color: var(--lpr-muted); line-height: 1.65; }
    .lpr-form-card { max-width: 760px; border: 1px solid var(--lpr-line); border-radius: 16px; padding: clamp(20px, 4vw, 34px); background: #fff; box-shadow: 0 10px 28px rgb(18 61 82 / 6%); }
    .lpr-form { display: grid; gap: 20px; }
    .lpr-field { display: grid; gap: 8px; }
    .lpr-label { color: #355361; font-size: .88rem; font-weight: 750; }
    .lpr-required { color: #b94d47; }
    .lpr-control, .lpr-select { width: 100%; min-height: 46px; border: 1px solid #cbd9df; border-radius: 9px; padding: 11px 13px; background: #fff; color: var(--lpr-ink); font: inherit; font-size: .94rem; transition: border-color .15s ease, box-shadow .15s ease; }
    .lpr-control:hover, .lpr-select:hover { border-color: #a9c4c9; }
    .lpr-control:focus, .lpr-select:focus { border-color: var(--lpr-teal); outline: 3px solid var(--lpr-teal); outline-offset: 2px; box-shadow: 0 0 0 3px rgb(15 139 125 / 60%); }
    .lpr-control:focus-visible, .lpr-select:focus-visible { outline: 3px solid var(--lpr-teal); outline-offset: 3px; }
    .lpr-control::placeholder { color: #617780; }
    .lpr-textarea { min-height: 150px; resize: vertical; line-height: 1.55; }
    .lpr-help { margin: -2px 0 0; color: var(--lpr-muted); font-size: .82rem; line-height: 1.5; }
    .lpr-error { margin: -3px 0 0; color: #a63d38; font-size: .83rem; }
    .lpr-preview-frame { width: 100%; aspect-ratio: 16 / 9; overflow: hidden; border: 1px solid var(--lpr-line); border-radius: 12px; background: #edf4f5; }
    .lpr-preview-image { display: block; width: 100%; height: 100%; object-fit: cover; }
    .lpr-photo-placeholder { display: flex; width: 100%; height: 100%; align-items: center; justify-content: center; flex-direction: column; gap: 9px; background: linear-gradient(135deg, #e7f3f2, #f4f7f9); text-align: center; }
    .lpr-photo-placeholder-icon { display: grid; width: 42px; height: 42px; place-items: center; border-radius: 50%; background: #fff; color: var(--lpr-navy); font-size: 1.15rem; font-weight: 800; box-shadow: 0 5px 14px rgb(18 61 82 / 7%); }
    .lpr-photo-placeholder p { margin: 0; color: var(--lpr-muted); font-size: .84rem; font-weight: 700; }
    .lpr-page [hidden] { display: none !important; }
    .lpr-notice { margin: 0 0 22px; border: 1px solid #bce3d6; border-radius: 12px; padding: 13px 16px; background: #effaf5; color: #17644c; }
    .lpr-notice--error { border-color: #efc3c0; background: #fff3f2; color: #8e302b; }
    .lpr-notice--warning { border-color: #f0d79a; background: #fff9e9; color: #73510b; }
    .lpr-remove-photo { display: flex; align-items: center; gap: 8px; color: #7a3430; font-size: .88rem; }
    .lpr-remove-photo input { width: 18px; height: 18px; accent-color: #a63d38; }
    .lpr-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; border-top: 1px solid #edf1f3; padding-top: 22px; margin-top: 2px; }
    .lpr-button { display: inline-flex; min-height: 44px; align-items: center; justify-content: center; gap: 8px; border: 1px solid var(--lpr-navy); border-radius: 10px; padding: 10px 17px; background: var(--lpr-navy); color: #fff; font: inherit; font-size: .92rem; font-weight: 750; text-decoration: none; cursor: pointer; transition: background .16s ease, transform .16s ease, box-shadow .16s ease; }
    .lpr-button:hover { transform: translateY(-1px); background: #0c3041; box-shadow: 0 8px 18px rgb(18 61 82 / 15%); }
    .lpr-button--light { border-color: var(--lpr-line); background: #fff; color: var(--lpr-navy); }
    .lpr-button--light:hover { background: #f3f8f9; }
    .lpr-button:focus-visible { outline: 3px solid var(--lpr-teal); outline-offset: 3px; box-shadow: 0 0 0 3px rgb(15 139 125 / 60%); }
    @media (max-width: 700px) { .lpr-heading { align-items: flex-start; flex-direction: column; } }
    @media (max-width: 560px) { .lpr-form-card { padding: 20px; } .lpr-actions { align-items: stretch; flex-direction: column; } .lpr-actions .lpr-button { width: 100%; } }
    @media (prefers-reduced-motion: reduce) { .lpr-button, .lpr-control, .lpr-select { transition: none; } .lpr-button:hover { transform: none; } }
</style>

<section class="lpr-page" aria-labelledby="lpr-page-title">
    <header class="lpr-heading">
        <div>
            <p class="lpr-eyebrow">MODUL LAPORAN</p>
            <h1 class="lpr-title" id="lpr-page-title">Perbarui laporan</h1>
            <p class="lpr-intro">Sesuaikan detail laporan agar informasi yang diterima komunitas tetap akurat.</p>
        </div>
        <a class="lpr-button" href="{{ route('laporan.create') }}"><span aria-hidden="true">+</span> Buat Laporan</a>
    </header>

    @if (session('error'))
        <p class="lpr-notice lpr-notice--error" role="alert">{{ session('error') }}</p>
    @endif
    @if (session('warning'))
        <p class="lpr-notice lpr-notice--warning" role="status">{{ session('warning') }}</p>
    @endif

    <div class="lpr-form-card">
        <form class="lpr-form" action="{{ route('laporan.update', $laporan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <label class="lpr-field" for="lpr-type">
                <span class="lpr-label">Jenis laporan <span class="lpr-required" aria-hidden="true">*</span></span>
                <select class="lpr-select" id="lpr-type" name="type" required>
                    <option value="">Pilih jenis laporan</option>
                    <option value="lost" {{ old('type', $laporan->type) === 'lost' ? 'selected' : '' }}>Barang hilang</option>
                    <option value="found" {{ old('type', $laporan->type) === 'found' ? 'selected' : '' }}>Barang ditemukan</option>
                </select>
                @error('type') <span class="lpr-error" role="alert">{{ $message }}</span> @enderror
            </label>

            <label class="lpr-field" for="lpr-location">
                <span class="lpr-label">Lokasi <span class="lpr-required" aria-hidden="true">*</span></span>
                <input class="lpr-control" id="lpr-location" type="text" name="location" value="{{ old('location', $laporan->location) }}" maxlength="255" required>
                <span class="lpr-help">Sebutkan gedung, lantai, atau titik yang mudah dikenali.</span>
                @error('location') <span class="lpr-error" role="alert">{{ $message }}</span> @enderror
            </label>

            <div class="lpr-field">
                <span class="lpr-label">Foto yang akan disimpan</span>
                <p class="lpr-help" id="lpr-preview-status" aria-live="polite">
                    {{ $laporan->photo_url ? 'Foto tersimpan tetap digunakan jika tidak memilih unggahan atau mengganti URL foto.' : 'Belum ada foto tersimpan. Pilih unggahan atau masukkan URL foto.' }}
                </p>
                <div class="lpr-preview-frame">
                    <img
                        class="lpr-preview-image"
                        id="lpr-image-preview"
                        @if ($laporan->photo_url)
                            src="{{ $laporan->photo_url }}"
                            data-saved-src="{{ $laporan->photo_url }}"
                            alt="Foto lokasi laporan yang saat ini tersimpan di {{ $laporan->location }}"
                        @else
                            alt="Pratinjau foto yang dipilih"
                            hidden
                        @endif
                        loading="lazy"
                        referrerpolicy="no-referrer"
                    >
                    <div class="lpr-photo-placeholder" id="lpr-preview-fallback" @if ($laporan->photo_url) hidden @endif>
                        <span class="lpr-photo-placeholder-icon" aria-hidden="true">⌖</span>
                        <p>{{ $laporan->photo_url ? 'Foto saat ini tidak dapat dimuat. Pilih pengganti untuk melanjutkan.' : 'Belum ada foto lokasi' }}</p>
                    </div>
                </div>
            </div>

            <label class="lpr-field" for="lpr-image-file">
                <span class="lpr-label">Unggah foto</span>
                <input class="lpr-control" id="lpr-image-file" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <span class="lpr-help">Pilih foto pengganti dalam format JPG, JPEG, PNG, atau WEBP (maksimal 5120 KB).</span>
                @error('image_file') <span class="lpr-error" role="alert">{{ $message }}</span> @enderror
            </label>

            <label class="lpr-field" for="lpr-image-url">
                <span class="lpr-label">URL foto lokasi</span>
                <input class="lpr-control" id="lpr-image-url" type="url" name="image_url" value="{{ old('image_url', $laporan->image_path ? '' : $laporan->image_url) }}" maxlength="2048" placeholder="https://contoh-situs.com/foto-lokasi.jpg">
                <span class="lpr-help">Opsional. Pilih salah satu: unggah foto atau tempel URL foto. Foto unggahan akan menang jika keduanya diisi.</span>
                @error('image_url') <span class="lpr-error" role="alert">{{ $message }}</span> @enderror
            </label>

            @if ($laporan->photo_url)
                <label class="lpr-remove-photo" for="lpr-remove-photo">
                    <input id="lpr-remove-photo" type="checkbox" name="remove_photo" value="1" {{ old('remove_photo') ? 'checked' : '' }}>
                    <span>Hapus foto lokasi</span>
                </label>
            @endif

            <label class="lpr-field" for="lpr-incident-date">
                <span class="lpr-label">Tanggal kejadian <span class="lpr-required" aria-hidden="true">*</span></span>
                <input class="lpr-control" id="lpr-incident-date" type="date" name="incident_date" value="{{ old('incident_date', $laporan->incident_date->format('Y-m-d')) }}" max="{{ now()->toDateString() }}" required>
                @error('incident_date') <span class="lpr-error" role="alert">{{ $message }}</span> @enderror
            </label>

            <label class="lpr-field" for="lpr-description">
                <span class="lpr-label">Deskripsi</span>
                <textarea class="lpr-control lpr-textarea" id="lpr-description" name="description" rows="5" placeholder="Ciri-ciri barang, waktu perkiraan, atau informasi lain yang membantu…">{{ old('description', $laporan->description) }}</textarea>
                <span class="lpr-help">Jangan cantumkan informasi pribadi yang sensitif.</span>
                @error('description') <span class="lpr-error" role="alert">{{ $message }}</span> @enderror
            </label>

            <div class="lpr-actions">
                <button class="lpr-button" type="submit">Simpan Perubahan</button>
                <a class="lpr-button lpr-button--light" href="{{ route('laporan.show', $laporan) }}">Batal</a>
            </div>
        </form>
    </div>
</section>
<script>
    (() => {
        const input = document.getElementById('lpr-image-file');
        const preview = document.getElementById('lpr-image-preview');
        const fallback = document.getElementById('lpr-preview-fallback');
        const status = document.getElementById('lpr-preview-status');
        const removePhoto = document.getElementById('lpr-remove-photo');
        const urlInput = document.getElementById('lpr-image-url');
        const savedSrc = preview.dataset.savedSrc || '';
        let objectUrl = null;

        const releasePreviewUrl = () => {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }
        };

        const restoreSavedPhoto = () => {
            preview.onerror = null;
            if (savedSrc) {
                preview.src = savedSrc;
                preview.hidden = false;
                fallback.hidden = true;
                status.textContent = 'Foto tersimpan saat ini akan tetap digunakan jika tidak memilih pengganti.';
            } else {
                preview.removeAttribute('src');
                preview.hidden = true;
                fallback.hidden = false;
                status.textContent = 'Belum ada foto tersimpan. Pilih unggahan atau masukkan URL foto.';
            }
            updateUrlStatus();
        };

        const updateRemoveStatus = () => {
            if (removePhoto && removePhoto.checked && !input.files.length) {
                status.textContent = 'Foto saat ini akan dihapus saat perubahan disimpan.';
            } else if (savedSrc && !input.files.length) {
                status.textContent = 'Foto tersimpan tetap digunakan jika tidak memilih unggahan atau mengganti URL foto.';
            }
        };

        const updateUrlStatus = () => {
            if (input.files.length) {
                return;
            }
            if (urlInput.value.trim()) {
                status.textContent = 'URL foto pada kolom akan disimpan; unggahan lokal akan menggantikannya jika dipilih.';
                return;
            }
            updateRemoveStatus();
        };

        input.addEventListener('change', () => {
            releasePreviewUrl();
            const file = input.files && input.files[0];

            if (!file) {
                restoreSavedPhoto();
                return;
            }

            objectUrl = URL.createObjectURL(file);
            preview.hidden = false;
            fallback.hidden = true;
            preview.src = objectUrl;
            status.textContent = 'Pratinjau unggahan baru — foto ini akan disimpan.';
        });

        preview.addEventListener('error', () => {
            preview.hidden = true;
            fallback.hidden = false;
            status.textContent = objectUrl
                ? 'Pratinjau foto unggahan gagal dimuat.'
                : 'Foto tersimpan tidak dapat dimuat. Pilih foto pengganti atau periksa URL foto.';
        });

        if (removePhoto) {
            removePhoto.addEventListener('change', updateUrlStatus);
        }
        urlInput.addEventListener('input', updateUrlStatus);
        updateUrlStatus();

        window.addEventListener('beforeunload', releasePreviewUrl, { once: true });
    })();
</script>
@endsection
