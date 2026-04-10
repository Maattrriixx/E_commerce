<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;

class CartController extends Controller
{
    public function show()
    {
        $id = Auth::user()->id;

        $cart = Cart::with('product')->where('user_id', $id)->get();
        $total = 0;
        foreach ($cart as $i) {
            $total += $i->product->price * $i->quantity;
        }

        return view('product.cart', ['cart' => $cart, 'total' => $total]);
    }

    public function deleteCart($Cart_id)
    {

        $req =  Cart::find($Cart_id)->delete();

        return redirect('cart');
    }
    public function Add_product_to_cart($id)
    {

        $user_id = Auth::user()->id;
        $result = Cart::where('user_id', $user_id)->where('product_id', operator: $id)->first();

        if ($result) {
            $result->quantity += 1;
            $result->save();
        } else {
            $newCart = new Cart();
            $newCart->user_id = $user_id;
            $newCart->quantity = 1;
            $newCart->product_id = $id;
            $newCart->save();
        }

        return redirect('/cart');
    }
    public function CheckOut()
    {
        $user = Auth::user()->id;
        $product = Cart::with('product')->where('user_id', $user)->get();
        $total = 0;
        foreach ($product as $item) {
            $total += $item->product->price * $item->quantity;
        }
        return view('product.CheckOut', ['product' => $product, 'total' => $total]);
    }


    public function Store_Order(Request $req)
    {


        $req->validate([
            'name' => 'required|string|max:20',
            'email' => 'required|string|max:50',
            'phone' => 'required|string|max:15',
            'address' => 'required|string|max:500',
            'note' => 'nullable|string|max:500'
        ]);

        $order = Order::create([
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'address' => $req->address,
            'note' => $req->note,
            'user_id' => Auth::user()->id,
        ]);

        $cart = Cart::with('product')->where('user_id', $order->user_id)
            ->get();
        foreach ($cart as $item) {
            OrderDetail::create([
                'quantity' => $item->quantity,
                'product_id' => $item->product_id,
                'order_id' => $order->id,
                'price' => $item->product->price,
            ]);
        }

        Cart::where('user_id', $order->user_id)->delete();
        return  redirect('/');
    }

    public function Old_Order()
    {
        $old = Order::with('OrderDetails.Product')->where('user_id', Auth::user()->id)->get();
        
        
        return view('Product.Old_Order', ['orders' => $old]);
    }
}
