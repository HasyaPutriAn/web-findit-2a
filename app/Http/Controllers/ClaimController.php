<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClaimController extends Controller
{
    public function index(): View
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return view('claims.index', [
                'isAdmin' => true,
                'claims' => Claim::with(['item', 'user', 'reviewer'])
                    ->latest()
                    ->paginate(10),
                'stats' => [
                    'total' => Claim::count(),
                    'pending' => Claim::where('status', 'pending')->count(),
                    'approved' => Claim::where('status', 'approved')->count(),
                    'rejected' => Claim::where('status', 'rejected')->count(),
                ],
            ]);
        }

        $claims = auth()->check()
            ? Claim::with(['item', 'reviewer'])->where('user_id', auth()->id())->latest()->get()
            : collect();

        return view('claims.index', [
            'isAdmin' => false,
            'claims' => $claims,
            'claimedItemIds' => $claims->pluck('item_id')->all(),
            'items' => Item::where('jenis', 'found')
                ->whereDoesntHave('claims', fn ($query) => $query->where('status', 'approved'))
                ->latest()
                ->paginate(9),
        ]);
    }

    public function create(Item $item): View
    {
        abort_unless(
            $item->jenis === 'found' && ! $item->claims()->where('status', 'approved')->exists(),
            404
        );

        $alreadyClaimed = Claim::where('user_id', auth()->id())
            ->where('item_id', $item->id)
            ->exists();

        return view('claims.create', compact('item', 'alreadyClaimed'));
    }

    public function store(Request $request, Item $item): RedirectResponse
    {
        abort_unless(
            $item->jenis === 'found' && ! $item->claims()->where('status', 'approved')->exists(),
            404
        );

        if (Claim::where('user_id', auth()->id())->where('item_id', $item->id)->exists()) {
            return redirect()->route('claims.index')
                ->with('error', 'Kamu sudah mengajukan klaim untuk barang ini.');
        }

        $data = $request->validate([
            'proof_description' => ['required', 'string', 'min:20', 'max:2000'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
        ], [
            'proof_description.required' => 'Jelaskan bukti kepemilikan barang.',
            'proof_description.min' => 'Jelaskan ciri khusus barang minimal 20 karakter.',
            'proof_description.max' => 'Penjelasan bukti maksimal 2000 karakter.',
            'contact_phone.max' => 'Nomor telepon maksimal 30 karakter.',
        ]);

        try {
            Claim::create($data + [
                'user_id' => auth()->id(),
                'item_id' => $item->id,
                'status' => 'pending',
            ]);
        } catch (QueryException $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Pengajuan klaim gagal disimpan. Silakan coba kembali.');
        }

        return redirect()->route('claims.index')
            ->with('success', 'Klaim berhasil dikirim dan menunggu pemeriksaan admin.');
    }

    public function review(Request $request, Claim $claim): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
            'admin_note' => ['required_if:status,rejected', 'nullable', 'string', 'max:1000'],
        ], [
            'status.required' => 'Pilih keputusan klaim.',
            'status.in' => 'Keputusan klaim tidak valid.',
            'admin_note.required_if' => 'Alasan penolakan wajib diisi.',
            'admin_note.max' => 'Catatan admin maksimal 1000 karakter.',
        ]);

        $result = DB::transaction(function () use ($claim, $data) {
            Item::whereKey($claim->item_id)->lockForUpdate()->firstOrFail();
            $lockedClaim = Claim::whereKey($claim->id)->lockForUpdate()->firstOrFail();

            if ($lockedClaim->status !== 'pending') {
                return 'reviewed';
            }

            if ($data['status'] === 'approved' && Claim::where('item_id', $claim->item_id)
                ->where('id', '!=', $claim->id)
                ->where('status', 'approved')
                ->exists()) {
                return 'already_claimed';
            }

            $lockedClaim->update($data + [
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            return null;
        });

        if ($result === 'reviewed') {
            return redirect()->route('claims.index')
                ->with('error', 'Klaim ini sudah pernah ditinjau.');
        }

        if ($result === 'already_claimed') {
            return redirect()->route('claims.index')
                ->with('error', 'Barang ini sudah memiliki klaim yang disetujui.');
        }

        return redirect()->route('claims.index')
            ->with('success', 'Klaim berhasil ditinjau.');
    }
}
