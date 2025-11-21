<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class books extends Model
{
    //
    protected $fillable = [
        'title',
        'isbn',
        'author_id',
        'category_id',
        'copies',
        'language',
        'description',
        'book_cover',
    ];

    public function author()
    {
        return $this->belongsTo(authors::class);
    }

    public function category()
    {
        return $this->belongsTo(categories::class);
    }

    public function rents()
    {
        return $this->hasMany(Rent::class);
    }

    public function ratings()
    {
        return $this->hasMany(Ratings::class, 'book_id');
    }
}
