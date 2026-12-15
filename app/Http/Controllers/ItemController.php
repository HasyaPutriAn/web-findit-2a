<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use League\Flysystem\FilesystemException;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'kategori' => ['nullable', 'string', 'max:100'],
            'jenis' => ['nullable', 'in:lost,found'],
        ]);

        $items = Item::query()
            ->when($filters['q'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%")
                        ->orWhere('merek', 'like', "%{$search}%");
                });
            })
            ->when($filters['kategori'] ?? null, fn ($query, $category) => $query->where('kategori', $category))
            ->when($filters['jenis'] ?? null, fn ($query, $type) => $query->where('jenis', $type))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Item::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        $stats = [
            'total' => Item::count(),
            'lost' => Item::where('jenis', 'lost')->count(),
            'found' => Item::where('jenis', 'found')->count(),
        ];

        return view('items.index', [
            'items' => $items,
            'categories' => $categories,
            'stats' => $stats,
            'canManage' => $this->canManage(),
        ]);
    }

    public function create(): View
    {
        $this->authorizeManage();

        return view('items.create', ['categories' => $this->categories()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeManage();
        $data = $this->validateItem($request);
        $photoPath = $this->storePhoto($request->file('foto'));

        if ($request->hasFile('foto') && $photoPath === false) {
            return back()->withInput()->withErrors([
                'foto' => 'Foto gagal disimpan. Periksa penyimpanan lalu coba kembali.',
            ]);
        }

        $data['foto'] = $photoPath ?: null;

        try {
            $item = Item::create($data);
        } catch (QueryException $exception) {
            $cleaned = $this->deletePhoto($data['foto']);
            report($exception);

            $response = back()->withInput()->with('error', 'Data barang gagal disimpan. Silakan coba kembali.');
            if (! $cleaned) {
                $response->with('warning', 'Foto yang diunggah belum dapat dibersihkan dari penyimpanan.');
            }

            return $response;
        }

        return redirect()->route('items.show', $item)
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function show(Item $item): View
    {
        return view('items.show', compact('item'));
    }

    public function edit(Item $item): View
    {
        $this->authorizeManage();

        return view('items.edit', [
            'item' => $item,
            'categories' => $this->categories(),
        ]);
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        $this->authorizeManage();
        $data = $this->validateItem($request);

        if ($item->claims()->exists() && $data['jenis'] !== 'found') {
            return redirect()->route('items.edit', $item)
                ->withInput()
                ->with('error', 'Jenis barang tidak dapat diubah karena sudah memiliki pengajuan klaim.');
        }

        $oldPhotoPath = $item->foto;
        $newPhotoPath = null;
        $removePhoto = $request->boolean('remove_foto');

        if ($request->hasFile('foto')) {
            $newPhotoPath = $this->storePhoto($request->file('foto'));

            if ($newPhotoPath === false) {
                return back()->withInput()->withErrors([
                    'foto' => 'Foto pengganti gagal disimpan. Foto lama tetap dipertahankan.',
                ]);
            }

            $data['foto'] = $newPhotoPath;
        } elseif ($removePhoto) {
            $data['foto'] = null;
        } else {
            unset($data['foto']);
        }

        try {
            $saved = $item->update($data);
        } catch (QueryException $exception) {
            $cleaned = $this->deletePhoto($newPhotoPath);
            report($exception);

            $response = back()->withInput()->with('error', 'Perubahan data barang gagal disimpan.');
            if (! $cleaned) {
                $response->with('warning', 'Foto pengganti yang belum tersimpan juga gagal dibersihkan.');
            }

            return $response;
        }

        if (! $saved) {
            $cleaned = $this->deletePhoto($newPhotoPath);

            $response = back()->withInput()->with('error', 'Perubahan data barang gagal disimpan.');
            if (! $cleaned) {
                $response->with('warning', 'Foto pengganti yang belum tersimpan juga gagal dibersihkan.');
            }

            return $response;
        }

        $photoChanged = $newPhotoPath !== null || $removePhoto;
        $oldPhotoRemoved = ! $photoChanged || $this->deletePhoto($oldPhotoPath);

        $response = redirect()->route('items.show', $item)
            ->with('success', 'Data barang berhasil diperbarui.');
        if (! $oldPhotoRemoved) {
            $response->with('warning', 'Data tersimpan, tetapi foto lama gagal dihapus dari penyimpanan.');
        }

        return $response;
    }

    public function destroy(Item $item): RedirectResponse
    {
        $this->authorizeManage();

        if ($item->laporan()->exists() || $item->handovers()->exists() || $item->claims()->exists()) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Barang tidak dapat dihapus karena masih digunakan pada laporan, klaim, atau serah terima.');
        }

        $photoPath = $item->foto;
        if (! $item->delete()) {
            return redirect()->route('items.show', $item)
                ->with('error', 'Data barang gagal dihapus. Silakan coba kembali.');
        }

        $photoRemoved = $this->deletePhoto($photoPath);
        $response = redirect()->route('items.index')->with('success', 'Data barang berhasil dihapus.');
        if (! $photoRemoved) {
            $response->with('warning', 'Data terhapus, tetapi foto gagal dihapus dari penyimpanan.');
        }

        return $response;
    }

    private function validateItem(Request $request): array
    {
        return $request->validate([
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', 'in:lost,found'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'warna' => ['nullable', 'string', 'max:100'],
            'merek' => ['nullable', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_foto' => ['nullable', 'boolean'],
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'jenis.in' => 'Pilih jenis barang yang valid.',
            'foto.image' => 'Berkas harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);
    }

    private function categories(): Collection
    {
        return Item::query()
            ->select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');
    }

    private function storePhoto(?UploadedFile $photo): string|false|null
    {
        if (! $photo) {
            return null;
        }

        try {
            return $photo->store('items', 'public');
        } catch (FilesystemException $exception) {
            report($exception);

            return false;
        }
    }

    private function deletePhoto(?string $path): bool
    {
        if (! $path) {
            return true;
        }

        try {
            return Storage::disk('public')->delete($path);
        } catch (FilesystemException $exception) {
            Log::warning('Gagal menghapus foto barang dari penyimpanan.', [
                'path' => $path,
                'exception' => $exception,
            ]);

            return false;
        }
    }

    private function canManage(): bool
    {
        return auth()->check() || app()->isLocal();
    }

    private function authorizeManage(): void
    {
        abort_unless($this->canManage(), 403, 'Silakan login untuk mengelola data barang.');
    }
}
