<?php

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CatalogSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds designs 37 to 47 (shirts, blouses and tops) to a live store without
 * re-running the whole catalogue seeder, so edits made in the admin to the
 * other products are kept. The new designs go after the first trousers.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Category::query()->exists()) {
            return; // fresh install: the catalogue seeder adds these designs
        }

        DB::transaction(function () {
            $designs = CatalogSeeder::shirtsAndBlouses();
            $numbers = array_column($designs, 'design_no');
            $catIds = Category::query()->pluck('id', 'name')->all();

            $after = (int) (Product::query()->where('design_no', '05')->value('sort_order') ?? 0);
            Product::query()->whereNotIn('design_no', $numbers)->where('sort_order', '>', $after)
                ->increment('sort_order', count($designs));

            foreach ($designs as $i => $p) {
                CatalogSeeder::saveProduct($p, $after + $i + 1, $catIds);
            }
        });
    }

    public function down(): void
    {
        // Products may have orders by now, so they are left in place.
    }
};
