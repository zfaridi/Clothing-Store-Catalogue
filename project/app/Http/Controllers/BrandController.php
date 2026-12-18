<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Validation\Rule;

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

    public function show($id, $slug)
    {
        $brand = Brand::findOrFail($id);

        if ($slug !== $brand->slug) {
            return redirect()->route('brands.show', [$brand->id, $brand->slug], 301);
        }

        return view('brands.show', compact('brand'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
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
        $brand = Brand::findOrFail($id);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('brands', 'name')->ignore($brand),
            ],
            'description' => 'nullable|string|max:1000',
        ]);

        $brand->update($validated);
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
