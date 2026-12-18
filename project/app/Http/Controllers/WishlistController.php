<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class WishlistController extends Controller
{
   public function index()
    {
        $wishlist = session()->get('wishlist', []);

        $products = Product::with(['brand', 'category'])
            ->whereIn('id', $wishlist)
            ->orderBy('name')
            ->get();

        session()->put('wishlist', $products->modelKeys());

        return view('wishlist.index', compact('products'));
    }

    public function store($id)
    {
        $product = Product::findOrFail($id);

        $wishlist = session()->get('wishlist', []);

        if (in_array($product->id, $wishlist, true)) {
            return back()->with('error', 'Product is already in your wishlist!');
        }

        $wishlist[] = $product->id;

        session()->put('wishlist', $wishlist);

        return back()->with('message', 'Product added to your wishlist!');
    }

    public function destroy($id)
    {
        $wishlist = session()->get('wishlist', []);

        $wishlist = array_values(array_diff($wishlist, [$id]));

        session()->put('wishlist', $wishlist);

        return back()->with('message', 'Product removed from your wishlist!');
    }
}
