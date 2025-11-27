<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function buy_page()
    {
        $products = DB::table('product')->paginate(9);
        return view('product.buy',compact('products'));
    }
}
