<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
        public function AddProduct()
        {
                $categories = Category::all();
                return view('Product.addproduct', ['categories' => $categories]);
        }

        public function StoreProduct(Request $req)
        {
                //////// Edite_Product
                if ($req->id) {

                        // إضافة validation للتحرير
                        $req->validate([
                                'name' => 'required|max:30',
                                'price' => 'required|decimal:2',
                                'quantity' => 'required|integer',
                                'description' => 'nullable',
                                'category_id' => 'required',
                                'photo' => 'nullable|max:2048|mimes:jpeg,png,jpg,gif'
                        ]);

                        $product = Product::find($req->id);
                        $product->name = $req->name;
                        $product->price = $req->price;
                        $product->quantity = $req->quantity;
                        $product->description = $req->description;
                        $product->category_id = $req->category_id;

                        // التصحيح: استخدام hasFile()
                        if ($req->hasFile(key: 'photo')) {
                                $path = $req->file('photo')->store('upload', 'public');
                                $product->image = 'storage/' . $path;
                        }

                        $product->save();
                        return redirect('/product/' . $product->category_id);
                }
                //////// Store_Product
                else {
                        $req->validate([
                                'name' => 'required|max:30',
                                'price' => 'required|decimal:2',
                                'quantity' => 'required|integer',
                                'description' => 'nullable',
                                'category_id' => 'required',
                                'photo' => 'required|max:2048|mimes:jpeg,png,jpg,gif'
                        ]);

                        $path = $req->file('photo')->store('upload', 'public');

                        $new = new Product();
                        $new->name = $req->name;
                        $new->price = $req->price;
                        $new->quantity = $req->quantity;
                        $new->description = $req->description;
                        $new->image = 'storage/' . $path;
                        $new->category_id = $req->category_id;

                        $new->save();
                        return redirect('/product/' . $req->category_id);
                }
        }
        public function DeleteProduct($id = null)
        {

                if ($id) {

                        $del = Product::find($id);
                        $del1 = $del;
                        $del->delete();

                        return redirect('/product/' . $del1->category_id);
                } else {
                        abort(403, 'there is no product with id=' . $id);
                }
        }
        public function EditProduct($id = null)
        {
                if ($id) {
                        $edit = Product::find($id);
                        $categories = Category::all();
                        if ($edit == null) {
                                abort(403, "Product Not Found");
                        } else {
                                return view('Product.editproduct', ['product' => $edit, 'categories' => $categories]);
                        }
                } else {
                        return  redirect('/addproduct');
                }
        }
        public function Search(Request $req)
        {
                $search = Product::where('name', 'like', '%' . $req->sea . '%')->paginate(3);
                return view('product', ['products' => $search]);
        }
        public function ProductTable()
        {
                $products = Product::all();
                return view('Product.productTable', ['products' => $products]);
        }
        public function delete_image($id=null)
        {
                if ($id != null) {
                        $image_id = ProductPhoto::where('id', $id)->first();
                        //$imgae_id = ProductPhoto::find($id);
                        $image_id->delete();
                        return redirect('/Add_Product_Image/'.$image_id->product_id);
                } else {
                        abort(403, "please enter image id valid");
                }
        }
        public function Store_Image(Request $req){
                $req->validate([
                        'photo' => 'image|required|max:2048|mimes:jpeg,png,jpg,gif',
                        'product_id'=>'required'
                ]);
                $path=$req->file('photo')->store('upload', 'public');
            
                $img=new ProductPhoto();
                $img->image = 'storage/'.$path;
                $img->product_id =$req->product_id;
                $img->save();
                return redirect('/Add_Product_Image/'.$img->product_id);
        }
        public function Single_Product($id){
                if($id){
                        
                        $product = Product::with('product_photo','Category')->find($id);
                        
                        
                         
                        $price = $product->price * 0.10 ;
                        $max = $product->price+$price;
                        $min = $product->price-$price ;
                        
                        $related_Product = Product::where('category_id',$product->category_id)->where('id','!=' , $id)
                        ->inRandomOrder()->limit(3)->get();
                        
//dd($related_Product);
                       
                        return view( 'Product.single_product', ['product'=>$product,'info'=>$related_Product]);
                }
        }
}
