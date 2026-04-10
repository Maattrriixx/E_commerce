<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\FirstController;
use App\Http\Controllers\ProductController;
use App\Models\Category;
use App\Models\Product;
use App\Models\Cart;
use App\Models\ProductPhoto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;



Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('/', [FirstController::class, 'MainPage']);



Route::get('/product/{id?}', [FirstController::class, 'GetProductAndCategories'])->name('prod');



Route::get('/category', [FirstController::class, 'GetAll'])->name('cat');

Route::get('/addproduct', [ProductController::class, 'AddProduct'])->middleware('auth');
Route::get('/editproduct/{id?}', [ProductController::class, 'EditProduct'])->middleware('auth');
Route::get('/delete/{id?}', [ProductController::class, 'DeleteProduct'])->middleware('auth');
Route::post('/storeproduct', [ProductController::class, 'StoreProduct']);
Route::get('/review', [FirstController::class, 'Reviews']);

Route::post('/storereview', [FirstController::class, 'StoreReview']);

Route::post('/search', [ProductController::class, 'Search']);

Route::get('productTable', [ProductController::class, 'ProductTable']);
Route:: get('Add_Product_Image/{Product_Id}' , [ProductPhoto::class , 'Add_Product_Image'])->middleware('auth');


Route::get('/cart', [CartController::class, 'show'])->middleware('auth');

Route::get('addproducttocart/{id}', [CartController::class , 'Add_product_to_cart'])->middleware('auth');

Route :: get ('/deleteCart/{cart_id}' , [CartController::class , 'deleteCart'])->middleware('auth');

Route::get('/delete_image/{id}', [ProductController::class, 'delete_image'])->middleware('auth');

Route::post('Store_Image' , [ProductController::class , 'Store_Image']);
Route::get('/single_product/{id}',[ProductController::class , 'Single_Product']);

Route::get('/CheckOut',[CartController::class , 'CheckOut'])->middleware('auth');

Route::post('/Store_Order' , [CartController::class ,'Store_Order'])->middleware('auth');;
Route::get('/Old_Order' , [CartController::class ,'Old_Order'])->middleware('auth');