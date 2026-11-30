<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name_ar',
        'name_en',
        'description'
    ];

    protected $appends = [
        'name'
    ];

    public function books() : HasMany {
        return $this->hasMany(Book::class);
    }

    public function getNameAttribute() : string{
        return app()->getLocale() === 'ar' ? $this->name_ar : $this->name_en;
    }

    public function canBeDelete() : bool {
        return $this->books()->count() === 0;
    }


}
