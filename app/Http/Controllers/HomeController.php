<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\Feedback;
use App\Models\Slider;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $products = Product::with('category')->latest()->take(8)->get();
        $reviews = Review::with('user')->latest()->take(6)->get();
        $sliders = Slider::where('is_active', true)->orderBy('sort_order')->get();

        return view('home', compact('categories', 'products', 'reviews', 'sliders'));
    }
    public function sendFeedback(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required|string|min:10|max:2000',
        ]);

        Feedback::create([
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
            'is_read' => false,
        ]);

        return redirect()->route('home')->with('feedback_success', 'Спасибо за обращение! Мы ответим вам в ближайшее время.');
    }
}
