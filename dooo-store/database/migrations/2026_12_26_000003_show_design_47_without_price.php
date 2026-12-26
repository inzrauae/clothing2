<?php

use App\Models\Product;
use Illuminate\Database\Migrations\Migration;

/**
 * Design 47 was first added hidden with a placeholder price. Show it now
 * with no price ("price on request"), unless it was already edited in the admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        Product::query()
            ->where('design_no', '47')
            ->where('is_active', false)
            ->where('price', 1990)
            ->update(['price' => null, 'price_large' => null, 'is_active' => true]);
    }

    public function down(): void
    {
        //
    }
};
