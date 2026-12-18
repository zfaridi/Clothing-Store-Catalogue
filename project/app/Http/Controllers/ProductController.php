<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['brand', 'category'])->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $brands = Brand::all();
        $categories = Category::all();

        return view('products.create', compact('brands', 'categories'));
    }

    public function show(string $id)
    {
        $product = Product::with(['brand', 'category'])->find($id);

        return view('products.show', compact('product'));
    }

    public function store(Request $request)
    {
        //Temp
        return 'Product form submitted successfully';
    }
}
