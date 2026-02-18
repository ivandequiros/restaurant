<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'price', 'image_path'];

    public function menus()
    {
        return $this->belongsToMany(Menu::class, 'menu_products');
    }
}