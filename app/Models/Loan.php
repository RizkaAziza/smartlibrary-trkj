<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected $fillable = [
        'member_id',
        'book_id',
        'loan_date',
        'due_date',
        'status',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'loan_date' => 'date',
            'due_date' => 'date',
        ];
    }

    // Relasi ke buku
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    // Relasi ke anggota
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    // Relasi ke riwayat perpanjangan
    public function extensions(): HasMany
    {
        return $this->hasMany(LoanExtension::class);
    }

    // Relasi ke data pengembalian
    public function returnBook(): HasOne
    {
        return $this->hasOne(ReturnBook::class);
    }
}
