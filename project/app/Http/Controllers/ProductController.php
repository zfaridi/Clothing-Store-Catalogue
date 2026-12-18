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
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|numeric|decimal:0,2|min:0|max:999999.99',
            'size' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'brand_id' => 'required|integer|exists:brands,id',
            'category_id' => 'required|integer|exists:categories,id',
        ]);

       if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')
            ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('message', 'Product has been added successfully!');
    }
}
