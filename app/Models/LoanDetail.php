<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanDetail extends Model
{
    protected $table = 'loan_details';
    protected $primaryKey = 'loan_detail_id';
    public $timestamps = false;

    protected $fillable = [
        'loan_id',
        'book_id',
        'condition_borrowed',
        'condition_returned',
        'notes',
    ];

    /**
     * Get the loan this detail belongs to
     */
    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class, 'loan_id');
    }

    /**
     * Get the book in this loan detail
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}

