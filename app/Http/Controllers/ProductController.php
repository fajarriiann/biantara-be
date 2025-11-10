<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return Product::where('stock', '>', 0)->paginate(10);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'required|mimes:jpg,png|max:2048'
        ]);

        $prefix = strtoupper(substr(str_replace(' ', '', $request->name), 0, 2));
        $count = Product::count() + 1;
        $code = $prefix . str_pad($count, 3, '0', STR_PAD_LEFT);

        $filename = $code . '.' . $request->file('image')->extension();
        $request->file('image')->storeAs('products', $filename, 'public');

        $product = Product::create([
            'name' => $request->name,
            'code' => $code,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $filename,
        ]);

        return response()->json($product);
    }
}
