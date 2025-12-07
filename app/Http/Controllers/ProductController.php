<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ProductController extends Controller
{
    public function show($id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) {
            abort(404, 'Product not found');
        }

        // 🔍 Related products based on tags
        $related = [];
        if (!empty($product->tags)) {
            $tags = array_map('trim', explode(',', $product->tags));
            $query = DB::table('products')->where('id', '!=', $id);

            foreach ($tags as $tag) {
                $query->orWhere('tags', 'LIKE', '%' . $tag . '%');
            }

            $related = $query->limit(4)->get();
        }

        $cart = Session::get('cart', []);
        $cartCount = array_sum(array_column($cart, 'quantity'));

        return view('product', compact('product', 'related', 'cartCount'));
    }

    // ✅ Add to cart
    public function addToCart(Request $request, $id)
    {
        $product = DB::table('products')->where('id', $id)->first();

        if (!$product) {
            return redirect()->route('product.show', $id)->with('toast', 'invalid');
        }

        if ($product->stock <= 0) {
            return redirect()->route('product.show', $id)->with('toast', 'outofstock');
        }

        DB::table('products')->where('id', $id)->decrement('stock', 1);

        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $product->image,
                'quantity' => 1
            ];
        }

        Session::put('cart', $cart);

        return redirect()->route('product.show', $id)->with('toast', 'success');
    }
}
