<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Comment;

class CommentController extends Controller
{
    public function store(Request $request, $post_id)
    {
        $request->validate([
            'reader_name' => 'required|string|max:255',
            'comment_text' => 'required|string',
        ]);

        Comment::create([
            'post_id' => $post_id,
            'reader_name' => $request->reader_name,
            'comment_text' => $request->comment_text,
        ]);

        return redirect('/posts/' . $post_id)
            ->with('success', 'Comment added successfully!');
    }
}