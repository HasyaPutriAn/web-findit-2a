<?php

namespace App\Http\Controllers;

use App\Models\HandoverRecord;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HandoverRecordController extends Controller
{
    public function index(): View
    {
        return view('handovers.index', [
            'handovers' => HandoverRecord::with('officer')
                ->latest('handover_date')
                ->paginate(10),
            'stats' => [
                'total' => HandoverRecord::count(),
                'completed' => HandoverRecord::where('status', 'completed')->count(),
                'cancelled' => HandoverRecord::where('status', 'cancelled')->count(),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Hanya admin yang dapat mencatat serah terima.'
        );

        $data = $request->validate([
            'item_name' => ['required', 'string', 'max:255'],
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_identity' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['nullable', 'string', 'max:30'],
            'handover_location' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ], [
            'required' => 'Kolom ini wajib diisi.',
            'max' => 'Isian melebihi batas karakter.',
        ]);

        $data['handover_code'] = 'BAST-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        $data['handover_date'] = now();
        $data['handed_over_by'] = auth()->id();
        $data['status'] = 'completed';

        HandoverRecord::create($data);

        return redirect()->route('handovers.index')
            ->with('success', 'Serah terima berhasil dicatat.');
    }
}
