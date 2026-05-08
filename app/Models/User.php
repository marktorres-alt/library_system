<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'membership_date',
        'membership_expiry',
        'is_active',
        'membership_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'membership_date' => 'date',
            'membership_expiry' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'librarian'; // Admin role is equivalent to librarian
    }

    public function isLibrarian(): bool
    {
        return $this->role === 'librarian';
    }

    public function isAssistant(): bool
    {
        return $this->role === 'assistant';
    }

    public function isBorrower(): bool
    {
        return $this->role === 'borrower';
    }

    public function getMyBorrowings()
    {
        return $this->borrowings()->where('member_id', $this->id);
    }

    public function getMyFines()
    {
        return $this->fines()->where('member_id', $this->id);
    }

    public function canManageBooks(): bool
    {
        return $this->isLibrarian();
    }

    public function canManageMembers(): bool
    {
        return $this->isLibrarian();
    }

    public function canBorrowReturn(): bool
    {
        return $this->isLibrarian();
    }

    public function canViewReports(): bool
    {
        return $this->isLibrarian();
    }

    public function canManageOwnAccount(): bool
    {
        return $this->isLibrarian() || $this->isAssistant();
    }

    public function canViewCatalog(): bool
    {
        return true; // All users can view the catalog
    }

    public function canSearchResources(): bool
    {
        return true; // All users can search resources
    }

    public function canPlaceHold(): bool
    {
        return $this->isLibrarian() || $this->isAssistant();
    }

    public function getMembershipStatus(): string
    {
        if (!$this->is_active) {
            return 'Inactive';
        }
        
        if ($this->membership_expiry) {
            $expiryDate = is_string($this->membership_expiry) ? 
                \Carbon\Carbon::parse($this->membership_expiry) : 
                $this->membership_expiry;
            
            if ($expiryDate->isPast()) {
                return 'Expired';
            }
        }
        
        return 'Active';
    }

    public function isMembershipValid(): bool
    {
        if (!$this->is_active) {
            return false;
        }
        
        if ($this->membership_expiry) {
            $expiryDate = is_string($this->membership_expiry) ? 
                \Carbon\Carbon::parse($this->membership_expiry) : 
                $this->membership_expiry;
            
            return $expiryDate->isFuture();
        }
        
        return true;
    }

    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
}
