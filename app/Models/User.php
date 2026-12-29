<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_EMPLOYEE = 'employee';
    public const ROLE_CUSTOMER = 'customer';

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

    protected $hidden = [
        'password',
        'remember_token',
        'admin_slot',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'admin_slot' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            $user->admin_slot = $user->role === self::ROLE_ADMIN ? 1 : null;
        });
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN && (int) $this->admin_slot === 1;
    }

    public function isEmployee(): bool
    {
        return $this->role === self::ROLE_EMPLOYEE;
    }

    public function isStaff(): bool
    {
        return $this->isAdmin() || $this->isEmployee();
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }


    public function hasPermission(string $permission): bool
    {
        if (! $this->is_active || ! $this->isStaff()) {
            return false;
        }

        if ($this->isAdmin()) {
            return true;
        }

        $column = EmployeePermission::AVAILABLE[$permission] ?? null;

        if (! $column) {
            return false;
        }

        return (bool) ($this->employeePermissions?->{$column} ?? false);
    }

    /** @return array<int, string> */
    public function permissionKeys(): array
    {
        if (! $this->isEmployee()) {
            return [];
        }

        $permissions = $this->employeePermissions;
        $keys = [];

        foreach (EmployeePermission::AVAILABLE as $key => $column) {
            if ($permissions?->{$column}) {
                $keys[] = $key;
            }
        }

        return $keys;
    }

    public function employeePermissions(): HasOne
    {
        return $this->hasOne(EmployeePermission::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }


public function aiConversations(): HasMany
{
    return $this->hasMany(AIConversation::class);
}

}
