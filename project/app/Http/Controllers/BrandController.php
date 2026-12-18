<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::all();

        return view('brands.index', compact('brands'));
    }

    public function create()
    {
        return view('brands.create');
    }

    public function show(string $id)
    {
        $brand = Brand::find($id);
        return view('brands.show', compact('brand'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        Brand::create($validated);

        return redirect()->route('brands.index')->with('message', 'Brand has been added successfully!');
    }

}
