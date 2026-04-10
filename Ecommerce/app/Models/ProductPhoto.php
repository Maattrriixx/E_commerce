<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductPhoto extends Model
{
  public function  Add_Product_Image($product_Id)
  {
    $id=$product_Id;
    $product = Product::find($product_Id);
    $photo = ProductPhoto::where('product_id', $product_Id)->get();
    return view('Product.addProductImage', ['product' => $product, 'photo' => $photo , 'id'=>$id]);
  }
 

  public function product(){
    return $this->belongsTo(Product::class ,'product_id' );
  }
}
