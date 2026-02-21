<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuProduct extends Model
{
    protected $table = 'menu_products';
    protected $fillable = ['menu_id', 'product_id'];

    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id');
    }
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
    }