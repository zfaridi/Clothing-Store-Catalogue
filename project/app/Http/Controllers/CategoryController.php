<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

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

    public function show(string $id)
    {
        $category = Category::find($id);

        return view('categories.show', compact('category'));
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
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
        $request->validate([
            'name'=>'required|string|max:255',
            'description'=>'nullable|string|max:1000'
        ]);

        $category = Category::find($id);
        $category->update($request->only(['name', 'description']));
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
