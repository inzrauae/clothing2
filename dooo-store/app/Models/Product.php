<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'design_no', 'name', 'slug', 'description', 'details', 'image', 'images', 'size_type', 'colours',
        'price', 'price_large', 'compare_price', 'price_from', 'tag',
        'is_signature', 'is_active', 'in_stock', 'sort_order',
    ];

    protected $casts = [
        'colours' => 'array',
        'images' => 'array',
        'price' => 'integer',
        'price_large' => 'integer',
        'compare_price' => 'integer',
        'price_from' => 'boolean',
        'is_signature' => 'boolean',
        'is_active' => 'boolean',
        'in_stock' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderByDesc('id');
    }

    /** Public URL of the product image (bundled image or admin upload). */
    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return self::url($this->image);
    }

    /** Main photo first, then the rest of the gallery (no duplicates). */
    public function galleryUrls(): array
    {
        $paths = array_values(array_unique(array_filter([$this->image, ...($this->images ?? [])])));

        return array_map(fn (string $p) => self::url($p), $paths);
    }

    /** Detail lines ("Fabric: …") as a list. */
    public function detailLines(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->details))));
    }

    private static function url(string $path): string
    {
        return str_starts_with($path, 'http') ? $path : asset($path);
    }

    /** True when the size takes the larger-size price (waist 38"+ or 2XL and up). */
    public static function isLargeSize(?string $size): bool
    {
        if ($size === null || $size === '') {
            return false;
        }
        if (is_numeric($size)) {
            return (int) $size >= (int) config('store.large_from', 38);
        }

        return in_array($size, config('store.large_alpha', []), true);
    }

    /** Sizes offered for this product. */
    public function sizes(): array
    {
        return config('store.sizes.'.$this->size_type, config('store.sizes.alpha'));
    }

    /** Server-side price for a size (mirrors the storefront logic). */
    public function priceFor(?string $size): ?int
    {
        if ($this->price === null) {
            return null;
        }
        if ($this->price_large && self::isLargeSize($size)) {
            return $this->price_large;
        }

        return $this->price;
    }

    /**
     * Category names for the storefront, most general first. A product in a sub-category
     * also counts as being in its main category (Linen Trousers & Short ⇒ Trousers).
     */
    public function categoryNames(): array
    {
        $names = [];
        foreach ($this->categories->sortBy(fn ($c) => [$c->parent_id ? 1 : 0, $c->sort_order]) as $c) {
            if ($c->parent) {
                $names[] = $c->parent->name;
            }
            $names[] = $c->name;
        }

        return array_values(array_unique($names));
    }

    /** Shape used by the storefront JavaScript (window.DOOO.products). */
    public function toStorefront(): array
    {
        return [
            'id' => $this->design_no,
            'name' => $this->name,
            'cats' => $this->categoryNames(),
            'img' => $this->image_url ?? '',
            'imgs' => $this->galleryUrls(),
            'details' => $this->detailLines(),
            'tag' => $this->tag ?: null,
            'price' => $this->price,
            'priceLarge' => $this->price_large,
            'compare' => $this->compare_price,
            'from' => $this->price_from,
            'sizes' => $this->size_type,
            'colours' => $this->colours ?: null,
            'desc' => (string) $this->description,
            'signature' => $this->is_signature,
            'inStock' => $this->in_stock,
        ];
    }
}
