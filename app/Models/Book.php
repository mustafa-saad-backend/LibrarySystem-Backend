<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;


class Book extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'author',
        'description',
        'price',
        'quantity',
        'image',
        'rating',

    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quantity' => 'integer'
        ];
    }

    public function category() : BelongsTo{
        return $this->belongsTo(Category::class);
    }

    public function orderItem() : HasMany {
        return $this->hasMany(OrderItem::class);
    }

    public function order() : BelongsToMany {

    return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot(['book_title', 'price', 'return_date'])
            ->withTimestamps();
    }

     public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites')->withTimestamps();
    }

    public function isAvailable() : bool {
        return $this->quantity > 0 ;
    }

    public function scopeAvailable(Builder $query) : Builder {
        return $query->where('quantity','>',0) ;
    }

    public function scopeSearch(Builder $query,?string $term) : Builder{
        if(empty($term)){
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title','like',"%{$term}%")
            ->orWhere('author','like',"%{$term}%")
            ->orWhereHas('category',function (Builder $cq) use($term) {
                $cq->where('name_ar','like',"%{$term}%")
                ->orWhere('name_en','like',"%{$term}%");
            });
        });
    }

    public function scopeInCategory(Builder $query,?int $categoryId) :Builder {
        if(empty($categoryId)){
            return $query;
        }

        return $query->where('category_id',$categoryId);
    }

}
