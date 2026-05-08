<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    protected $fillable = [
        'borrowing_id',
        'member_id',
        'amount',
        'overdue_days',
        'daily_rate',
        'fine_date',
        'is_paid',
        'paid_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'daily_rate' => 'decimal:2',
        'fine_date' => 'date',
        'is_paid' => 'boolean',
        'paid_date' => 'date',
    ];

    public function borrowing(): BelongsTo
    {
        return $this->belongsTo(Borrowing::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function markAsPaid(): void
    {
        $this->update([
            'is_paid' => true,
            'paid_date' => now(),
        ]);
    }
}
