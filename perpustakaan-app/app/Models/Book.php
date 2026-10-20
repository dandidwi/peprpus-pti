<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'category_id', 'title', 'author', 'publisher',
        'isbn', 'year', 'description', 'cover_image',
        'stock_total', 'stock_available',
    ];

    protected $casts = [
        'id' => 'integer',
        'category_id' => 'integer',
        'stock_total' => 'integer',
        'stock_available' => 'integer',
        'year' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function isAvailable(): bool
    {
        return $this->stock_available > 0;
    }
}