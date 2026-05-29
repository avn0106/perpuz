<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'member_code',
        'name',
        'email',
        'phone',
        'address',
        'joined_at',
        'status',
    ];

    protected $casts = [
        'joined_at' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->hasMany(Loan::class)->whereIn('status', ['borrowed', 'overdue', 'return_requested']);
    }

    public function pendingLoans(): HasMany
    {
        return $this->hasMany(Loan::class)->where('status', 'pending');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /** Cek apakah member sudah pernah mereview buku ini */
    public function hasReviewed(int $bookId): bool
    {
        return $this->reviews()->where('book_id', $bookId)->exists();
    }

    /** Cek apakah member pernah meminjam buku ini (sudah dikembalikan) */
    public function hasBorrowed(int $bookId): bool
    {
        return $this->loans()
            ->where('book_id', $bookId)
            ->where('status', 'returned')
            ->exists();
    }
}
