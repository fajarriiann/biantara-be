<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::with('product')->get();
        $subtotal = $cart->sum('subtotal');

        $total = $subtotal > 0 ? $subtotal + 19000 : 0;

        return response()->json([
            'items' => $cart,
            'total' => $total
        ]);
    }
    public function add($id)
    {
        $product = Product::findOrFail($id);
        if ($product->stock < 1)
            return response()->json(['msg' => 'stok tidak mencukupi'], 400);

        $cart = Cart::firstOrNew(['product_id' => $id]);
        $cart->quantity = $cart->exists ? $cart->quantity + 1 : 1;
        $cart->subtotal = $cart->quantity * $product->price;
        $cart->save();

        $product->decrement('stock');
        return response()->json(['msg' => 'Barang ditambahkan']);
    }

    public function plus($id)
    {
        $cart = Cart::findOrFail($id);
        $product = $cart->product;

        if ($product->stock < 1)
            return response()->json(['msg' => 'stok tidak mencukupi'], 400);

        $cart->quantity++;
        $cart->subtotal = $cart->quantity * $product->price;
        $cart->save();

        $product->decrement('stock');
        return response()->json($cart);
    }

    public function minus($id)
    {
        $cart = Cart::findOrFail($id);
        if ($cart->quantity > 1) {
            $cart->quantity--;
            $cart->subtotal = $cart->quantity * $cart->product->price;
            $cart->save();
            $cart->product->increment('stock');
        } else {
            $cart->product->increment('stock');
            $cart->delete();
        }
        return response()->json(['msg' => 'updated']);
    }

    public function discard($id)
    {
        $cart = Cart::findOrFail($id);
        $cart->product->increment('stock', $cart->quantity);
        $cart->delete();
        return response()->json(['msg' => 'deleted']);
    }

    public function checkout()
    {
        foreach (Cart::all() as $cart) {
            $cart->delete();
        }
        return response()->json(['msg' => 'checkout success']);
    }

}
