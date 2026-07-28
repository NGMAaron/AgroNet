<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['store_id', 'category_id', 'name', 'slug', 'short_description', 'description', 'price', 'old_price', 'unit', 'stock', 'region_of_origin', 'rating', 'is_featured', 'is_active'];

    protected function casts(): array
    {
        return ['price' => 'decimal:2', 'old_price' => 'decimal:2', 'rating' => 'decimal:2', 'is_featured' => 'boolean', 'is_active' => 'boolean'];
    }

    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function store(): BelongsTo { return $this->belongsTo(Store::class); }
    public function scopeActive(Builder $query): Builder { return $query->where('is_active', true); }
}
