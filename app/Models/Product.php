<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Product extends Model
{
    protected $table = 'products';

    protected $primaryKey = 'product_id';

    protected $fillable = [
        'product_name',
        'description',
        'price',
        'stock',
        'status',
        'image',
        'category_id',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            Category::class,
            'category_id',
            'category_id'
        );
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'product_id')
            ->orderByDesc('is_primary')
            ->orderBy('sort_order')
            ->orderBy('image_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'product_id', 'product_id');
    }

    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class, 'product_id', 'product_id');
    }

    public function getGalleryImagesAttribute(): Collection
    {
        $paths = $this->relationLoaded('images')
            ? $this->images->pluck('image_path')
            : $this->images()->pluck('image_path');

        if ($paths->isEmpty() && $this->image) {
            return collect([$this->image]);
        }

        return $paths->unique()->values();
    }

    public function getPrimaryImagePathAttribute(): ?string
    {
        return $this->gallery_images->first() ?? $this->image;
    }
}
