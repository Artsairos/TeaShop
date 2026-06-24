<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::where('is_published', true)->orderBy('created_at', 'desc')->paginate(9);
        return view('blog.index', compact('posts'));
    }
    
    public function show($slug)
    {
        $post = Post::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $recentPosts = Post::where('is_published', true)->where('id', '!=', $post->id)->latest()->take(3)->get();
        return view('blog.show', compact('post', 'recentPosts'));
    }
}