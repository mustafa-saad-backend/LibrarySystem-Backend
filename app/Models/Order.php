<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_SENT = 'sent';

    public const STATUS_RECEIVED = 'received';

    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PAID = 'paid';

    protected $fillable = [
        'user_id',
        'status',
        'payment_status',
        'location',
        'payment_info',
        'total_price',
    ];


   protected function casts(): array
    {
        return [
            'total_price' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class, 'order_items')
            ->withPivot(['book_title', 'price', 'return_date'])
            ->withTimestamps();
    }

    public static function statuses() : array{
        return [self::STATUS_PENDING,self::STATUS_SENT,self::STATUS_RECEIVED];
    }

    public function isPending() : bool{
        return $this->status === self::STATUS_PENDING ;
    }

    public function isSent() : bool {
        return $this->status === self::STATUS_SENT ;
    }

    public function isReceived() : bool{
        return $this->status === self::STATUS_RECEIVED ;
    }

    public function isPaid() : bool {
        return $this->payment_status === self::PAYMENT_PAID;
    }


    public function canBeMarkedAsSent() : bool{
        return $this->isPending() ;
    }

    public function canBeMarkedAsReceived() : bool {
        return $this->isSent() ;
    }


}
