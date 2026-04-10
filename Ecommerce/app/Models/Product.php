<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function Carts()
    {
        return $this->hasMany(Cart::class);
    }
    public function Category()
    {
        return $this->belongsTo(Category::class , 'category_id');
    }
    public function product_photo(){
        return $this->hasMany(ProductPhoto::class);
    }
    public function OrderDetail(){
        return $this->hasMany(OrderDetail::class);
    }
}
