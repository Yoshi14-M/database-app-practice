<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        // データベースから取得
        $products = DB::table('products')->get();
        return view('products.index', [
            'products' => $products,
        ]);
    }
}
