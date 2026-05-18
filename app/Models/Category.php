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
        return collect([
            new self(1, 'T-Shirt', 't-shirt'),
            new self(2, 'Kemeja', 'kemeja'),
            new self(3, 'Jaket', 'jaket'),
            new self(4, 'Celana Panjang', 'celana-panjang'),
        ]);
    }

    public static function all()
    {
        return self::getData();
    }

    public static function where($field, $value)
    {
        return self::getData()->where($field, $value);
    }
}
