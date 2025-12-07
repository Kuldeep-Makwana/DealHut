<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = session('cart', []);

        if (empty($cartItems)) {
            return redirect()->route('cart.show');
        }

        $totals = $this->calculateTotals($cartItems);

        return view('checkout', compact('cartItems', 'totals'));
    }

    public function placeOrder(Request $request)
    {
        $cartItems = session('cart', []);

        if (empty($cartItems)) {
            return redirect()->route('cart.show');
        }

        $totals = $this->calculateTotals($cartItems);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|digits:10',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'zip' => 'required|string|max:10',
            'payment' => 'required|string|in:cod,card,upi',
        ]);

        // Save order to DB
        $order_id = DB::table('orders')->insertGetId([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'zip' => $validated['zip'],
            'payment_method' => $validated['payment'],
            'total_amount' => $totals['total'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Save order items
        foreach ($cartItems as $id => $item) {
            DB::table('order_items')->insert([
                'order_id' => $order_id,
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Clear cart
        session()->forget('cart');

        // Success message
        return redirect()->route('checkout.index')->with('order_success', true);
    }

    private function calculateTotals($items)
    {
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $discount = ($subtotal > 2000) ? 200 : 0;
        $shipping = ($subtotal > 1000) ? 0 : 100;
        $total = $subtotal - $discount + $shipping;

        return compact('subtotal', 'discount', 'shipping', 'total');
    }
}
