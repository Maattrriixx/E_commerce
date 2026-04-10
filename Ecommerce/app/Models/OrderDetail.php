<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price'
    ];
    public function Order(){
        return $this->belongsTo(Order::class,'order_id');
    }
    public function Product(){
        return $this->belongsTo(Product::class,'product_id');
    }
}
