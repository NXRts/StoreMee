<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'category_name' => 'T-Shirt',
                'name' => 'Kaos Polos Cotton Combed 30s - Hitam',
                'price' => 55000,
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category_name' => 'T-Shirt',
                'name' => 'Kaos Polos Putih Premium',
                'price' => 65000,
                'image_url' => 'https://images.unsplash.com/photo-1581655353564-df123a1eb820?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => true,
            ],
            [
                'category_name' => 'T-Shirt',
                'name' => 'Oversized T-Shirt Streetwear',
                'price' => 95000,
                'image_url' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
            [
                'category_name' => 'T-Shirt',
                'name' => 'Graphic Tee Vintage Style',
                'price' => 85000,
                'image_url' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => false,
            ],
            [
                'category_name' => 'Kemeja',
                'name' => 'Kemeja Flannel Pria Casual',
                'price' => 150000,
                'image_url' => 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category_name' => 'Kemeja',
                'name' => 'Kemeja Oxford Putih Formal',
                'price' => 185000,
                'image_url' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
            [
                'category_name' => 'Kemeja',
                'name' => 'Kemeja Pantai Hawaiian',
                'price' => 120000,
                'image_url' => 'https://images.unsplash.com/photo-1614676471928-2ed0ad1061a4?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => true,
            ],
            [
                'category_name' => 'Jaket',
                'name' => 'Jaket Denim Pria Klasik',
                'price' => 250000,
                'image_url' => 'https://images.unsplash.com/photo-1495105787522-5334e3ffa0ef?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category_name' => 'Jaket',
                'name' => 'Jaket Bomber Navy',
                'price' => 220000,
                'image_url' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
            [
                'category_name' => 'Jaket',
                'name' => 'Hoodie Polos Fleece Tebal',
                'price' => 175000,
                'image_url' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => true,
            ],
            [
                'category_name' => 'Celana Panjang',
                'name' => 'Celana Chino Slim Fit Khaki',
                'price' => 160000,
                'image_url' => 'https://images.unsplash.com/photo-1473966968600-fa801b1c7a18?w=600&q=80',
                'is_best_seller' => true,
                'is_new_arrival' => false,
            ],
            [
                'category_name' => 'Celana Panjang',
                'name' => 'Celana Jeans Regular Fit',
                'price' => 195000,
                'image_url' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => true,
            ],
            [
                'category_name' => 'Celana Panjang',
                'name' => 'Celana Cargo Pria Outdoor',
                'price' => 210000,
                'image_url' => 'https://images.unsplash.com/photo-1555689502-c4b22d76c56f?w=600&q=80',
                'is_best_seller' => false,
                'is_new_arrival' => false,
            ]
        ];

        foreach ($products as $item) {
            $category = Category::where('name', $item['category_name'])->first();
            if ($category) {
                Product::create([
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'slug' => Str::slug($item['name']),
                    'description' => 'Produk ' . $item['name'] . ' berkualitas tinggi dan nyaman dipakai sehari-hari. Desain modern cocok untuk berbagai kegiatan pria masa kini. Terbuat dari bahan pilihan terbaik.',
                    'price' => $item['price'],
                    'image_url' => $item['image_url'],
                    'is_best_seller' => $item['is_best_seller'],
                    'is_new_arrival' => $item['is_new_arrival'],
                ]);
            }
        }
    }
}
