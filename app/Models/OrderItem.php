<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'book_id',
        'book_title',
        'return_date',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'return_date' => 'date',
            'price' => 'decimal:2',
        ];
    }

    public function order () : BelongsTo {
        return $this->belongsTo(Order::class);
    }

    public function book() : BelongsTo {
        return $this->belongsTo(Book::class) ;
    }

     public function daysLeft(): int
    {
        return (int) now()->startOfDay()->diffInDays($this->return_date, false);
    }
}
