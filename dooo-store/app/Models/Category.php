<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A shop category. Categories can have one level of sub-categories (Trousers › Linen Trousers & Short). */
class Category extends Model
{
    protected $fillable = ['parent_id', 'name', 'slug', 'description', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer', 'parent_id' => 'integer'];

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order')->orderBy('name');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderBy('name');
    }

    public function scopeTopLevel(Builder $q): Builder
    {
        return $q->whereNull('parent_id');
    }

    /** "Trousers › Linen Trousers & Short" for sub-categories, the plain name otherwise. */
    public function getLabelAttribute(): string
    {
        return $this->parent ? $this->parent->name.' › '.$this->name : $this->name;
    }

    /**
     * All categories in menu order: each main category followed by its sub-categories.
     * Pass $activeOnly to drop hidden categories (and the sub-categories of hidden ones).
     */
    public static function tree(bool $activeOnly = false): Collection
    {
        $all = static::query()->with('parent')->ordered()->get();
        $visible = fn (self $c) => ! $activeOnly || $c->is_active;
        $out = new Collection;
        foreach ($all->whereNull('parent_id')->filter($visible) as $top) {
            $out->push($top);
            foreach ($all->where('parent_id', $top->id)->filter($visible) as $child) {
                $out->push($child);
            }
        }
        // Sub-categories whose parent was deleted are listed as main categories
        if (! $activeOnly) {
            foreach ($all->whereNotNull('parent_id')->reject(fn ($c) => $out->contains($c)) as $orphan) {
                $out->push($orphan);
            }
        }

        return $out;
    }
}
