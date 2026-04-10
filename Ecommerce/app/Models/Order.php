<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'note',
        'user_id',
    ];
    public function OrderDetails(){
        return $this->hasMany(OrderDetail::class);
    }
}
