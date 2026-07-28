<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Céréales', 'slug' => 'cereales', 'position' => 1],
            ['name' => 'Légumes frais', 'slug' => 'legumes-frais', 'position' => 2],
            ['name' => 'Fruits', 'slug' => 'fruits', 'position' => 3],
            ['name' => 'Bio et naturel', 'slug' => 'bio-naturel', 'position' => 4],
        ])->mapWithKeys(fn ($category) => [$category['slug'] => Category::updateOrCreate(['slug' => $category['slug']], $category)]);

        $seller = User::firstOrCreate(['email' => 'vendeur@agronet.ga'], ['name' => 'Ferme MBEKALE', 'password' => Hash::make('password')]);
        $store = Store::updateOrCreate(['slug' => 'ferme-mbekale'], ['user_id' => $seller->id, 'name' => 'Ferme MBEKALE', 'region' => 'Woleu-Ntem', 'description' => 'Producteur local de produits frais.', 'is_verified' => true, 'is_active' => true]);

        foreach ([
            ['name' => 'Riz local parfumé', 'slug' => 'riz-local-parfume', 'category' => 'cereales', 'price' => 2500, 'unit' => 'kg', 'stock' => 120, 'region' => 'Woleu-Ntem', 'description' => 'Riz local séché naturellement, au parfum délicat.'],
            ['name' => 'Tomates fraîches', 'slug' => 'tomates-fraiches', 'category' => 'legumes-frais', 'price' => 850, 'unit' => 'kg', 'stock' => 85, 'region' => 'Estuaire', 'description' => 'Tomates récoltées à maturité pour une cuisine pleine de goût.'],
            ['name' => 'Bananes plantain', 'slug' => 'bananes-plantain', 'category' => 'fruits', 'price' => 1800, 'unit' => 'régime', 'stock' => 30, 'region' => 'Moyen-Ogooué', 'description' => 'Bananes plantain locales, idéales à frire ou à braiser.'],
            ['name' => 'Miel naturel', 'slug' => 'miel-naturel', 'category' => 'bio-naturel', 'price' => 4500, 'unit' => 'pot', 'stock' => 40, 'region' => 'Nyanga', 'description' => 'Miel brut récolté avec soin auprès d’apiculteurs locaux.'],
        ] as $product) {
            Product::updateOrCreate(['slug' => $product['slug']], ['store_id' => $store->id, 'category_id' => $categories[$product['category']]->id, 'name' => $product['name'], 'short_description' => $product['description'], 'price' => $product['price'], 'unit' => $product['unit'], 'stock' => $product['stock'], 'region_of_origin' => $product['region'], 'rating' => 4.5, 'is_featured' => true, 'is_active' => true]);
        }
    }
}
