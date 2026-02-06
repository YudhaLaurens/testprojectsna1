<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    protected $table = 'fines';
    protected $primaryKey = 'fine_id';
    public $timestamps = false;

    protected $fillable = [
        'loan_id',
        'member_id',
        'fine_amount',
        'fine_reason',
        'overdue_days',
        'payment_status',
        'payment_date',
    ];

    protected $casts = [
        'fine_amount' => 'decimal:2',
        'overdue_days' => 'integer',
        'payment_date' => 'date',
    ];

    /**
     * Get the loan this fine is for
     */
    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class, 'loan_id');
    }

    /**
     * Get the member who owes this fine
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }
}

