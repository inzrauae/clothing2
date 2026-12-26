<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Loads the dooo catalogue (categories and the real design range, with photo
 * galleries in public/images/products/dfNN) and the default settings.
 * Safe to run more than once: existing records are updated, not duplicated.
 */
class CatalogSeeder extends Seeder
{
    /** Demo designs from the first catalogue that are no longer sold (37 and 38 are reused by real designs). */
    private const RETIRED_DESIGNS = ['21', '22'];

    /** Demo categories from the first catalogue, replaced by the ones below. */
    private const RETIRED_CATEGORIES = ['frocks', 'sets', 'tops'];

    /** Earlier category slugs => their current names (products are kept). */
    private const RENAMED_CATEGORIES = [
        'three-quarter-shorts' => 'Three Quarter Pants & Short',
        'shirts-blouses-tops' => 'Shirts & Blouses',
    ];

    public function run(): void
    {
        foreach (config('store.default_settings') as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }
        Setting::flush();

        // name => [description, shown in the shop, parent category]
        $cats = [
            'Trousers' => ['Tailored to sculpt, made to move. Office, casual, linen, denim and three-quarter trousers in sizes 28 to 46 and M to 3XL.', true, null],
            'Office & Casual Trousers' => ['Bootcut, pencil-cut, wide-leg and palazzo pants in premium cotton-spandex, for the office and every day.', true, 'Trousers'],
            'Linen Trousers & Short' => ['Breathable imported linen trousers and shorts, light and effortlessly elegant for warm days.', true, 'Trousers'],
            'Denim Trousers & Short' => ['Everyday denim trousers and shorts with a flattering, comfortable fit.', true, 'Trousers'],
            'Three Quarter Pants & Short' => ['Three-quarter pants and casual shorts, cut for warm days and easy weekends.', true, 'Trousers'],
            'Frocks & Dresses' => ['Easy elegance for every day, from 100% linen shirt frocks to casual checks.', true, null],
            'Shirts & Blouses' => ['Versatile shirts and blouses that pair perfectly with your favourite dooo trousers.', true, null],
            'Kurtha & Co-ord Sets' => ['Coordinated kurtha, waistcoat and linen sets. One easy choice, beautifully put together.', true, null],
            // Hidden from the menus; kept so "linen" still finds linen frocks and sets
            'Linen' => ['Breathable, light and effortlessly elegant. Imported 100% linen frocks, pants and sets.', false, null],
        ];

        Category::query()->whereIn('slug', self::RETIRED_CATEGORIES)->delete();
        Product::query()->whereIn('design_no', self::RETIRED_DESIGNS)->delete();
        foreach (self::RENAMED_CATEGORIES as $oldSlug => $newName) {
            if (! Category::query()->where('slug', Str::slug($newName))->exists()) {
                Category::query()->where('slug', $oldSlug)->update(['name' => $newName, 'slug' => Str::slug($newName)]);
            }
        }

        $catIds = [];
        $order = [];
        foreach ($cats as $name => [$desc, $active, $parent]) {
            $order[$parent] = ($order[$parent] ?? 0) + 1;
            $catIds[$name] = Category::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name, 'description' => $desc, 'is_active' => $active,
                    'parent_id' => $parent ? $catIds[$parent] : null,
                    'sort_order' => $name === 'Linen' ? 90 : $order[$parent],
                ]
            )->id;
        }

        $trouserColours = ['Black', 'Navy', 'Honey Beige', 'Dark Brown', 'Grey', 'Dark Burgundy', 'Olive Green'];

        $products = [
            [
                'design_no' => '02', 'name' => 'Bootcut Formal Office Trouser',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist', 'price' => 1840, 'price_large' => 2040,
                'colours' => $trouserColours, 'tag' => 'Bestseller', 'is_signature' => true,
                'description' => 'Upgrade your wardrobe with the DOOO Bootcut Formal Office Trouser, designed to bring together timeless elegance, a flattering silhouette and everyday comfort.

Featuring a stylish bootcut leg design and practical slant pockets, this trouser is a perfect choice for office wear, professional occasions and smart casual outfits.',
                'details' => ['Style: Bootcut Formal Office Trouser', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Comfortable Bootcut Fit', 'Pockets: Functional Slant Pockets', 'Stretch: Moderate Stretch for added flexibility'],
                'images' => ['images/products/df02/01.webp', 'images/products/df02/02.webp', 'images/products/df02/03.webp', 'images/products/df02/04.webp', 'images/products/df02/05.webp', 'images/products/df02/06.webp', 'images/products/df02/07.webp', 'images/products/df02/08.webp', 'images/products/df02/09.webp', 'images/products/df02/10.webp'],
            ],
            [
                'design_no' => '03', 'name' => 'High Waist Formal Office Pant with Side Pockets',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist40', 'price' => 1840, 'price_large' => 2040,
                'colours' => $trouserColours, 'tag' => 'Office', 'is_signature' => true,
                'description' => 'Upgrade your wardrobe with the DOOO High Waist Formal Office Pant, designed to bring together timeless elegance, a flattering silhouette and everyday comfort.

Featuring a stylish high-waist design and practical side pockets, this pant is a perfect choice for office wear, professional occasions and smart casual outfits.',
                'details' => ['Style: High Waist Formal Office Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Comfortable, Figure-Flattering Fit', 'Pockets: Functional Side Pockets', 'Stretch: Moderate Stretch for added flexibility'],
                'images' => ['images/products/df03/01.webp', 'images/products/df03/02.webp', 'images/products/df03/03.webp', 'images/products/df03/04.webp', 'images/products/df03/05.webp', 'images/products/df03/06.webp', 'images/products/df03/07.webp', 'images/products/df03/08.webp', 'images/products/df03/09.webp', 'images/products/df03/10.webp', 'images/products/df03/11.webp'],
            ],
            [
                'design_no' => '04', 'name' => 'High Waist Bootcut Pin Tuck Detail Formal Pant',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist40', 'price' => 1840, 'price_large' => 2040,
                'colours' => $trouserColours, 'tag' => 'Tailored', 'is_signature' => true,
                'description' => 'Upgrade your wardrobe with the DOOO High Waist Bootcut Formal Pant, designed to combine timeless elegance, a flattering high-waist silhouette and everyday comfort.

Featuring a stylish bootcut leg design with elegant front pin tuck details, this trouser creates a sophisticated and flattering look. Perfect for office wear, professional occasions and smart casual outfits.',
                'details' => ['Style: High Waist Bootcut Pin Tuck Detail Formal Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Comfortable High Waist Bootcut Fit', 'Detail: Elegant Front Pin Tuck Details', 'Stretch: Moderate Stretch for added flexibility'],
                'images' => ['images/products/df04/01.webp', 'images/products/df04/02.webp', 'images/products/df04/03.webp', 'images/products/df04/04.webp', 'images/products/df04/05.webp', 'images/products/df04/06.webp', 'images/products/df04/07.webp', 'images/products/df04/08.webp', 'images/products/df04/09.webp', 'images/products/df04/10.webp'],
            ],
            [
                'design_no' => '05', 'name' => 'High Waist Wide Leg Pant with Slant Pockets',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist', 'price' => 1840, 'price_large' => 2040,
                'colours' => $trouserColours, 'tag' => 'Signature', 'is_signature' => true,
                'description' => 'High Waist Wide Leg Pant with Slant Pockets

Upgrade your everyday wardrobe with our elegant High Waist Wide Leg Pant. Designed with a flattering high-waist fit and stylish wide-leg silhouette, this pant offers a perfect combination of comfort, flexibility, and sophistication.

Made from premium imported European-quality TTR Plain Structure Cotton & Spandex fabric, it is ideal for both casual and office wear.',
                'details' => ['Style: High Waist Wide Leg Pant', 'Fabric: Imported European-quality TTR Plain Structure Cotton & Spandex', 'Fit: High Waist with Wide Leg Design', 'Pockets: Slant Pockets', 'Stretch: Moderate Stretch – provides flexibility and everyday comfort without being extremely stretchy'],
                'images' => ['images/products/df05/01.webp', 'images/products/df05/02.webp', 'images/products/df05/03.webp', 'images/products/df05/04.webp', 'images/products/df05/05.webp', 'images/products/df05/06.webp', 'images/products/df05/07.webp', 'images/products/df05/08.webp', 'images/products/df05/09.webp', 'images/products/df05/10.webp'],
            ],
            [
                'design_no' => '43', 'name' => 'Tie-Front Waistcoat with Wide Leg Pants',
                'cats' => ['Kurtha & Co-ord Sets'],
                'size_type' => 'waist40', 'price' => 3790, 'price_large' => 3990,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your wardrobe with our elegant Waistcoat with Wide Leg Pants set. Designed to create a sophisticated and stylish look, this matching outfit is perfect for both formal occasions and smart casual wear.

Featuring a stylish sleeveless waistcoat with a V-neckline and front button details, paired with elegant wide-leg pants, this coordinated set brings together modern fashion and everyday comfort.',
                'details' => ['Style: Waistcoat & Wide Leg Pants Set', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Waistcoat Design: Sleeveless V-Neck Waistcoat with Front Button Details', 'Pants Design: Wide Leg Fit', 'Waistcoat Sizes: M / L / XL / 2XL / 3XL', 'Pant Sizes: 28" – 40"', 'Stretch: Moderate Stretch – provides flexibility for everyday comfort'],
                'images' => ['images/products/df43/01.webp', 'images/products/df43/02.webp', 'images/products/df43/03.webp', 'images/products/df43/04.webp', 'images/products/df43/05.webp', 'images/products/df43/06.webp'],
            ],
            [
                'design_no' => '36', 'name' => 'Super Linen Top with Wide Leg Pants',
                'cats' => ['Kurtha & Co-ord Sets', 'Linen'],
                'size_type' => 'alpha', 'price' => 2990, 'price_large' => 3390,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your everyday wardrobe with our elegant Super Linen Top with Wide Leg Pants set. Designed to give you a relaxed yet stylish look, this matching outfit is perfect for casual outings, office wear, and everyday occasions.

Made from imported 100% linen material, both the top and pants offer a beautiful coordinated look with a comfortable, effortless style.',
                'details' => ['Style: Matching Linen Top & Wide Leg Pants Set', 'Fabric: Imported 100% Linen Material', 'Top: Elegant sleeveless linen top', 'Bottom: White wide leg linen pants', 'Colour: White Top with Red Pants'],
                'images' => ['images/products/df36/01.webp', 'images/products/df36/02.webp', 'images/products/df36/03.webp', 'images/products/df36/04.webp', 'images/products/df36/05.webp', 'images/products/df36/06.webp', 'images/products/df36/07.webp', 'images/products/df36/08.webp', 'images/products/df36/09.webp', 'images/products/df36/10.webp'],
            ],
            [
                'design_no' => '35', 'name' => 'Sleeveless Modern Linen Frock',
                'cats' => ['Frocks & Dresses', 'Linen'],
                'size_type' => 'alpha', 'price' => 1890, 'price_large' => 2090,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Discover effortless elegance with our Sleeveless Modern Linen Frock, designed to give you a graceful and sophisticated look. Made from imported 100% linen material, this frock combines natural comfort with a stylish modern design.

Featuring a beautiful sleeveless design, elegant shoulder button details and a stylish front button panel with a side slit, this frock is perfect for casual outings and everyday wear.',
                'details' => ['Style: Sleeveless Modern Linen Frock', 'Fabric: Imported 100% Linen Material', 'Design Details: Sleeveless design, round neckline, decorative shoulder buttons, front side button details and elegant side slit', 'Fit: Flared A-line silhouette', 'Colours: Multiple colour options, see the colour card in the photos'],
                'images' => ['images/products/df35/01.webp', 'images/products/df35/02.webp', 'images/products/df35/03.webp', 'images/products/df35/04.webp', 'images/products/df35/05.webp', 'images/products/df35/06.webp', 'images/products/df35/07.webp', 'images/products/df35/08.webp', 'images/products/df35/09.webp', 'images/products/df35/10.webp'],
            ],
            [
                'design_no' => '34', 'name' => 'Super Cutlon Kurtha Top with Wide Leg Pants',
                'cats' => ['Kurtha & Co-ord Sets'],
                'size_type' => 'alpha4', 'price' => 4890, 'price_large' => 4990,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Discover timeless elegance with our Super Cutlon Kurtha Top and Wide Leg Pants set. Designed with beautiful embroidered-style patterns, elegant sleeve details and a flattering silhouette, this outfit brings together comfort and sophistication.

The kurtha top features a stylish collar, front button details and beautifully designed flared sleeves. Paired with matching wide leg pants, it creates a graceful and elegant look for casual outings and special occasions.',
                'details' => ['Style: Super Cutlon Kurtha Top with Wide Leg Pants', 'Kurtha Top Fabric: Imported 100% Cotton Super Cutlon Material', 'Pant Fabric: Imported 100% Cotton Slab Linen Fabric', 'Design Details: Collared neckline, front button details, decorative patterned fabric, detailed flared sleeves and matching wide leg pants', 'Colour: White', 'Kurtha top only: Rs. 3,990 (M–XL) · Rs. 4,190 (2XL–4XL)'],
                'images' => ['images/products/df34/01.webp', 'images/products/df34/02.webp', 'images/products/df34/03.webp', 'images/products/df34/04.webp', 'images/products/df34/05.webp', 'images/products/df34/06.webp', 'images/products/df34/07.webp', 'images/products/df34/08.webp', 'images/products/df34/09.webp'],
            ],
            [
                'design_no' => '33', 'name' => 'Waistcoat with Wide Leg Pants',
                'cats' => ['Kurtha & Co-ord Sets'],
                'size_type' => 'waist40', 'price' => 3790, 'price_large' => 3990,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your wardrobe with our elegant Waistcoat with Wide Leg Pants set. Designed to create a sophisticated and stylish look, this matching outfit is perfect for both formal occasions and smart casual wear.

Featuring a stylish sleeveless waistcoat with a V-neckline and front button details, paired with elegant wide-leg pants, this coordinated set brings together modern fashion and everyday comfort.',
                'details' => ['Style: Waistcoat & Wide Leg Pants Set', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Waistcoat Design: Sleeveless V-Neck Waistcoat with Front Button Details', 'Pants Design: Wide Leg Fit', 'Waistcoat Sizes: M / L / XL / 2XL / 3XL', 'Pant Sizes: 28" – 40"', 'Stretch: Moderate Stretch – provides flexibility for everyday comfort'],
                'images' => ['images/products/df33/01.webp', 'images/products/df33/02.webp', 'images/products/df33/03.webp', 'images/products/df33/04.webp', 'images/products/df33/05.webp', 'images/products/df33/06.webp', 'images/products/df33/07.webp', 'images/products/df33/08.webp', 'images/products/df33/09.webp', 'images/products/df33/10.webp'],
            ],
            [
                'design_no' => '32', 'name' => 'Linen Casual Pant',
                'cats' => ['Trousers', 'Linen Trousers & Short', 'Linen'],
                'size_type' => 'alpha', 'price' => 1690, 'price_large' => 1890,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Enjoy effortless comfort and timeless style with our Linen Casual Pant. Made from imported 100% linen material, this pant is a perfect choice for relaxed everyday wear while maintaining a stylish and elegant look.

Featuring a comfortable elastic waistband with an adjustable drawstring, practical side pockets and a relaxed wide-leg design, it brings together comfort and casual elegance.',
                'details' => ['Style: Casual Linen Pant', 'Fabric: Imported 100% Linen Material', 'Fit: Relaxed Wide-Leg Fit', 'Waistband: Elastic Waistband with Adjustable Drawstring', 'Pockets: Side Pockets', 'Colours: Multiple colour options, see the colour card in the photos'],
                'images' => ['images/products/df32/01.webp', 'images/products/df32/02.webp', 'images/products/df32/03.webp', 'images/products/df32/04.webp', 'images/products/df32/05.webp', 'images/products/df32/06.webp', 'images/products/df32/07.webp', 'images/products/df32/08.webp', 'images/products/df32/09.webp'],
            ],
            [
                'design_no' => '31', 'name' => 'Linen Long Kurtha Top with Wide Leg Pants',
                'cats' => ['Kurtha & Co-ord Sets', 'Linen'],
                'size_type' => 'alpha', 'price' => 3990, 'price_large' => 4290,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Experience effortless elegance with our Linen Long Kurtha Top with Wide Leg Pants from DOOO. Designed with a timeless silhouette, this matching two-piece outfit offers a graceful and comfortable look for everyday wear and special occasions.

Crafted from imported 100% linen material, both the long kurtha top and wide leg pants bring together natural elegance, relaxed comfort, and sophisticated style.',
                'details' => ['Style: Long Kurtha Top with Wide Leg Pants', 'Fabric: Imported 100% Linen Material', 'Top Design: Elegant long kurtha with collar detail and ¾ sleeves', 'Pant Style: Wide Leg Pants', 'Fit: Relaxed and comfortable fit', 'Colours: Multiple colour options, see the colour card in the photos'],
                'images' => ['images/products/df31/01.webp', 'images/products/df31/02.webp', 'images/products/df31/03.webp', 'images/products/df31/04.webp', 'images/products/df31/05.webp', 'images/products/df31/06.webp', 'images/products/df31/07.webp', 'images/products/df31/08.webp', 'images/products/df31/09.webp', 'images/products/df31/10.webp'],
            ],
            [
                'design_no' => '30', 'name' => 'Linen Shirt Blouse with Wide Leg Linen Pant',
                'cats' => ['Kurtha & Co-ord Sets', 'Linen'],
                'size_type' => 'alpha', 'price' => 3390, 'price_large' => 3590,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Discover effortless elegance with our Linen Shirt Blouse with Wide Leg Linen Pant – a stylish two-piece outfit designed to bring comfort and sophistication to your everyday wardrobe.

Made from imported 100% linen material, this matching set offers a relaxed and elegant look. The button-front shirt blouse with a classic collar and the wide-leg pants with an elasticated drawstring waist create a perfect combination of style and comfort.',
                'details' => ['Style: Two-Piece Linen Shirt Blouse & Wide Leg Pant Set', 'Fabric: Imported 100% Linen Material', 'Top: Long-sleeve shirt blouse with front buttons, classic collar and roll-up sleeve details', 'Pant: Wide-leg linen pant with elasticated waistband and adjustable drawstring', 'Pockets: Side pockets and back pockets', 'Fit: Relaxed and comfortable fit', 'Colours: Multiple colour options, see the colour card in the photos'],
                'images' => ['images/products/df30/01.webp', 'images/products/df30/02.webp', 'images/products/df30/03.webp', 'images/products/df30/04.webp', 'images/products/df30/05.webp', 'images/products/df30/06.webp', 'images/products/df30/07.webp', 'images/products/df30/08.webp', 'images/products/df30/09.webp', 'images/products/df30/10.webp'],
            ],
            [
                'design_no' => '29', 'name' => 'Blue & Red Check Casual Frock',
                'cats' => ['Frocks & Dresses'],
                'size_type' => 'alpha', 'price' => 1990, 'price_large' => 2190,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Add a touch of timeless elegance to your casual wardrobe with our Blue & Red Check Casual Frock. Designed with a beautiful check pattern, this frock offers a stylish and comfortable look for your everyday outings.

Featuring a sleeveless square neckline, front button details, a matching waist belt and practical side pockets, this design combines classic style with everyday functionality.',
                'details' => ['Style: Casual Check Frock', 'Fabric: Imported Cotton Blend Fabric', 'Design: Blue & Red Check Pattern', 'Neckline: Square Neck', 'Sleeves: Sleeveless', 'Front Detail: Full-length button details', 'Waist Detail: Matching adjustable-style belt', 'Pockets: Side Pockets', 'Colour: Blue & Red Check'],
                'images' => ['images/products/df29/01.webp', 'images/products/df29/02.webp', 'images/products/df29/03.webp', 'images/products/df29/04.webp', 'images/products/df29/05.webp', 'images/products/df29/06.webp', 'images/products/df29/07.webp', 'images/products/df29/08.webp', 'images/products/df29/09.webp'],
            ],
            [
                'design_no' => '28', 'name' => 'Casual Linen Frock with Puff Sleeves',
                'cats' => ['Frocks & Dresses', 'Linen'],
                'size_type' => 'alpha', 'price' => 1790, 'price_large' => 1990,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Enjoy effortless elegance and everyday comfort with our Casual Linen Frock. Designed with a beautiful round neckline, short puff sleeves and a relaxed A-line silhouette, this frock adds a stylish touch to your casual wardrobe.

Featuring a front pocket design with button details, this frock combines simplicity and elegance, making it a lovely choice for everyday outings and casual occasions.',
                'details' => ['Style: Casual Linen Frock', 'Fabric: Imported 100% Linen Material', 'Neckline: Round Neck', 'Sleeves: Short Puff Sleeves', 'Design: Front button-detail pockets', 'Fit: Comfortable A-line fit', 'Colours: Multiple colour options, see the colour card in the photos'],
                'images' => ['images/products/df28/01.webp', 'images/products/df28/02.webp', 'images/products/df28/03.webp', 'images/products/df28/04.webp', 'images/products/df28/05.webp', 'images/products/df28/06.webp', 'images/products/df28/07.webp', 'images/products/df28/08.webp', 'images/products/df28/09.webp', 'images/products/df28/10.webp'],
            ],
            [
                'design_no' => '27', 'name' => 'Ladies Executive Overcoat',
                'cats' => ['Kurtha & Co-ord Sets'],
                'size_type' => 'alpha', 'price' => 1490, 'price_large' => 1690,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Add a touch of elegance and sophistication to your everyday wardrobe with our Ladies Executive Overcoat. Designed with a stylish open-front look and three-quarter sleeves, this overcoat is perfect for creating a smart and polished appearance.

Made from premium imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric, it offers a comfortable fit with moderate stretch, making it a great choice for both office wear and casual occasions.',
                'details' => ['Style: Ladies Executive Overcoat', 'Design: Elegant open-front design', 'Sleeves: Three-quarter sleeves', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Comfortable and stylish fit'],
                'images' => ['images/products/df27/01.webp', 'images/products/df27/02.webp', 'images/products/df27/03.webp', 'images/products/df27/04.webp', 'images/products/df27/05.webp', 'images/products/df27/06.webp', 'images/products/df27/07.webp'],
            ],
            [
                'design_no' => '26', 'name' => 'Linen Crop Top with Wide Leg Pants',
                'cats' => ['Kurtha & Co-ord Sets', 'Linen'],
                'size_type' => 'alpha', 'price' => 2590, 'price_large' => 2790,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Enjoy effortless elegance with our beautifully designed Linen Crop Top with Wide Leg Pants set. Made from imported 100% linen material, this matching outfit offers a relaxed and comfortable look, perfect for casual outings and everyday wear.

Featuring a stylish sleeveless crop top with a round neckline and a matching wide-leg pant, this coordinated set brings together simplicity, comfort and timeless style.',
                'details' => ['Style: Two-Piece Linen Crop Top & Pants Set', 'Top: Sleeveless crop top with round neckline and back zipper', 'Pant: Wide-leg pant with elasticated waist', 'Fabric: Imported 100% Linen Material', 'Fit: Relaxed and comfortable fit', 'Pockets: Side pockets', 'Colours: Multiple colour options, see the colour card in the photos'],
                'images' => ['images/products/df26/01.webp', 'images/products/df26/02.webp', 'images/products/df26/03.webp', 'images/products/df26/04.webp', 'images/products/df26/05.webp', 'images/products/df26/06.webp', 'images/products/df26/07.webp', 'images/products/df26/08.webp', 'images/products/df26/09.webp', 'images/products/df26/10.webp'],
            ],
            [
                'design_no' => '25', 'name' => 'Casual Linen Frock with Mandarin Collar',
                'cats' => ['Frocks & Dresses', 'Linen'],
                'size_type' => 'alpha', 'price' => 1790, 'price_large' => 1990,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Enjoy effortless elegance and everyday comfort with our Casual Linen Frock. Designed with a relaxed silhouette and beautiful details, this frock is a perfect choice for both casual outings and everyday wear.

Made from imported 100% linen material, it features a stylish mandarin collar, a front button detail and short sleeves. The side slits add extra comfort and ease of movement, giving you a simple yet elegant look.',
                'details' => ['Style: Casual Linen Frock', 'Fabric: Imported 100% Linen Material', 'Fit: Comfortable, relaxed fit', 'Neckline: Mandarin Collar', 'Sleeves: Short Sleeves', 'Design Details: Front button detail with side slits', 'Colours: Multiple colour options, see the colour card in the photos'],
                'images' => ['images/products/df25/01.webp', 'images/products/df25/02.webp', 'images/products/df25/03.webp', 'images/products/df25/04.webp', 'images/products/df25/05.webp', 'images/products/df25/06.webp', 'images/products/df25/07.webp', 'images/products/df25/08.webp', 'images/products/df25/09.webp', 'images/products/df25/10.webp'],
            ],
            [
                'design_no' => '24', 'name' => 'High Waist Bindless Pant with Pin Tuck Detail',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist40', 'price' => 1840, 'price_large' => 2040,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Enhance your wardrobe with our High Waist Bindless Pant, designed to give you a sleek and elegant look. Featuring a stylish pin tuck detail, this pant is a perfect choice for both office wear and casual occasions.

Crafted from imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric, it offers a comfortable fit with moderate stretch, making it ideal for everyday wear.',
                'details' => ['Style: High Waist Bindless Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: High Waist Bindless & Wide Leg Fit', 'Design: Bindless Waist Design with Elegant Pin Tuck Detail', 'Stretch: Moderate Stretch for Everyday Comfort'],
                'images' => ['images/products/df24/01.webp', 'images/products/df24/02.webp', 'images/products/df24/03.webp', 'images/products/df24/04.webp', 'images/products/df24/05.webp', 'images/products/df24/06.webp', 'images/products/df24/07.webp', 'images/products/df24/08.webp', 'images/products/df24/09.webp'],
            ],
            [
                'design_no' => '23', 'name' => 'Mid Waist Three Quarter Pant with Side Pockets',
                'cats' => ['Trousers', 'Three Quarter Pants & Short'],
                'size_type' => 'waist40', 'price' => 1640, 'price_large' => 1840,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your everyday style with our Mid Waist Three Quarter Pant, designed to offer a flattering fit with effortless comfort. Made from imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric, it combines a smart look with comfortable flexibility.

Featuring a mid-waist design, convenient side pockets, and a stylish three-quarter length, this pant is a perfect choice for both casual and smart everyday wear.',
                'details' => ['Style: Mid Waist Three Quarter Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Comfortable, flattering fit', 'Design: Three-quarter length with mid-waist design', 'Pockets: Convenient side pockets', 'Stretch: Moderate stretch for everyday comfort'],
                'images' => ['images/products/df23/01.webp', 'images/products/df23/02.webp', 'images/products/df23/03.webp', 'images/products/df23/04.webp', 'images/products/df23/05.webp', 'images/products/df23/06.webp', 'images/products/df23/07.webp', 'images/products/df23/08.webp', 'images/products/df23/09.webp', 'images/products/df23/10.webp'],
            ],
            [
                'design_no' => '20', 'name' => 'Casual Linen Frock with Tie-Up Neckline',
                'cats' => ['Frocks & Dresses', 'Linen'],
                'size_type' => 'alpha', 'price' => 1790, 'price_large' => 1990,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Enjoy effortless elegance with our beautifully designed Casual Linen Frock. Made from imported 100% linen material, this frock offers a comfortable and stylish look for your everyday wear.

Featuring a sleeveless design, front button detailing, a stylish tie-up neckline and convenient side pockets, it is a perfect choice for casual outings and relaxed occasions.',
                'details' => ['Style: Casual A-Line Linen Frock', 'Fabric: Imported 100% Linen Material', 'Design: Sleeveless design with front button detailing', 'Neckline: Stylish tie-up neckline', 'Pockets: Convenient side pockets', 'Fit: Comfortable and relaxed fit', 'Colours: Multiple colour options, see the colour card in the photos'],
                'images' => ['images/products/df20/01.webp', 'images/products/df20/02.webp', 'images/products/df20/03.webp', 'images/products/df20/04.webp', 'images/products/df20/05.webp', 'images/products/df20/06.webp', 'images/products/df20/07.webp', 'images/products/df20/08.webp', 'images/products/df20/09.webp', 'images/products/df20/10.webp'],
            ],
            [
                'design_no' => '19', 'name' => 'Sleeveless Linen Frock',
                'cats' => ['Frocks & Dresses', 'Linen'],
                'size_type' => 'alpha', 'price' => 1790, 'price_large' => 1990,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Enjoy effortless elegance with our beautifully designed Sleeveless Linen Frock. Made from imported 100% linen material, this frock offers a comfortable and relaxed fit with a timeless, stylish look.

Featuring a classic shirt collar, front button-down design, sleeveless style, and convenient side pockets, it is a perfect choice for comfortable everyday wear and casual outings.',
                'details' => ['Style: Sleeveless Shirt-Style Linen Frock', 'Fabric: Imported 100% Linen Material', 'Design: Classic shirt collar with front button opening', 'Sleeves: Sleeveless Design', 'Pockets: Convenient side pockets', 'Fit: Comfortable A-line fit', 'Colours: Multiple colour options, see the colour card in the photos'],
                'images' => ['images/products/df19/01.webp', 'images/products/df19/02.webp', 'images/products/df19/03.webp', 'images/products/df19/04.webp', 'images/products/df19/05.webp', 'images/products/df19/06.webp', 'images/products/df19/07.webp', 'images/products/df19/08.webp', 'images/products/df19/09.webp'],
            ],
            [
                'design_no' => '18', 'name' => 'Three Quarter Sleeve Linen Frock',
                'cats' => ['Frocks & Dresses', 'Linen'],
                'size_type' => 'alpha', 'price' => 1790, 'price_large' => 1990,
                'colours' => null, 'tag' => null, 'is_signature' => false,
                'description' => 'Discover effortless elegance with our beautifully designed Three Quarter Sleeve Linen Frock. Made from imported 100% linen material, this frock combines a comfortable fit with a timeless and elegant look.

Featuring a classic shirt collar, front button-down design, three-quarter sleeves with elasticated cuffs, and convenient side pockets, it is perfect for both casual outings and everyday wear.',
                'details' => ['Style: Three Quarter Sleeve Shirt-Style Linen Frock', 'Fabric: Imported 100% Linen Material', 'Design: Classic shirt collar with front button opening', 'Sleeves: Three-quarter sleeves with elasticated cuffs', 'Pockets: Convenient side pockets', 'Fit: Comfortable A-line fit', 'Colours: Multiple colour options, see the colour card in the photos'],
                'images' => ['images/products/df18/01.webp', 'images/products/df18/02.webp', 'images/products/df18/03.webp', 'images/products/df18/04.webp', 'images/products/df18/05.webp', 'images/products/df18/06.webp', 'images/products/df18/07.webp', 'images/products/df18/08.webp', 'images/products/df18/09.webp'],
            ],
            [
                'design_no' => '17', 'name' => 'Mid Waist Ladies Casual Shorts with Slant Pockets',
                'cats' => ['Trousers', 'Three Quarter Pants & Short'],
                'size_type' => 'waist40', 'price' => 1140, 'price_large' => 1340,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your everyday wardrobe with our Mid Waist Ladies Casual Shorts, designed to offer a stylish and comfortable look. With a flattering mid-waist fit and elegant slant pocket details, these shorts are perfect for casual outings and everyday wear.

Made from imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric, they provide a comfortable fit with moderate stretch, allowing flexibility and ease of movement throughout the day.',
                'details' => ['Style: Mid Waist Ladies Casual Shorts', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Comfortable Mid Waist Fit', 'Design: Stylish Slant Pockets with Button Detail', 'Length: Casual Short Length with Turn-Up Hem', 'Stretch: Moderate Stretch for Everyday Comfort'],
                'images' => ['images/products/df17/01.webp', 'images/products/df17/02.webp', 'images/products/df17/03.webp', 'images/products/df17/04.webp', 'images/products/df17/05.webp', 'images/products/df17/06.webp', 'images/products/df17/07.webp', 'images/products/df17/08.webp', 'images/products/df17/09.webp', 'images/products/df17/10.webp'],
            ],
            [
                'design_no' => '16', 'name' => 'High Waist Slant Pocket Three-Quarter Pant with Side Slits',
                'cats' => ['Trousers', 'Three Quarter Pants & Short'],
                'size_type' => 'waist40', 'price' => 1640, 'price_large' => 1840,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your everyday wardrobe with our elegant High Waist Three-Quarter Pants, designed to give you a stylish and comfortable look. The flattering high-waist fit, practical slant pockets, and side slit details create a beautiful combination of elegance and everyday functionality.

Perfect for casual outings, office wear, and everyday styling, this versatile design keeps you looking effortlessly fashionable.',
                'details' => ['Style: High Waist Three-Quarter Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Comfortable, figure-flattering fit', 'Pockets: Functional slant side pockets', 'Design Details: Elegant side slit opening at the hem', 'Length: Three-Quarter Length', 'Stretch: Moderate stretch for everyday comfort'],
                'images' => ['images/products/df16/01.webp', 'images/products/df16/02.webp', 'images/products/df16/03.webp', 'images/products/df16/04.webp', 'images/products/df16/05.webp', 'images/products/df16/06.webp', 'images/products/df16/07.webp', 'images/products/df16/08.webp', 'images/products/df16/09.webp', 'images/products/df16/10.webp', 'images/products/df16/11.webp'],
            ],
            [
                'design_no' => '15', 'name' => 'High Waist Super Wide Leg Pant with Slant Pockets',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist', 'price' => 1940, 'price_large' => 2140,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your wardrobe with our High Waist Super Wide Leg Pant, designed to give you an elegant and sophisticated look. Its stylish wide-leg silhouette creates a graceful appearance while offering comfort and flexibility for everyday wear.

Made from Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric, this pant is perfect for both office wear and casual occasions. The high-waist design and slant pockets add a stylish yet practical touch to your outfit.',
                'details' => ['Style: High Waist Super Wide Leg Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Super Wide Leg Fit', 'Waist: High Waist Design', 'Pockets: Stylish Slant Pockets', 'Stretch: Moderate Stretch'],
                'images' => ['images/products/df15/01.webp', 'images/products/df15/02.webp', 'images/products/df15/03.webp', 'images/products/df15/04.webp', 'images/products/df15/05.webp', 'images/products/df15/06.webp', 'images/products/df15/07.webp', 'images/products/df15/08.webp', 'images/products/df15/09.webp', 'images/products/df15/10.webp'],
            ],
            [
                'design_no' => '14', 'name' => 'High Waist Slant Pocket Office Pant with Side Opening',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist40', 'price' => 1840, 'price_large' => 2040,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your everyday wardrobe with our elegant High Waist Slant Pocket Office Pant. Designed to give you a smart, sophisticated look, this stylish pant is perfect for office wear and casual occasions.

Featuring a flattering high-waist design, practical slant pockets and stylish side openings at the hem, it combines modern fashion with everyday comfort.',
                'details' => ['Style: High Waist Office Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Elegant straight-leg fit with a slightly flared finish', 'Pockets: Functional slant pockets', 'Design Details: Stylish side openings at the bottom hem', 'Stretch: Moderate stretch for everyday comfort'],
                'images' => ['images/products/df14/01.webp', 'images/products/df14/02.webp', 'images/products/df14/03.webp', 'images/products/df14/04.webp', 'images/products/df14/05.webp', 'images/products/df14/06.webp', 'images/products/df14/07.webp', 'images/products/df14/08.webp', 'images/products/df14/09.webp', 'images/products/df14/10.webp'],
            ],
            [
                'design_no' => '13', 'name' => 'Mid Waist Casual Pant with Front & Back Pockets',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist40', 'price' => 2140, 'price_large' => 2340,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your everyday wardrobe with our stylish Mid Waist Casual Pant, designed to offer a perfect balance of comfort and effortless elegance. Its relaxed wide-leg silhouette makes it a versatile choice for casual outings, office wear, and everyday styling.

Featuring practical front and back French-style pockets and a matching-colour Rexine belt, this pant adds a refined touch to your casual look.',
                'details' => ['Style: Mid Waist Casual Wide Leg Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Comfortable Wide Leg Fit', 'Pockets: Front & Back French-Style Pockets', 'Belt: Matching-Colour Rexine Belt Included', 'Stretch: Moderate Stretch for Everyday Comfort'],
                'images' => ['images/products/df13/01.webp', 'images/products/df13/02.webp', 'images/products/df13/03.webp', 'images/products/df13/04.webp', 'images/products/df13/05.webp', 'images/products/df13/06.webp', 'images/products/df13/07.webp', 'images/products/df13/08.webp', 'images/products/df13/09.webp', 'images/products/df13/10.webp', 'images/products/df13/11.webp', 'images/products/df13/12.webp'],
            ],
            [
                'design_no' => '12', 'name' => 'Mid Waist Pencil Cut Office Pant with Side Pockets & Matching Belt',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist', 'price' => 1940, 'price_large' => 2140,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your office and casual wardrobe with our elegant Mid Waist Pencil Cut Office Pant. Designed to give you a smart, polished look, this pant combines a comfortable fit with a stylish matching belt for a sophisticated finish.

Featuring practical side pockets and a flattering pencil-cut silhouette, it is a perfect choice for office wear, formal occasions, and everyday styling.',
                'details' => ['Style: Mid Waist Pencil Cut Office Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Elegant Pencil Cut Fit', 'Pockets: Functional Side Pockets', 'Belt: Matching Fabric Belt with Buckle', 'Stretch: Moderate Stretch for Everyday Comfort'],
                'images' => ['images/products/df12/01.webp', 'images/products/df12/02.webp', 'images/products/df12/03.webp', 'images/products/df12/04.webp', 'images/products/df12/05.webp', 'images/products/df12/06.webp', 'images/products/df12/07.webp', 'images/products/df12/08.webp', 'images/products/df12/09.webp', 'images/products/df12/10.webp'],
            ],
            [
                'design_no' => '11', 'name' => 'High Waist Bootcut Pin Tuck Formal Pant with Closed Side Pockets',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist40', 'price' => 1840, 'price_large' => 2040,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your wardrobe with our elegant High Waist Bootcut Formal Pant, designed to give you a stylish and sophisticated look. The flattering high-waist fit and beautiful bootcut silhouette make it a perfect choice for both office wear and everyday occasions.

Featuring elegant front pin tuck details and closed side pockets, this pant combines a polished formal appearance with everyday comfort and confidence.',
                'details' => ['Style: High Waist Bootcut Formal Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: High Waist with Bootcut Fit', 'Design Details: Elegant Front Pin Tuck Details', 'Pockets: Closed Side Pockets', 'Stretch: Moderate Stretch for Everyday Comfort'],
                'images' => ['images/products/df11/01.webp', 'images/products/df11/02.webp', 'images/products/df11/03.webp', 'images/products/df11/04.webp', 'images/products/df11/05.webp', 'images/products/df11/06.webp', 'images/products/df11/07.webp', 'images/products/df11/08.webp', 'images/products/df11/09.webp', 'images/products/df11/10.webp'],
            ],
            [
                'design_no' => '10', 'name' => 'Boot Cut Side Pocket Pant with Pin Tuck Detail',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist', 'price' => 1840, 'price_large' => 2040,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your wardrobe with our elegant Boot Cut Side Pocket Pant, designed to bring a perfect balance of style, comfort, and sophistication.

Featuring a flattering bootcut silhouette, practical side pockets, and stylish pin tuck detailing, this pant is an ideal choice for both office wear and everyday occasions.',
                'details' => ['Style: Boot Cut Formal Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Elegant Boot Cut Fit', 'Pockets: Convenient Side Pockets', 'Design Details: Stylish Pin Tuck Detail', 'Stretch: Moderate Stretch for Everyday Comfort'],
                'images' => ['images/products/df10/01.webp', 'images/products/df10/02.webp', 'images/products/df10/03.webp', 'images/products/df10/04.webp', 'images/products/df10/05.webp', 'images/products/df10/06.webp', 'images/products/df10/07.webp', 'images/products/df10/08.webp', 'images/products/df10/09.webp', 'images/products/df10/10.webp'],
            ],
            [
                'design_no' => '08', 'name' => 'Box Pleated Back Elastic Trouser with Slant Pockets',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'alpha', 'price' => 1840, 'price_large' => 2040,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your wardrobe with our elegant Box Pleated Back Elastic Trouser, designed to combine a sophisticated look with everyday comfort. Its flattering wide-leg silhouette and stylish front pleat details create a smart and elegant appearance.

Featuring a comfortable back elastic waistband, a stylish double-ring front waist detail and practical slant pockets, this trouser is a perfect choice for both office wear and casual occasions.',
                'details' => ['Style: Box Pleated Formal Trouser', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Elegant Wide-Leg Fit', 'Waistband: Front Waistband with Back Elastic', 'Design Details: Stylish Front Box Pleat Details with Decorative Double-Ring Waist Detail', 'Pockets: Functional Slant Pockets', 'Stretch: Moderate Stretch'],
                'images' => ['images/products/df08/01.webp', 'images/products/df08/02.webp', 'images/products/df08/03.webp', 'images/products/df08/04.webp', 'images/products/df08/05.webp', 'images/products/df08/06.webp', 'images/products/df08/07.webp', 'images/products/df08/08.webp', 'images/products/df08/09.webp'],
            ],
            [
                'design_no' => '07', 'name' => 'Palazzo Fully Elastic Band Casual Pant',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'alpha', 'price' => 1940, 'price_large' => 2140,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Enjoy effortless comfort and elegant style with our Palazzo Fully Elastic Band Casual Pant. Designed with a comfortable elastic waistband and a stylish wide-leg silhouette, this pant is perfect for everyday wear.

Featuring elegant pin tuck details and practical slant pockets, it combines a relaxed fit with a sophisticated look. A versatile addition to your casual wardrobe.',
                'details' => ['Style: Palazzo Casual Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Relaxed Wide-Leg Palazzo Fit', 'Waistband: Fully Elastic Waistband with Adjustable Drawstring', 'Pockets: Functional Slant Pockets', 'Design Details: Elegant Pin Tuck Details', 'Stretch: Moderate Stretch'],
                'images' => ['images/products/df07/01.webp', 'images/products/df07/02.webp', 'images/products/df07/03.webp', 'images/products/df07/04.webp', 'images/products/df07/05.webp', 'images/products/df07/06.webp', 'images/products/df07/07.webp', 'images/products/df07/08.webp', 'images/products/df07/09.webp', 'images/products/df07/10.webp'],
            ],
            [
                'design_no' => '06', 'name' => 'Mid Waist Pencil Cut Pant with Side Pocket Button Details',
                'cats' => ['Trousers', 'Office & Casual Trousers'],
                'size_type' => 'waist', 'price' => 1840, 'price_large' => 2040,
                'colours' => $trouserColours, 'tag' => null, 'is_signature' => false,
                'description' => 'Upgrade your wardrobe with the DOOO Mid Waist Pencil Cut Pant, designed to bring together timeless elegance, a flattering silhouette and everyday comfort.

Featuring a stylish mid-waist pencil-cut design with elegant side pocket button details, this pant is a perfect choice for office wear, professional occasions and smart casual outfits.',
                'details' => ['Style: Mid Waist Pencil Cut Pant', 'Fabric: Imported Europe Quality TTR Plain Structure Cotton & Spandex Fabric', 'Fit: Comfortable Pencil Cut Fit', 'Pockets: Side Pockets with Button Details', 'Stretch: Moderate Stretch for added flexibility'],
                'images' => ['images/products/df06/01.webp', 'images/products/df06/02.webp', 'images/products/df06/03.webp', 'images/products/df06/04.webp', 'images/products/df06/05.webp', 'images/products/df06/06.webp', 'images/products/df06/07.webp', 'images/products/df06/08.webp', 'images/products/df06/09.webp', 'images/products/df06/10.webp'],
            ],
        ];

        // The shirts and blouses range follows the first trouser designs
        array_splice($products, 4, 0, self::shirtsAndBlouses());

        foreach ($products as $order => $p) {
            self::saveProduct($p, $order + 1, $catIds);
        }
    }

    /** Creates or updates one catalogue design and its categories. */
    public static function saveProduct(array $p, int $sortOrder, array $catIds): Product
    {
        $product = Product::query()->updateOrCreate(['design_no' => $p['design_no']], [
            'name' => $p['name'],
            'slug' => Str::slug($p['name'].'-'.$p['design_no']),
            'description' => $p['description'],
            'details' => implode("\n", $p['details']),
            'image' => $p['images'][0],
            'images' => $p['images'],
            'size_type' => $p['size_type'],
            'colours' => $p['colours'],
            'price' => $p['price'],
            'price_large' => $p['price_large'],
            'compare_price' => null,
            'price_from' => false,
            'tag' => $p['tag'],
            'is_signature' => $p['is_signature'],
            'is_active' => $p['is_active'] ?? true,
            'in_stock' => true,
            'sort_order' => $sortOrder,
        ]);
        $product->categories()->sync(array_values(array_filter(array_map(fn ($c) => $catIds[$c] ?? null, $p['cats']))));

        return $product;
    }

    /** Gallery paths images/products/dfNN/01.webp ... for a design. */
    private static function gallery(string $designNo, int $count): array
    {
        return array_map(fn ($i) => sprintf('images/products/df%s/%02d.webp', $designNo, $i), range(1, $count));
    }

    /** Designs 37 to 47: ladies' shirts, blouses and tops (added December 2026). */
    public static function shirtsAndBlouses(): array
    {
        $cardColours = ['Black', 'White', 'Grey', 'Burgundy', 'Navy Blue', 'Brown', 'Olive Green', 'Light Beige'];
        $crush = 'Fabric: Imported Italian Crush Material';
        $sizes = 'Available Sizes: M / L / XL / 2XL / 3XL';
        $card = 'Colours: Multiple colour options, see the colour card in the photos';
        $base = ['cats' => ['Shirts & Blouses'], 'size_type' => 'alpha', 'tag' => null, 'is_signature' => false];

        return [
            [
                'design_no' => '37', 'name' => 'Super Cutlon Floral Shirt Top',
                'price' => 1490, 'price_large' => 1690, 'colours' => ['White'],
                'description' => 'Upgrade your everyday wardrobe with our elegant Super Cutlon Top, designed to bring a perfect blend of comfort and timeless style. Its beautiful floral cutlon pattern and classic shirt collar create a sophisticated look for any occasion.

Made from imported 100% Cotton Super Cutlon Material, this top features a stylish button-front design, short sleeves and a flattering silhouette. A perfect choice to pair with jeans, trousers or casual bottoms.',
                'details' => ['Style: Super Cutlon Top', 'Fabric: Imported 100% Cotton Super Cutlon Material', 'Design: Elegant floral pattern', 'Neckline: Classic Shirt Collar', 'Sleeves: Short Sleeves', 'Front Design: Button Detail', 'Colour: White', $sizes],
                'images' => self::gallery('37', 4),
            ] + $base,
            [
                'design_no' => '38', 'name' => 'Two-Tone Linen Shirt Top',
                'cats' => ['Shirts & Blouses', 'Linen'],
                'price' => 1290, 'price_large' => 1490, 'colours' => null,
                'description' => 'Add a touch of modern elegance to your everyday wardrobe with our stylish Linen Top. Designed with a unique two-tone black and white colour combination, this top offers a smart and fashionable look for both casual and semi-formal occasions.

Made from imported 100% Linen Material, it features a classic shirt collar, front button detailing and a practical chest pocket. The contrasting colour design adds a distinctive touch, making it a versatile addition to your wardrobe.',
                'details' => ['Style: Linen Top', 'Fabric: Imported 100% Linen Material', 'Design: Two-Tone Colour Block Design', 'Neckline: Classic Shirt Collar', 'Sleeves: Short Sleeves', 'Front Design: Button-Down Front', 'Pocket: One Front Chest Pocket', 'Colours: Black & White', $sizes],
                'images' => self::gallery('38', 4),
            ] + $base,
            [
                'design_no' => '39', 'name' => 'Linen Long Sleeve Shirt Blouse',
                'cats' => ['Shirts & Blouses', 'Linen'],
                'price' => 1690, 'price_large' => 1890, 'colours' => null,
                'description' => 'Add a touch of timeless elegance to your wardrobe with our Linen Long Sleeve Shirt Blouse. Designed with a classic shirt collar, button-down front and elegant long sleeves, this blouse offers a sophisticated look for both office wear and casual occasions.

Made from imported 100% linen material, it combines natural comfort with a stylish, refined appearance. A versatile wardrobe essential that pairs beautifully with trousers, jeans and skirts.',
                'details' => ['Style: Long Sleeve Shirt Blouse', 'Fabric: Imported 100% Linen Material', 'Fit: Elegant, comfortable fit', 'Design Details: Classic shirt collar, front button closure, long sleeves with button cuffs and curved hemline', $card, $sizes],
                'images' => self::gallery('39', 6),
            ] + $base,
            [
                'design_no' => '40', 'name' => 'Puff Sleeve Long Sleeve Shirt Blouse',
                'price' => 1390, 'price_large' => 1590, 'colours' => $cardColours,
                'description' => 'Upgrade your wardrobe with our elegant Long Sleeve Shirt Blouse, designed to bring a sophisticated and stylish touch to your everyday look. Featuring a classic shirt collar, front button closure and beautifully gathered puff sleeves, this blouse is perfect for both office wear and casual occasions.

Made from imported Italian Crush material, it combines a stylish appearance with comfortable everyday wear. Pair it with your favourite trousers, jeans or skirts for an effortlessly elegant look.',
                'details' => ['Style: Long Sleeve Shirt Blouse', $crush, 'Fit: Elegant, comfortable fit', 'Design Details: Classic shirt collar, front button closure, gathered puff sleeves and buttoned cuffs', $card, $sizes],
                'images' => self::gallery('40', 5),
            ] + $base,
            [
                'design_no' => '41', 'name' => 'Puff Sleeve Peplum Top',
                'price' => 1090, 'price_large' => 1190, 'colours' => $cardColours,
                'description' => 'Add a touch of feminine elegance to your wardrobe with our beautifully designed Ladies Peplum Top. Featuring a stylish round neckline, elegant puff sleeves and a flattering peplum silhouette, this top creates a graceful and sophisticated look.

The fitted bodice and beautifully flared bottom give this design a stylish shape, making it perfect for both casual and semi-formal occasions. The back zipper provides a neat and comfortable finish.',
                'details' => ['Style: Ladies Peplum Top', $crush, 'Design: Elegant Peplum Design', 'Neckline: Round Neck', 'Sleeves: Short Puff Sleeves', 'Back Design: Back Zipper Closure', $card, $sizes],
                'images' => self::gallery('41', 7),
            ] + $base,
            [
                'design_no' => '42', 'name' => 'Lace-Up Puff Sleeve Shirt Top',
                'price' => 1290, 'price_large' => 1490, 'colours' => $cardColours,
                'description' => 'Add a touch of elegance and sophistication to your wardrobe with our beautifully designed Ladies Top. Featuring a stylish shirt collar, front button detailing and fashionable puff sleeves, this top offers a unique and feminine look.

The beautiful side lace-up detailing with adjustable tie ribbons adds a distinctive touch while creating a flattering waistline. Its elegant silhouette makes it perfect for both casual and semi-formal occasions.',
                'details' => ['Style: Ladies Top', $crush, 'Design: Elegant Waist-Shaping Lace-Up Design', 'Neckline: Classic Shirt Collar', 'Sleeves: Short Puff Sleeves', 'Front Design: Button-Down Front', 'Side Detail: Lace-Up Detailing with Tie Ribbons on Both Sides', $card, $sizes],
                'images' => self::gallery('42', 6),
            ] + $base,
            [
                'design_no' => '44', 'name' => 'High Neck Ruffle Sleeveless Top',
                'price' => 1090, 'price_large' => 1290, 'colours' => $cardColours,
                'description' => 'Add a touch of sophistication to your everyday wardrobe with our elegant Sleeveless Top. Designed with a beautiful high-neck ruffle detail and delicate front pleats, this top creates a graceful and feminine look.

The sleeveless design offers a clean, stylish silhouette, while the back zipper provides a neat and convenient closure. Perfect for office wear, casual outings and semi-formal occasions, this versatile top can be styled effortlessly with trousers, jeans or skirts.',
                'details' => ['Style: Ladies Sleeveless Top', $crush, 'Neckline: High Neck with Ruffle Detail', 'Sleeves: Sleeveless', 'Front Design: Elegant Pleated Detail', 'Back Closure: Zipper', $card, $sizes],
                'images' => self::gallery('44', 6),
            ] + $base,
            [
                'design_no' => '45', 'name' => 'Round Neck Sleeveless Fitted Top',
                'price' => 1090, 'price_large' => 1290, 'colours' => $cardColours,
                'description' => 'Add a touch of sophistication to your everyday wardrobe with our elegant Sleeveless Top. Designed with a clean round neckline and flattering panel seams, this top creates a graceful, tailored look.

The fitted bodice flows into a softly flared hem, while the back zipper provides a neat and convenient closure. Perfect for office wear, casual outings and semi-formal occasions, it styles effortlessly with trousers, jeans or skirts.',
                'details' => ['Style: Ladies Sleeveless Top', $crush, 'Neckline: Round Neck', 'Sleeves: Sleeveless', 'Design: Fitted bodice with panel seams and a softly flared hem', 'Back Closure: Zipper', $card, $sizes],
                'images' => self::gallery('45', 6),
            ] + $base,
            [
                'design_no' => '46', 'name' => 'V-Neck Top with Criss-Cross Back',
                'price' => 1090, 'price_large' => 1290, 'colours' => $cardColours,
                'description' => 'Add a touch of elegance to your everyday wardrobe with this stylish Ladies Top. Designed with a flattering V-neckline, short sleeves and a beautiful front pleat detail, this top offers a comfortable yet sophisticated look.

The unique criss-cross strap detail at the back adds a special touch, making this design perfect for office wear, casual outings and everyday styling.',
                'details' => ['Style: Ladies Top', $crush, 'Neckline: V-Neck', 'Sleeves: Short Sleeves', 'Front Detail: Single Button with Front Pleat Detail', 'Back Detail: V-Neck with Criss-Cross Strap Design', $card, $sizes],
                'images' => self::gallery('46', 6),
            ] + $base,
            // No product sheet came with design 47: kept hidden until its name, price and details are confirmed in the admin.
            [
                'design_no' => '47', 'name' => 'White Cutlon Long Kurtha Top',
                'cats' => ['Kurtha & Co-ord Sets'],
                'price' => 1990, 'price_large' => 2190, 'colours' => ['White'], 'is_active' => false,
                'description' => 'A graceful white long kurtha top with delicate cutlon detailing, a square neckline, three-quarter sleeves and side slits. Easy to style with trousers or jeans.',
                'details' => ['Style: Long Kurtha Top', 'Neckline: Square Neck', 'Sleeves: Three-Quarter Sleeves', 'Design Details: Side slits', 'Colour: White', $sizes],
                'images' => self::gallery('47', 6),
            ] + $base,
        ];
    }
}
