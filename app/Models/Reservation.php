<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'reserved_at',
        'status',
    ];

    protected $casts = [
        'reserved_at' => 'datetime',
    ];

    // どの本か
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // どの利用者か
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}