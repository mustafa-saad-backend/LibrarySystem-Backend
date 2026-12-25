<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpCode extends Model
{
    protected $fillable = ['email', 'code', 'payload', 'expires_at'];

    protected $casts = [
        'payload'    => 'array',
        'expires_at' => 'datetime',
    ];
}
