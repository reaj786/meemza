<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'discount_price',
        'image',
        'images',
        'stock_quantity',
        'is_featured',
        'is_flash_sale',
        'is_free_delivery',
        'is_active',
        'sku',
        'view_count',
    ];

    protected $casts = [
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_flash_sale' => 'boolean',
        'is_free_delivery' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getDiscountPercentAttribute()
    {
        if ($this->discount_price && $this->price > 0) {
            return round((($this->price - $this->discount_price) / $this->price) * 100);
        }
        return 0;
    }

    public function getCurrentPriceAttribute()
    {
        return $this->discount_price ?? $this->price;
    }
}