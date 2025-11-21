<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rent extends Model
{
    //
    protected $fillable = [
        'book_id',
        'user_id',
        'rented_at',
        'status',
        'returned_at'
    ];

    public function book(){
        return $this->belongsTo(books::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
