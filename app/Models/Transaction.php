<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'order_id',
        'gross_amount',
        'status',
        'snap_token',
        'payment_type',
        'transaction_time',
        'midtrans_response',
    ];

    protected $casts = [
        'gross_amount' => 'decimal:2',
        'transaction_time' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function isPaid(): bool
    {
        return $this->status === 'settlement';
    }
}
