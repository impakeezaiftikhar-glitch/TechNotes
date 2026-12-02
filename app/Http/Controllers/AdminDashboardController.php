<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->get();

        $postCount = Post::count();
        $commentCount = DB::table('comments')->count();
        $likeCount = DB::table('post_likes')->count();

        $unreadMessageCount = ContactMessage::where('is_read', false)->count();

        return view('admin.dashboard', compact(
            'posts',
            'postCount',
            'commentCount',
            'likeCount',
            'unreadMessageCount'
        ));
    }
}
