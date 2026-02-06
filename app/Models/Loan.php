<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Loan extends Model
{
    protected $table = 'loans';
    protected $primaryKey = 'loan_id';
    public $timestamps = false;

    protected $fillable = [
        'loan_code',
        'member_id',
        'staff_id',
        'loan_date',
        'due_date',
        'return_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    /**
     * Get the member who borrowed
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    /**
     * Get the staff who processed the loan
     */
    public function staff(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'staff_id');
    }

    /**
     * Get the loan details (books in this loan)
     */
    public function loanDetails(): HasMany
    {
        return $this->hasMany(LoanDetail::class, 'loan_id');
    }

    /**
     * Get the fine for this loan
     */
    public function fine(): HasOne
    {
        return $this->hasOne(Fine::class, 'loan_id');
    }
}

