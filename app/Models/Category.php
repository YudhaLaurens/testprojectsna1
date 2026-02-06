<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'category_id';
    public $timestamps = false;

    protected $fillable = [
        'category_name',
        'description',
    ];

    /**
     * Get the books in this category
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'category_id');
    }
}

