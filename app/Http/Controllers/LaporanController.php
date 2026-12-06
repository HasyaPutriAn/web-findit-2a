<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\FilesystemException;

class LaporanController extends Controller
{
    // Publik: hanya laporan yang sudah disetujui (admin melihat semua)
    public function index(Request $request)
    {
        $laporan = Laporan::with('user')
            ->when(! $this->isAdmin(), fn ($q) => $q->where('status', 'approved'))
            ->when($request->cari, fn ($q, $cari) => $q->where(function ($w) use ($cari) {
                $w->where('location', 'like', "%{$cari}%")
                  ->orWhere('description', 'like', "%{$cari}%");
            }))
            ->when($request->type, fn ($q, $type) => $q->where('type', $type))
            ->when($this->isAdmin() && $request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('laporan.index', compact('laporan'));
    }

    // Laporan milik pengguna sendiri, semua status
    public function saya()
    {
        $laporan = Laporan::where('user_id', $this->pengguna()?->id)
            ->latest()
            ->paginate(9);

        return view('laporan.saya', compact('laporan'));
    }

    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $pengguna = $this->pengguna();
        abort_if(! $pengguna, 403, 'Silakan login terlebih dahulu.');

        $imageFile = $request->file('image_file');

        if ($imageFile) {
            try {
                $path = $imageFile->store('laporan', 'public');
            } catch (FilesystemException $exception) {
                report($exception);

                return back()->withInput()->withErrors([
                    'image_file' => 'Foto gagal disimpan. Periksa penyimpanan lalu coba unggah kembali.',
                ]);
            }

            if ($path === false) {
                return back()->withInput()->withErrors([
                    'image_file' => 'Foto gagal disimpan. Periksa penyimpanan lalu coba unggah kembali.',
                ]);
            }
            $data['image_path'] = $path;
            $data['image_url'] = null;
        } else {
            $data['image_path'] = null;
            $data['image_url'] = $request->filled('image_url') ? trim((string) $request->input('image_url')) : null;
        }

        try {
            Laporan::create($data + ['user_id' => $pengguna->id, 'status' => 'pending']);
        } catch (QueryException $exception) {
            $cleaned = $this->deleteStoredImage($data['image_path'] ?? null);
            report($exception);

            $response = back()->withInput()->with('error', 'Laporan gagal disimpan. Silakan coba kembali.');
            if (! $cleaned) {
                $response->with('warning', 'Foto yang diunggah belum dapat dibersihkan dari penyimpanan.');
            }

            return $response;
        }

        return redirect()->route('laporan.saya')
            ->with('success', 'Laporan berhasil dikirim dan menunggu verifikasi admin.');
    }

    public function show(Laporan $laporan)
    {
        abort_unless(
            $laporan->status === 'approved' || $this->bolehKelola($laporan),
            404
        );

        $laporan->load(['user', 'verifier']);

        return view('laporan.show', compact('laporan'));
    }

