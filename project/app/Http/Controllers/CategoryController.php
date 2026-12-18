<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    public function create()
    {
        $category = new Category();
        return view('categories.create', compact('category'));
    }

    public function show($id, $slug)
    {
        $category = Category::findOrFail($id);

        if ($slug !== $category->slug) {
            return redirect()->route('categories.show', [$category->id, $category->slug], 301);
        }

        return view('categories.show', compact('category'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string|max:1000',
        ]);
    
        Category::create($validated);

        return redirect()->route('categories.index')->with('message', 'Category has been added successfully!');
    }

    function edit($id) {
        $category = Category::find($id);
        return view('categories.edit', compact('category'));
    }

    function update($id, Request $request) {
        $category = Category::findOrFail($id);

    $validated = $request->validate([
        'name' => [
            'required',
            'string',
            'max:255',
            Rule::unique('categories', 'name')->ignore($category),
            ],
            'description' => 'nullable|string|max:1000',
        ]);

        $category->update($validated);
        return redirect()->route('categories.index')->with('message', 'Category has been updated successfully!');
    }

    function destroy($id) {
        $category = Category::find($id);

        if ($category->products()->exists()) {
            return back()->with('error', 'Cannot delete a category that has products.');
        }

        $category->delete();
        return back()->with('message', 'Category has been deleted successfully!');
    }

}
