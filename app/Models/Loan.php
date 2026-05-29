<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_code', 'book_id', 'member_id',
        'loan_date', 'due_date', 'return_date',
        'status', 'fine', 'notes',
    ];

    protected $casts = [
        'loan_date'   => 'date',
        'due_date'    => 'date',
        'return_date' => 'date',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function isOverdue(): bool
    {
        return in_array($this->status, ['borrowed', 'overdue']) && $this->due_date->isPast();
    }

    public function calculateFine(): int
    {
        $refDate = $this->return_date ?? Carbon::today();
        if ($refDate->gt($this->due_date)) {
            return $this->due_date->diffInDays($refDate) * 1000;
        }
        return 0;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'          => 'Menunggu Persetujuan',
            'borrowed'         => 'Dipinjam',
            'return_requested' => 'Pengajuan Kembali',
            'returned'         => 'Dikembalikan',
            'overdue'          => 'Terlambat',
            'rejected'         => 'Ditolak',
            default            => $this->status,
        };
    }

    public function isActive(): bool
    {
        return in_array($this->status, ['borrowed', 'overdue', 'return_requested']);
    }
}
