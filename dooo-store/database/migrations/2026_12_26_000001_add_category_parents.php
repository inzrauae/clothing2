<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Sub-categories: a category can sit under a parent (Trousers › Linen Trousers & Short).
 * On a store that already has categories, this also applies the new menu structure:
 *
 *   Trousers
 *     Office & Casual Trousers · Linen Trousers & Short · Denim Trousers & Short · Three Quarter Pants & Short
 *   Frocks & Dresses · Shirts & Blouses · Kurtha & Co-ord Sets
 *
 * Nothing is deleted: renamed categories keep their products, and "Linen" is only hidden.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('id')->constrained('categories')->nullOnDelete();
        });

        // Fresh installs get the structure from CatalogSeeder instead
        if (DB::table('categories')->count() === 0) {
            return;
        }

        DB::transaction(function () {
            $now = now();
            $find = fn (array $names) => DB::table('categories')
                ->where(function ($q) use ($names) {
                    foreach ($names as $n) {
                        $q->orWhereRaw('LOWER(name) = ?', [Str::lower($n)])->orWhere('slug', Str::slug($n));
                    }
                })->first();

            // Find by any of $names (first = the new name), rename it, or create it
            $put = function (array $names, array $values) use ($find, $now) {
                $name = $names[0];
                $row = $find($names);
                $values = ['name' => $name, 'slug' => Str::slug($name), 'updated_at' => $now] + $values;
                if ($row) {
                    if (DB::table('categories')->where('slug', $values['slug'])->where('id', '!=', $row->id)->exists()) {
                        $values['slug'] .= '-'.Str::lower(Str::random(4));
                    }
                    DB::table('categories')->where('id', $row->id)->update($values);

                    return $row->id;
                }

                return DB::table('categories')->insertGetId($values + ['created_at' => $now]);
            };

            $trousers = $put(['Trousers'], ['parent_id' => null, 'sort_order' => 1, 'is_active' => true]);
            $put(['Office & Casual Trousers'], ['parent_id' => $trousers, 'sort_order' => 1, 'is_active' => true]);
            $linenTrousers = $put(['Linen Trousers & Short'], [
                'parent_id' => $trousers, 'sort_order' => 2, 'is_active' => true,
                'description' => 'Breathable imported linen trousers and shorts, light and effortlessly elegant for warm days.',
            ]);
            $put(['Denim Trousers & Short'], [
                'parent_id' => $trousers, 'sort_order' => 3, 'is_active' => true,
                'description' => 'Everyday denim trousers and shorts with a flattering, comfortable fit.',
            ]);
            $put(['Three Quarter Pants & Short', 'Three Quarter & Shorts'], [
                'parent_id' => $trousers, 'sort_order' => 4, 'is_active' => true,
                'description' => 'Three-quarter pants and casual shorts, cut for warm days and easy weekends.',
            ]);
            $put(['Frocks & Dresses'], ['parent_id' => null, 'sort_order' => 2, 'is_active' => true]);
            $put(['Shirts & Blouses', 'Shirts, Blouses & Tops'], [
                'parent_id' => null, 'sort_order' => 3, 'is_active' => true,
                'description' => 'Versatile shirts and blouses that pair perfectly with your favourite dooo trousers.',
            ]);
            $put(['Kurtha & Co-ord Sets'], ['parent_id' => null, 'sort_order' => 4, 'is_active' => true]);

            // Linen trousers move into their own sub-category; "Linen" itself is hidden, not deleted
            $linen = $find(['Linen']);
            if ($linen) {
                $ids = DB::table('category_product as a')
                    ->join('category_product as b', 'a.product_id', '=', 'b.product_id')
                    ->where('a.category_id', $linen->id)->where('b.category_id', $trousers)
                    ->pluck('a.product_id');
                foreach ($ids as $pid) {
                    DB::table('category_product')->insertOrIgnore(['category_id' => $linenTrousers, 'product_id' => $pid]);
                }
                DB::table('categories')->where('id', $linen->id)->update(['is_active' => false, 'parent_id' => null, 'sort_order' => 90, 'updated_at' => $now]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropConstrainedForeignId('parent_id');
        });
    }
};
