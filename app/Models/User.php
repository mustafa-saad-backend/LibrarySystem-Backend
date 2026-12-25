<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
     use HasFactory, Notifiable,HasApiTokens;


    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */

    public const ROLE_ADMIN = 'admin';
    public const ROLE_CUSTOMER = 'customer' ;
    protected $fillable = [
        'name',
        'phone',
        'email',
        'password',
        'role',
        'locale',
        'is_active',
        'fcm_token'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin() : bool {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isCustomer() : bool {
        return $this->role === self::ROLE_CUSTOMER;
    }

    public function orders() : HasMany{
        return $this->hasMany(Order::class);
    }

    public function favorites() : HasMany{
        return $this->hasMany(Favorite::class);
    }

    public function favoriteBooks() : BelongsToMany{
        return $this->belongsToMany(Book::class,'favorites')->withTimestamps();
    }


}
