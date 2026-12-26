<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Product;

/** Builds window.DOOO — the data the storefront JavaScript runs on. */
class StoreCatalog
{
    public static function build(): array
    {
        $products = Product::query()->active()->ordered()->with('categories.parent')->get();
        $tree = Category::tree(activeOnly: true);

        return [
            'COLOURS' => config('store.colours'),
            'SIZES' => config('store.sizes'),
            // Menu order: each main category followed by its sub-categories
            'CATS' => $tree->pluck('name')->values()->all(),
            'CAT_TREE' => $tree->whereNull('parent_id')->map(fn (Category $c) => [
                'name' => $c->name,
                'children' => $tree->where('parent_id', $c->id)->pluck('name')->values()->all(),
            ])->values()->all(),
            'CAT_DESC' => $tree->pluck('description', 'name')->all(),
            'products' => $products->map->toStorefront()->values()->all(),
            'settings' => collect(setting_all())->only([
                'store_name', 'tagline', 'whatsapp', 'whatsapp_display', 'phone', 'phone_display', 'email', 'address',
                'company', 'group', 'facebook', 'instagram', 'tiktok', 'youtube', 'announcement',
            ])->all(),
            'routes' => [
                'order' => route('orders.store'),
                'contact' => route('contact.store'),
            ],
        ];
    }
}
