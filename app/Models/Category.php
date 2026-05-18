<?php

namespace App\Models;

class Category
{
    public $id;
    public $name;
    public $slug;

    public function __construct($id, $name, $slug)
    {
        $this->id = $id;
        $this->name = $name;
        $this->slug = $slug;
    }

    public static function getData()
    {
        $path = base_path('database/data.json');
        if (!file_exists($path)) {
            return collect([]);
        }
        $json = json_decode(file_get_contents($path), true);
        return collect($json['categories'] ?? [])->map(function($item) {
            return new self($item['id'], $item['name'], $item['slug']);
        });
    }

    public static function all()
    {
        return self::getData();
    }

    public static function where($field, $value)
    {
        return self::getData()->where($field, $value);
    }

    public static function saveAll($categories)
    {
        $path = base_path('database/data.json');
        $json = json_decode(file_get_contents($path), true);
        $json['categories'] = $categories->map(function($cat) {
            return [
                'id' => (int) $cat->id,
                'name' => $cat->name,
                'slug' => $cat->slug
            ];
        })->values()->toArray();
        file_put_contents($path, json_encode($json, JSON_PRETTY_PRINT));
    }
}
