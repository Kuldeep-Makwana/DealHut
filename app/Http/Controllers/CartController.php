<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
     public function index(Request $request)
    {
        $cart = session('cart', []);

        // Calculate totals
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $discount = ($subtotal > 2000) ? 200 : 0;
        $shipping = ($subtotal > 1000) ? 0 : 100;
        $total = $subtotal - $discount + $shipping;

        $totals = [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => $shipping,
            'total' => $total
        ];

        return view('cart', compact('cart', 'totals'));
    }

    // Remove item from cart
    public function remove($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return redirect()->route('cart.index');
    }

    // Update quantities
    // public function update(Request $request)
    // {
    //     $cart = session('cart', []);

    //     if ($request->has('qty')) {
    //         foreach ($request->qty as $id => $qty) {
    //             $qty = intval($qty);
    //             if ($qty <= 0) {
    //                 unset($cart[$id]);
    //             } else {
    //                 $cart[$id]['quantity'] = $qty;
    //             }
    //         }
    //     }

    //     session(['cart' => $cart]);
    //     return redirect()->route('cart.index');
    // }

    public function update(Request $request)
    {
        $id = (int) $request->input('id');
        $qty = (int) $request->input('quantity');

        // Get current cart from session (or empty array if not set)
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            if ($qty <= 0) {
                unset($cart[$id]); // Remove item
            } else {
                $cart[$id]['quantity'] = $qty; // Update quantity
            }

            // Save updated cart back to session
            session()->put('cart', $cart);
        }
    }
}
