<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'publisher',
        'year',
        'genre',
        'quantity',
        'available_quantity',
        'shelf_location',
        'cover_image',
    ];

    protected $casts = [
        'year' => 'integer',
        'quantity' => 'integer',
        'available_quantity' => 'integer',
    ];

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    public function isAvailable(): bool
    {
        return $this->available_quantity > 0;
    }

    public function getBorrowedCountAttribute(): int
    {
        return $this->quantity - $this->available_quantity;
    }
}
