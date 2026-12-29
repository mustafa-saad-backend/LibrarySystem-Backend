<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeePermission extends Model
{
    public const AVAILABLE = [
        'books' => 'can_manage_books',
        'categories' => 'can_manage_categories',
        'orders' => 'can_manage_orders',
    ];

    protected $fillable = [
        'user_id',
        'can_manage_books',
        'can_manage_categories',
        'can_manage_orders',
    ];

    protected function casts(): array
    {
        return [
            'can_manage_books' => 'boolean',
            'can_manage_categories' => 'boolean',
            'can_manage_orders' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