    public function edit(Laporan $laporan)
    {
        $this->otorisasi($laporan);

        return view('laporan.edit', compact('laporan'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $this->otorisasi($laporan);

        $data = $this->validasi($request);
        $oldImagePath = $laporan->image_path;
        $removePhoto = $request->boolean('remove_photo');
        $newImagePath = null;

        if ($request->hasFile('image_file')) {
            try {
                $newImagePath = $request->file('image_file')->store('laporan', 'public');
            } catch (FilesystemException $exception) {
                report($exception);

                return back()->withInput()->withErrors([
                    'image_file' => 'Foto pengganti gagal disimpan. Foto lama tetap dipertahankan; silakan coba kembali.',
                ]);
            }

            if ($newImagePath === false) {
                return back()->withInput()->withErrors([
                    'image_file' => 'Foto pengganti gagal disimpan. Foto lama tetap dipertahankan; silakan coba kembali.',
                ]);
            }
            $data['image_path'] = $newImagePath;
            $data['image_url'] = null;
        } elseif ($request->filled('image_url')) {
            $data['image_path'] = null;
            $data['image_url'] = trim((string) $request->input('image_url'));
        } elseif ($removePhoto) {
            $data['image_path'] = null;
            $data['image_url'] = null;
        } else {
            unset($data['image_url']);
            unset($data['image_path']);
        }

        // Kalau pemilik mengubah isi, laporan diverifikasi ulang
        if (! $this->isAdmin()) {
            $data['status'] = 'pending';
            $data['verified_by'] = null;
            $data['verified_at'] = null;
            $data['admin_note'] = null;
        }

        try {
            $saved = DB::transaction(fn () => $laporan->update($data));
        } catch (QueryException $exception) {
            $cleaned = $this->deleteStoredImage($newImagePath);
            report($exception);

            $response = back()->withInput()
                ->with('error', 'Perubahan laporan gagal disimpan. Foto lama tetap dipertahankan.');
            if (! $cleaned) {
                $response->with('warning', 'Foto pengganti yang belum tersimpan juga gagal dibersihkan.');
            }

            return $response;
        }

        if (! $saved) {
            $cleaned = $this->deleteStoredImage($newImagePath);

            $response = back()->withInput()
                ->with('error', 'Perubahan laporan gagal disimpan. Foto lama tetap dipertahankan.');
            if (! $cleaned) {
                $response->with('warning', 'Foto pengganti yang belum tersimpan juga gagal dibersihkan.');
            }

            return $response;
        }

        $photoChanged = $newImagePath !== null || $request->filled('image_url') || $removePhoto;
        $oldPhotoRemoved = ! $photoChanged || $this->deleteStoredImage($oldImagePath);

        $response = redirect()->route('laporan.show', $laporan)
            ->with('success', 'Laporan berhasil diperbarui.');

        if (! $oldPhotoRemoved) {
            $response->with('warning', 'Laporan tersimpan, tetapi foto lama gagal dihapus dari penyimpanan.');
        }

        return $response;
    }

    public function destroy(Laporan $laporan)
    {
        $this->otorisasi($laporan);

        $oldImagePath = $laporan->image_path;
        if (! $laporan->delete()) {
            return back()->with('error', 'Laporan gagal dihapus. Silakan coba kembali.');
        }

        $photoRemoved = $this->deleteStoredImage($oldImagePath);

        $response = redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');

        if (! $photoRemoved) {
            $response->with('warning', 'Laporan terhapus, tetapi foto gagal dihapus dari penyimpanan.');
        }

        return $response;
    }

    // Khusus admin: setujui atau tolak laporan
    public function verifikasi(Request $request, Laporan $laporan)
    {
        abort_unless($this->isAdmin(), 403, 'Hanya admin yang dapat memverifikasi.');

        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'required_if:status,rejected|nullable|string|max:500',
        ], [
            'status.required' => 'Pilih keputusan verifikasi.',
            'status.in' => 'Keputusan tidak valid.',
            'admin_note.required_if' => 'Alasan penolakan wajib diisi.',
            'max' => 'Catatan terlalu panjang.',
        ]);

        $laporan->update($data + [
            'verified_by' => $this->pengguna()?->id,
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Laporan berhasil diverifikasi.');
    }

    // ---------- Bagian pendukung ----------

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'type' => 'required|in:lost,found',
            'location' => 'required|string|max:255',
            'incident_date' => 'required|date|before_or_equal:today',
            'description' => 'nullable|string|max:1000',
            'image_url' => 'nullable|url:http,https|max:2048',
            'image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_photo' => 'nullable|boolean',
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'in' => 'Pilihan tidak valid.',
            'date' => 'Format tanggal tidak valid.',
            'before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
            'max' => 'Isian terlalu panjang.',
            'image_url.url' => 'Masukkan tautan URL gambar yang valid dan diawali http:// atau https://.',
            'image_url.max' => 'Tautan gambar maksimal 2048 karakter.',
            'image_file.image' => 'Berkas yang dipilih harus berupa gambar.',
            'image_file.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image_file.max' => 'Ukuran foto maksimal 5120 KB.',
        ]);

        unset($data['image_file'], $data['remove_photo']);

        return $data;
    }

    // SEMENTARA: sebelum login ada, di laptop (APP_ENV=local) dipakai user pertama
    private function pengguna(): ?User
    {
        return auth()->user() ?? (app()->isLocal() ? User::query()->first() : null);
    }

    // SEMENTARA: tanpa login di laptop dianggap admin agar bisa dites.
    // Setelah login ada, admin = kolom users.role bernilai 'admin' (tanya ketua).
    private function isAdmin(): bool
    {
        if (! auth()->check()) {
            return app()->isLocal();
        }

        return auth()->user()->role === 'admin';
    }

    private function bolehKelola(Laporan $laporan): bool
    {
        return $this->isAdmin() || $laporan->user_id === $this->pengguna()?->id;
    }

    private function otorisasi(Laporan $laporan): void
    {
        abort_unless($this->bolehKelola($laporan), 403, 'Anda tidak berhak mengubah laporan ini.');
    }

    private function deleteStoredImage(?string $path): bool
    {
        if (! $path) {
            return true;
        }

        try {
            return Storage::disk('public')->delete($path);
        } catch (FilesystemException $exception) {
            Log::warning('Gagal menghapus foto laporan dari penyimpanan.', [
                'path' => $path,
                'exception' => $exception,
            ]);

            return false;
        }
    }
}