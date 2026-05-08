<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class Member extends Model
{
    protected $fillable = [
        'membership_id',
        'name',
        'email',
        'phone',
        'address',
        'membership_date',
        'expiry_date',
        'is_active',
    ];

    protected $casts = [
        'membership_date' => 'date',
        'expiry_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class);
    }

    public function isActive(): bool
    {
        return $this->is_active && $this->expiry_date->isFuture();
    }

    
    
    public function getTotalUnpaidFinesAttribute(): float
    {
        return $this->fines()->where('is_paid', false)->sum('amount');
    }
}
