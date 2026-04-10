<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class FirstController extends Controller
{
  public function MainPage()
  {
 
    if(Auth::check()){
      $result = Category::get();
    }
    else{
      $result = Category::take(3)->get();
    }

    return view('welcome', ['categories' => $result]);
  }

  public function GetProductAndCategories($id = null)
  {
    
    if ($id) {
      $result = Product::where('category_id', operator: $id)->paginate(3); 
      //dd($result);
      return view('product', ['products' => $result]);
    } else if ($id == null) {
      $result = Product::paginate(perPage: 9);
      //dd($result);
      return view('product', ['products' => $result]);
    } else {
      abort(403, 'bad category_id');
    }
  }


  public function GetAll()
  {
    $category = Category::all();
    $product = Product::all();
    return view('category', ['product' => $product,   'category' => $category]);
  }
  public function Reviews()
  {
    $rev = Review::all();
    return view('review', ['reviews' => $rev]);
  }

  public function StoreReview(Request $req)
  {
    $req->validate([
      'name' => 'required| max:30',
      'email' => 'required',
      'subject' => 'required|max:15',
      'phone' => 'required',
      'message' => 'required'
    ]);
    $new=new Review();
    $new-> name = $req->name;
    $new-> email = $req->email;
    $new-> subject = $req->subject;
    $new-> phone = $req->phone;
    $new-> message= $req->message;
    $new->save();
    return redirect('/review');
  }
}
