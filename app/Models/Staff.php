<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Staff extends Model
{
    protected $table = 'staff';
    protected $primaryKey = 'staff_id';
    public $timestamps = false;

    protected $fillable = [
        'staff_code',
        'full_name',
        'email',
        'phone',
        'position',
        'username',
        'password',
        'status',
    ];

    /**
     * Get the loans processed by this staff
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class, 'staff_id');
    }

    /**
     * Get the activity logs for this staff
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'staff_id');
    }
}

