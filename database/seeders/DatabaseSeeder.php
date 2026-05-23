<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;
use App\Models\Menu;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks dulu sebelum truncate
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Menu::truncate();
        Category::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ── CATEGORIES ────────────────────────────────────────────────
        $categories = [
            ['name' => 'Semua Menu',     'slug' => 'semua',          'icon' => '☕'],
            ['name' => 'Kopi',           'slug' => 'kopi',           'icon' => '☕'],
            ['name' => 'Non-Kopi',       'slug' => 'non-kopi',       'icon' => '🧃'],
            ['name' => 'Makanan Ringan', 'slug' => 'makanan-ringan', 'icon' => '🍟'],
            ['name' => 'Pastry',         'slug' => 'pastry',         'icon' => '🥐'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        $kopi          = Category::where('slug', 'kopi')->first();
        $nonKopi       = Category::where('slug', 'non-kopi')->first();
        $makananRingan = Category::where('slug', 'makanan-ringan')->first();
        $pastry        = Category::where('slug', 'pastry')->first();

        // ── KOPI ──────────────────────────────────────────────────────
        $kopiItems = [
            [
                'name'        => 'Bloom Latte',
                'slug'        => 'bloom-latte',
                'description' => 'Perpaduan espresso double shot dengan susu oat creamy dan sedikit vanilla, disajikan dengan latte art khas Bloom.',
                'price'       => 38000,
                'image'       => 'bloom-latte.jpg',
                'badge'       => 'BEST SELLER',
            ],
            [
                'name'        => 'Espresso',
                'slug'        => 'espresso',
                'description' => 'Single origin espresso dengan body tebal dan finish yang bersih. Pure coffee experience.',
                'price'       => 25000,
                'image'       => 'espresso.jpg',
                'badge'       => null,
            ],
            [
                'name'        => 'Cappuccino',
                'slug'        => 'cappuccino',
                'description' => 'Espresso klasik dengan microfoam susu segar yang lembut.',
                'price'       => 32000,
                'image'       => 'cappuccino.jpg',
                'badge'       => null,
            ],
            [
                'name'        => 'Black Cold Brew',
                'slug'        => 'black-cold-brew',
                'description' => 'Kopi cold brew 12 jam dengan karakter smooth dan rendah asam. Segar tanpa pahit berlebih.',
                'price'       => 35000,
                'image'       => 'cold-brew.jpg',
                'badge'       => 'NEW',
            ],
            [
                'name'        => 'Americano',
                'slug'        => 'americano',
                'description' => 'Espresso yang diencerkan dengan air panas. Sederhana, kuat, dan klasik.',
                'price'       => 28000,
                'image'       => 'americano.jpg',
                'badge'       => null,
            ],
        ];

        foreach ($kopiItems as $item) {
            Menu::create(array_merge($item, ['category_id' => $kopi->id]));
        }

        // ── NON-KOPI ──────────────────────────────────────────────────
        $nonKopiItems = [
            [
                'name'        => 'Matcha Latte',
                'slug'        => 'matcha-latte',
                'description' => 'Matcha ceremonial grade dari Jepang dengan susu oat creamy. Earthy, smooth, dan menenangkan.',
                'price'       => 38000,
                'image'       => 'matcha-latte.jpg',
                'badge'       => 'FAVORITE',
            ],
            [
                'name'        => 'Dark Chocolate',
                'slug'        => 'dark-chocolate',
                'description' => 'Cokelat belgia 70% dengan susu hangat. Kaya rasa, cocok untuk semua suasana.',
                'price'       => 32000,
                'image'       => 'chocolate.jpg',
                'badge'       => null,
            ],
            [
                'name'        => 'Taro Latte',
                'slug'        => 'taro-latte',
                'description' => 'Susu taro ungu dengan tekstur creamy dan aroma yang khas. Instagrammable!',
                'price'       => 36000,
                'image'       => 'taro.jpg',
                'badge'       => 'NEW',
            ],
            [
                'name'        => 'Strawberry Smoothie',
                'slug'        => 'strawberry-smoothie',
                'description' => 'Blend strawberry segar dengan yogurt dan madu. Segar dan menyehatkan.',
                'price'       => 35000,
                'image'       => 'strawberry.jpg',
                'badge'       => null,
            ],
        ];

        foreach ($nonKopiItems as $item) {
            Menu::create(array_merge($item, ['category_id' => $nonKopi->id]));
        }

        // ── MAKANAN RINGAN ────────────────────────────────────────────
        $makananItems = [
            [
                'name'        => 'Truffle Fries',
                'slug'        => 'truffle-fries',
                'description' => 'Kentang goreng renyah dengan aroma minyak truffle asli dan taburan parmesan.',
                'price'       => 45000,
                'image'       => 'truffle-fries.jpg',
                'badge'       => 'BEST SELLER',
            ],
            [
                'name'        => 'Club Sandwich',
                'slug'        => 'club-sandwich',
                'description' => 'Sandwich berlapis dengan chicken, telur, selada, tomat, dan saus thousand island.',
                'price'       => 48000,
                'image'       => 'sandwich.jpg',
                'badge'       => null,
            ],
            [
                'name'        => 'Loaded Nachos',
                'slug'        => 'loaded-nachos',
                'description' => 'Tortilla chips renyah dengan cheddar melt, salsa, jalapeño, dan sour cream.',
                'price'       => 42000,
                'image'       => 'nachos.jpg',
                'badge'       => null,
            ],
        ];

        foreach ($makananItems as $item) {
            Menu::create(array_merge($item, ['category_id' => $makananRingan->id]));
        }

        // ── PASTRY ────────────────────────────────────────────────────
        $pastryItems = [
            [
                'name'        => 'Butter Croissant',
                'slug'        => 'butter-croissant',
                'description' => 'Croissant berlapis yang sangat renyah dengan rasa mentega premium yang kaya.',
                'price'       => 28000,
                'image'       => 'croissant.jpg',
                'badge'       => null,
            ],
            [
                'name'        => 'Pain au Chocolat',
                'slug'        => 'pain-au-chocolat',
                'description' => 'Pastry cokelat khas Prancis dengan isian batang cokelat hitam yang meleleh.',
                'price'       => 32000,
                'image'       => 'pain-au-chocolat.jpg',
                'badge'       => 'SALE 20%',
            ],
            [
                'name'        => 'Banana Bread',
                'slug'        => 'banana-bread',
                'description' => 'Banana bread lembab dengan topping walnut dan drizzle madu. Homemade setiap hari.',
                'price'       => 30000,
                'image'       => 'banana-bread.jpg',
                'badge'       => null,
            ],
        ];

        foreach ($pastryItems as $item) {
            Menu::create(array_merge($item, ['category_id' => $pastry->id]));
        }
    }
}