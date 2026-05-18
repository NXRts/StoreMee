<?php

namespace App\Models;

use Illuminate\Support\Str;

class Product
{
    public $id;
    public $category_id;
    public $name;
    public $slug;
    public $description;
    public $price;
    public $image_url;
    public $is_best_seller;
    public $is_new_arrival;

    public function __construct($id, $category_id, $name, $price, $image_url, $is_best_seller, $is_new_arrival)
    {
        $this->id = $id;
        $this->category_id = $category_id;
        $this->name = $name;
        $this->slug = Str::slug($name);
        $this->description = 'Produk ' . $name . ' berkualitas tinggi dan nyaman dipakai sehari-hari. Desain modern cocok untuk berbagai kegiatan pria masa kini. Terbuat dari bahan pilihan terbaik.';
        $this->price = $price;
        $this->image_url = $image_url;
        $this->is_best_seller = $is_best_seller;
        $this->is_new_arrival = $is_new_arrival;
    }

    public function category()
    {
        return Category::where('id', $this->category_id)->first();
    }

    public function __get($key)
    {
        if ($key === 'category') {
            return $this->category();
        }
        return null;
    }

    public static function getData()
    {
        return collect([
            new self(1, 1, 'Kaos Polos Cotton Combed 30s - Hitam', 55000, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&q=80', true, false),
            new self(2, 1, 'Kaos Polos Putih Premium', 65000, 'https://images.unsplash.com/photo-1581655353564-df123a1eb820?w=600&q=80', true, true),
            new self(3, 1, 'Oversized T-Shirt Streetwear', 95000, 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?w=600&q=80', false, true),
            new self(4, 1, 'Graphic Tee Vintage Style', 85000, 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&q=80', false, false),
            new self(5, 2, 'Kemeja Flannel Pria Casual', 150000, 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?w=600&q=80', true, false),
            new self(6, 2, 'Kemeja Oxford Putih Formal', 185000, 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?w=600&q=80', false, true),
            new self(7, 2, 'Kemeja Pantai Hawaiian', 120000, 'https://images.unsplash.com/photo-1614676471928-2ed0ad1061a4?w=600&q=80', true, true),
            new self(8, 3, 'Jaket Denim Pria Klasik', 250000, 'https://images.unsplash.com/photo-1495105787522-5334e3ffa0ef?w=600&q=80', true, false),
            new self(9, 3, 'Jaket Bomber Navy', 220000, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?w=600&q=80', false, true),
            new self(10, 3, 'Hoodie Polos Fleece Tebal', 175000, 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=600&q=80', true, true),
            new self(11, 4, 'Celana Chino Slim Fit Khaki', 160000, 'https://images.unsplash.com/photo-1473966968600-fa801b1c7a18?w=600&q=80', true, false),
            new self(12, 4, 'Celana Jeans Regular Fit', 195000, 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=600&q=80', false, true),
            new self(13, 4, 'Celana Cargo Pria Outdoor', 210000, 'https://images.unsplash.com/photo-1555689502-c4b22d76c56f?w=600&q=80', false, false),
        ]);
    }

    public static function where($field, $value)
    {
        return self::getData()->where($field, $value);
    }

    public static function findOrFail($id)
    {
        $item = self::getData()->firstWhere('id', $id);
        if (!$item) abort(404);
        return $item;
    }
}
