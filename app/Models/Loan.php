<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'loan_date',
        'due_date',
        'return_date',
        'status',
    ];

    // 日付として扱うカラム
    protected $casts = [
        'loan_date'   => 'date',
        'due_date'    => 'date',
        'return_date' => 'date',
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