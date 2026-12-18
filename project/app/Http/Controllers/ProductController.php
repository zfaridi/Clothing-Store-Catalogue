<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
       $query = Product::with(['brand', 'category']);

       //Filter by brand
        if ($request->filled('brand_id')) {
            $query->where('brand_id', $request->brand_id);
        }

        //fIlter by Category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        switch ($request->sort) {
        case 'name_asc':
            $query->orderBy('name', 'asc');
            break;

        case 'name_desc':
            $query->orderBy('name', 'desc');
            break;

        case 'price_asc':
            $query->orderBy('price', 'asc');
            break;

        case 'price_desc':
            $query->orderBy('price', 'desc');
            break;

        default:
            $query->orderBy('created_at', 'desc');
    }

        $products = $query->get();

        $brands = Brand::orderBy('name')->pluck('name', 'id');
        $categories = Category::orderBy('name')->pluck('name', 'id');

        return view('products.index', compact('products', 'brands', 'categories'));
    }

    public function create()
    {
        $product = new Product();

        $brands = Brand::orderBy('name')->pluck('name', 'id')->prepend('Select Brand', '');
        $categories = Category::orderBy('name')->pluck('name', 'id')->prepend('Select Category', '');

        return view('products.create', compact('product', 'brands', 'categories'));
    }

    public function show($id, $slug)
    {
        $product = Product::with(['brand', 'category'])->findOrFail($id);

        if ($slug !== $product->slug) {
            return redirect()->route('products.show', [$product->id, $product->slug], 301);
        }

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

    function edit($id) {
        $product = Product::find($id);
        $brands = Brand::orderBy('name')->pluck('name', 'id')->prepend('Select Brand', '');
        $categories = Category::orderBy('name')->pluck('name', 'id')->prepend('Select Category', '');
        return view('products.edit', compact('brands', 'categories', 'product'));
    }

    function update($id, Request $request) {
        $request->validate([
            'name'=>'required|string|max:255',
            'description'=>'nullable|string|max:1000',
            'price'=>'required|numeric|min:0|max:999999.99|decimal:0,2',
            'size'=>'required|string|max:255',
            'image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'brand_id'=>'required|integer|exists:brands,id',
            'category_id'=>'required|integer|exists:categories,id'
        ]);

        $product = Product::find($id);

        $data = $request->only(['name', 'description', 'price', 'size', 'brand_id', 'category_id']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);
        return redirect()->route('products.index')->with('message', 'Product has been updated successfully!');
    }
    
    function destroy($id) {
        $product = Product::find($id);
        $product->delete();
        return back()->with('message', 'Product has been deleted successfully!');
    }
}
