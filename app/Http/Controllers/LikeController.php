<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\PostLike;

class LikeController extends Controller
{
    public function store($post_id)
    {
        $post = Post::findOrFail($post_id);

        $userIp = request()->ip();

        $existingLike = PostLike::where('post_id', $post->id)
            ->where('user_ip', $userIp)
            ->first();

        if (!$existingLike) {
            PostLike::create([
                'post_id' => $post->id,
                'user_ip' => $userIp,
            ]);
        }

        return redirect('/posts/' . $post->id);
    }
}
