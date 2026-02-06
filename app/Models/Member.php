<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $table = 'members';
    protected $primaryKey = 'member_id';
    public $timestamps = false;

    protected $fillable = [
        'member_code',
        'full_name',
        'email',
        'phone',
        'address',
        'date_of_birth',
        'gender',
        'member_type',
        'join_date',
        'expired_date',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'join_date' => 'date',
        'expired_date' => 'date',
    ];

    /**
     * Get the loans for this member
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'member_id');
    }

    /**
     * Get the fines for this member
     */
    public function fines(): HasMany
    {
        return $this->hasMany(Fine::class, 'member_id');
    }

    /**
     * Get the reservations for this member
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'member_id');
    }
}

