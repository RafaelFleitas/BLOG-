<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Post;
use App\Models\PageVisit;

class BlogController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();
        
        // Incrementar contador de visitas
        $visit = PageVisit::firstOrCreate(
            ['page_name' => 'home'],
            ['visit_count' => 0]
        );
        $visit->increment('visit_count');
        
        return view('welcome', compact('posts'));
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)->firstOrFail();
        return view('post_detalhes', compact('post'));
    }

}
