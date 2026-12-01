<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Material;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin CWear',
            'email' => 'admin@cwear.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Akun Customer Demo
        User::create([
            'name' => 'Rifki Zaki',
            'email' => 'user@cwear.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // 3. Data Awal Kategori Pakaian
        Category::create([
            'name' => 'T-Shirt / Kaos',
            'description' => 'Kaos potongan reguler maupun oversized untuk sablon custom.',
        ]);
        Category::create([
            'name' => 'Hoodie & Sweatshirt',
            'description' => 'Jaket hoodie dan crewneck berbahan tebal untuk desain streetwear.',
        ]);
        Category::create([
            'name' => 'Jersey / Sportswear',
            'description' => 'Pakaian olahraga custom dengan bahan dry-fit ringan.',
        ]);

        // 4. Data Awal Jenis Bahan Kain
        Material::create([
            'name' => 'Cotton Combed 24s',
            'additional_price' => 0,
        ]);
        Material::create([
            'name' => 'Cotton Combed 20s Heavyweight',
            'additional_price' => 15000,
        ]);
        Material::create([
            'name' => 'Cotton Fleece 330gsm',
            'additional_price' => 35000,
        ]);
        Material::create([
            'name' => 'Dry-Fit Milano',
            'additional_price' => 10000,
        ]);

        // 5. Produk contoh + gambar mockup (SVG, file ikut dibuat)
        $demoProducts = [
            ['T-Shirt / Kaos', 'Kaos Custom Combed', 'Kaos custom sablon, potongan reguler atau oversized, bahan combed pilihan.', 95000],
            ['Hoodie & Sweatshirt', 'Hoodie Custom Fleece', 'Hoodie custom bahan fleece tebal, cocok untuk desain streetwear.', 235000],
            ['Jersey / Sportswear', 'Jersey Custom Dry-Fit', 'Jersey olahraga custom bahan dry-fit ringan, printing full color.', 145000],
        ];

        foreach ($demoProducts as [$categoryName, $name, $description, $price]) {
            $slug = \Illuminate\Support\Str::slug($name);
            $path = "mockups/{$slug}.svg";

            Storage::disk('public')->put($path, sprintf(
                '<svg xmlns="http://www.w3.org/2000/svg" width="800" height="600" viewBox="0 0 800 600">'
                . '<rect width="800" height="600" fill="#F4F4F4"/>'
                . '<rect x="40" y="40" width="720" height="520" fill="none" stroke="#111111" stroke-width="2"/>'
                . '<text x="400" y="290" font-family="DM Sans, Arial, sans-serif" font-size="34" font-weight="700" fill="#111111" text-anchor="middle">%s</text>'
                . '<text x="400" y="340" font-family="DM Sans, Arial, sans-serif" font-size="18" fill="#8A8A8A" text-anchor="middle">VortexWear mockup</text>'
                . '</svg>',
                htmlspecialchars(strtoupper($name), ENT_QUOTES)
            ));

            Product::create([
                'category_id' => Category::where('name', $categoryName)->value('id'),
                'name' => $name,
                'description' => $description,
                'base_price' => $price,
                'mockup_image' => $path,
            ]);
        }
    }
}