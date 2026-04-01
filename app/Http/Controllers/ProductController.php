<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class ProductController extends Controller
{
    public function index()
    {
        return view('product.index');
    }
    public function data()
    {
        $products = Product::all();
        return DataTables::of($products)->make();
    }
}
