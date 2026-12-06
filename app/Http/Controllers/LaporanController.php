<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\User;
use Illuminate\Http\Request;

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

        Laporan::create($data + ['user_id' => $pengguna->id, 'status' => 'pending']);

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

        // Kalau pemilik mengubah isi, laporan diverifikasi ulang
        if (! $this->isAdmin()) {
            $data['status'] = 'pending';
            $data['verified_by'] = null;
            $data['verified_at'] = null;
            $data['admin_note'] = null;
        }

        $laporan->update($data);

        return redirect()->route('laporan.show', $laporan)
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(Laporan $laporan)
    {
        $this->otorisasi($laporan);

        $laporan->delete();

        return redirect()->route('laporan.index')
            ->with('success', 'Laporan berhasil dihapus.');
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
        return $request->validate([
            'type' => 'required|in:lost,found',
            'location' => 'required|string|max:255',
            'incident_date' => 'required|date|before_or_equal:today',
            'description' => 'nullable|string|max:1000',
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'in' => 'Pilihan tidak valid.',
            'date' => 'Format tanggal tidak valid.',
            'before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
            'max' => 'Isian terlalu panjang.',
        ]);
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
}