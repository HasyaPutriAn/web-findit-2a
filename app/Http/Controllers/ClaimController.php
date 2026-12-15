<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use App\Models\Laporan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClaimController extends Controller
{
    public function index(): View
    {
        $claims = Claim::with(['user', 'item', 'laporan', 'reviewer'])
            ->latest()
            ->get()
            ->map(function (Claim $claim) {
                $itemName = $claim->item?->nama_barang ?? 'Barang Temuan #' . $claim->item_id;
                $foundLocation = $claim->laporan?->location ?? 'Pos Keamanan Kampus';

                return [
                    'id' => 'KLM-' . $claim->created_at?->format('Y') . '-' . str_pad((string) $claim->id, 3, '0', STR_PAD_LEFT),
                    'model_id' => $claim->id,
                    'item_name' => $itemName,
                    'found_location' => $foundLocation,
                    'claimant_name' => $claim->claimant_name ?? ($claim->user?->name ?? '-'),
                    'claimant_identity' => $claim->claimant_identity ?? ($claim->user?->nim ?? '-'),
                    'claimant_phone' => $claim->claimant_phone ?? '-',
                    'claim_date' => $claim->created_at?->format('d M Y, H:i') ?? '-',
                    'proof_description' => $claim->proof_description ?? ($claim->description ?? '-'),
                    'status' => $claim->status,
                    'admin_note' => $claim->admin_note,
                    'has_proof_photo' => ! empty($claim->proof_photo_path),
                ];
            });

        $items = Item::orderBy('nama_barang')->get();

        return view('claims.index', compact('claims', 'items'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'laporan_id' => ['nullable', 'exists:laporan,id'],
            'claimant_name' => ['required', 'string', 'max:150'],
            'claimant_identity' => ['required', 'string', 'max:60'],
            'claimant_phone' => ['nullable', 'string', 'max:30'],
            'proof_description' => ['required', 'string', 'min:5', 'max:2000'],
            'proof_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $userId = Auth::id();

        if ($userId) {
            $existingClaim = Claim::where('user_id', $userId)
                ->where('item_id', $validated['item_id'])
                ->whereIn('status', ['pending', 'approved'])
                ->exists();

            if ($existingClaim) {
                return back()
                    ->withInput()
                    ->with('error', 'Kamu sudah mengajukan klaim aktif pada barang ini.');
            }
        }

        if (! empty($validated['laporan_id']) && $userId) {
            $laporan = Laporan::find($validated['laporan_id']);
            if ($laporan && (int) $laporan->user_id === (int) $userId) {
                return back()
                    ->withInput()
                    ->with('error', 'Kamu tidak dapat mengajukan klaim atas laporan milikmu sendiri.');
            }
        }

        $proofPath = null;
        if ($request->hasFile('proof_photo')) {
            $proofPath = $request->file('proof_photo')->store('claims/proofs', 'local');
        }

        Claim::create([
            'user_id' => $userId,
            'item_id' => $validated['item_id'],
            'laporan_id' => $validated['laporan_id'] ?? null,
            'claimant_name' => $validated['claimant_name'],
            'claimant_identity' => $validated['claimant_identity'],
            'claimant_phone' => $validated['claimant_phone'] ?? null,
            'description' => $validated['proof_description'],
            'proof_description' => $validated['proof_description'],
            'proof_photo_path' => $proofPath,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('claims.index')
            ->with('success', 'Pengajuan klaim berhasil dikirim dan menunggu verifikasi.');
    }

    public function approve(Request $request, Claim $claim): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($claim, $validated) {
            $claim->update([
                'status' => 'approved',
                'admin_note' => $validated['admin_note'] ?? 'Klaim disetujui.',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

            Claim::where('item_id', $claim->item_id)
                ->where('id', '!=', $claim->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'admin_note' => 'Ditolak otomatis karena klaim lain pada barang ini telah disetujui.',
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                ]);
        });

        return back()->with('success', 'Klaim berhasil disetujui.');
    }

    public function reject(Request $request, Claim $claim): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $claim->update([
            'status' => 'rejected',
            'admin_note' => $validated['admin_note'] ?? 'Klaim ditolak.',
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', 'Klaim berhasil ditolak.');
    }

    public function proofPhoto(Claim $claim)
    {
        if (! $claim->proof_photo_path || ! Storage::disk('local')->exists($claim->proof_photo_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($claim->proof_photo_path);
    }
}