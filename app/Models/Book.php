<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $table = 'books';
    protected $primaryKey = 'book_id';
    public $timestamps = false;

    protected $fillable = [
        'isbn',
        'title',
        'category_id',
        'publisher_id',
        'publication_year',
        'pages',
        'language',
        'description',
        'stock_total',
        'stock_available',
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'pages' => 'integer',
        'stock_total' => 'integer',
        'stock_available' => 'integer',
    ];

    /**
     * Get the category of this book
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Get the publisher of this book
     */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class, 'publisher_id');
    }

    /**
     * Get the authors of this book
     */
    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'book_authors', 'book_id', 'author_id');
    }

    /**
     * Get the loan details for this book
     */
    public function loanDetails(): HasMany
    {
        return $this->hasMany(LoanDetail::class, 'book_id');
    }

    /**
     * Get the reservations for this book
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'book_id');
    }
}

