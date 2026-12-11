<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class HandoverRecord extends Model
{
    use HasFactory;

    protected $table = 'handover_records';

    protected $fillable = [
        'handover_code',
        'laporan_id',
        'item_id',
        'claim_id',
        'item_name',
        'recipient_name',
        'recipient_identity',
        'recipient_phone',
        'handover_location',
        'handover_date',
        'handed_over_by',
        'proof_photo_path',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'handover_date' => 'datetime',
        ];
    }

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(Laporan::class);
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handed_over_by');
    }

    public function getProofPhotoUrlAttribute(): ?string
    {
        if (! $this->proof_photo_path) {
            return null;
        }

        return Storage::disk('public')->url($this->proof_photo_path);
    }
}