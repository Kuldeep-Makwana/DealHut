<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search', '');
        $products = collect(); // empty collection initially

        if ($search) {
            $products = DB::table('products as p')
                ->join('categories as c', 'p.category_id', '=', 'c.id')
                ->where('p.name', 'like', "%{$search}%")
                ->orWhere('c.name', 'like', "%{$search}%")
                ->select('p.*')
                ->get();
        }

        return view('search', compact('products', 'search'));
    }
}
