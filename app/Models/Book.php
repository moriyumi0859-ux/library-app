<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'total_count',
        'available_count',
    ];

    protected $casts = [
        'total_count'     => 'integer',
        'available_count' => 'integer',
    ];

    // 貸出との関係（1冊の本は複数の貸出履歴を持つ）
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    // 予約との関係
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}