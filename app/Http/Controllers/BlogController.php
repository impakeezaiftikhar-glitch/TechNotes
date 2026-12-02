<?php

namespace App\Http\Controllers;

use App\Models\Post;

class BlogController extends Controller
{
    public function index()
    {
        $name = 'pakeeza';
        $title = 'My first blog';
        $category = 'Technology';

        $blogs = [];

        $posts = Post::withCount(['comments', 'likes'])->latest()->get();

        return view('blog', compact(
            'name',
            'title',
            'category',
            'blogs',
            'posts'
        ));
    }

   public function show($id)
{
    $post = Post::with(['comments', 'likes'])->findOrFail($id);

    return view('post-detail', compact('post'));
}
}