<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Klaim Barang - FindIt</title>
</head>
<body>
    <h1>Ajukan Klaim Barang</h1>
    <a href="{{ route('claims.index') }}">Lihat Klaim Saya</a>

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('claims.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="item_id">Pilih Barang</label><br>
            <select name="item_id" id="item_id" required>
                <option value="">-- Pilih Barang --</option>
                @foreach ($items as $item)
                    <option value="{{ $item->id }}" {{ (old('item_id', $selectedItemId) == $item->id) ? 'selected' : '' }}>
                        {{ $item->nama_barang }} ({{ strtoupper($item->jenis) }})
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="laporan_id">Terkait Laporan (Opsional)</label><br>
            <select name="laporan_id" id="laporan_id">
                <option value="">-- Tidak ada --</option>
                @foreach ($laporans as $laporan)
                    <option value="{{ $laporan->id }}" {{ old('laporan_id') == $laporan->id ? 'selected' : '' }}>
                        #{{ $laporan->id }} - {{ $laporan->location }} ({{ $laporan->incident_date?->format('d-m-Y') }})
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="description">Deskripsi / Ciri Bukti Kepemilikan</label><br>
            <textarea name="description" id="description" rows="4" required>{{ old('description') }}</textarea>
        </div>

        <br>

        <div>
            <label for="proof_photo">Foto Bukti (Opsional, maks 2MB)</label><br>
            <input type="file" name="proof_photo" id="proof_photo" accept=".jpg,.jpeg,.png,.webp">
        </div>

        <br>

        <button type="submit">Kirim Klaim</button>
    </form>
</body>
</html>