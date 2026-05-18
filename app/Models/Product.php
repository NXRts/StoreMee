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

    public function __construct($id, $category_id, $name, $price, $image_url, $is_best_seller, $is_new_arrival, $description = null)
    {
        $this->id = $id;
        $this->category_id = $category_id;
        $this->name = $name;
        $this->slug = Str::slug($name);
        $this->description = $description ?? ('Produk ' . $name . ' berkualitas tinggi dan nyaman dipakai sehari-hari. Desain modern cocok untuk berbagai kegiatan pria masa kini. Terbuat dari bahan pilihan terbaik.');
        $this->price = $price;
        $this->image_url = $image_url;
        $this->is_best_seller = (bool) $is_best_seller;
        $this->is_new_arrival = (bool) $is_new_arrival;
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
        $path = base_path('database/data.json');
        if (!file_exists($path)) {
            return collect([]);
        }
        $json = json_decode(file_get_contents($path), true);
        return collect($json['products'] ?? [])->map(function($item) {
            return new self(
                $item['id'],
                $item['category_id'],
                $item['name'],
                $item['price'],
                $item['image_url'],
                $item['is_best_seller'],
                $item['is_new_arrival'],
                $item['description'] ?? null
            );
        });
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

    public static function saveAll($products)
    {
        $path = base_path('database/data.json');
        $json = json_decode(file_get_contents($path), true);
        $json['products'] = $products->map(function($prod) {
            return [
                'id' => (int) $prod->id,
                'category_id' => (int) $prod->category_id,
                'name' => $prod->name,
                'slug' => $prod->slug,
                'description' => $prod->description,
                'price' => (float) $prod->price,
                'image_url' => $prod->image_url,
                'is_best_seller' => (bool) $prod->is_best_seller,
                'is_new_arrival' => (bool) $prod->is_new_arrival
            ];
        })->values()->toArray();
        file_put_contents($path, json_encode($json, JSON_PRETTY_PRINT));
    }
}
