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
        $brand = new Brand();
        return view('brands.create', compact('brand'));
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

    function edit($id) {
        $brand = Brand::find($id);
        return view('brands.edit', compact('brand'));
    }

    function update($id, Request $request) {
        $request->validate([
            'name'=>'required|string|max:255',
            'description'=>'nullable|string|max:1000'
        ]);

        $brand = Brand::find($id);
        $brand->update($request->only(['name', 'description']));
        return redirect()->route('brands.index')->with('message', 'Brand has been updated successfully!');
    }

    function destroy($id) {
        $brand = Brand::find($id);

        if ($brand->products()->exists()) {
            return back()->with('error', 'Cannot delete a brand that has products.');
        }

        $brand->delete();
        return back()->with('message', 'Brand has been deleted successfully!');
    }

}
