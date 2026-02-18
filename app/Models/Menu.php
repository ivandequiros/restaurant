<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    // Note: Usually we don't include 'id' in fillable as it's auto-incrementing
    protected $fillable = ['name'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'menu_products');
    }
}