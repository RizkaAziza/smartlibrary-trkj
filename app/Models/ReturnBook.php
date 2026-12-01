<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReturnBook extends Model
{
    protected $fillable = [
        'loan_id',
        'return_date',
        'condition_note',
        'book_condition',
        'compensation_amount',
        'compensation_status',
        'repair_status',
    ];

    protected function casts(): array
    {
        return [
            'return_date' => 'date',
            'compensation_amount' => 'decimal:2',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }
}