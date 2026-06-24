<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $selectedCategory = $request->get('category');

        $query = Product::with('category');

        if ($selectedCategory) {
            $query->where('category_id', $selectedCategory);
        }

        $products = $query->orderBy('id', 'asc')->get();

        return view('catalog.index', compact('categories', 'products', 'selectedCategory'));
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->with('category')->firstOrFail();

        $reviews = $product->reviews()->where('is_approved', true)->with('user')->get();

        $similarProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('catalog.show', compact('product', 'similarProducts', 'reviews'));
    }

    public function storeReview(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:3|max:1000'
        ]);

        $product->reviews()->create([
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_approved' => false, 
        ]);

        return redirect()->route('product.show', $product->slug)
            ->with('success', 'Спасибо за отзыв! Он будет опубликован после проверки модератором.');
    }
}
