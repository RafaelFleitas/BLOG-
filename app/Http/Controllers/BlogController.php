<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get(); 
        return view('welcome', compact('posts'));
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        return view('post_detalhes', compact('post'));
    }

}
