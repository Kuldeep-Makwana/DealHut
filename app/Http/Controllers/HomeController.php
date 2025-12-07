<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
     public function index()
    {
        // Fetch categories
        $categories = DB::table('categories')->get();

        // Fetch products with category name
        $products = DB::table('products as p')
            ->leftJoin('categories as c', 'p.category_id', '=', 'c.id')
            ->select('p.*', 'c.name as category_name')
            ->orderByDesc('p.created_at')
            ->limit(12)
            ->get();

        return view('index', compact('categories', 'products'));
    }
}
