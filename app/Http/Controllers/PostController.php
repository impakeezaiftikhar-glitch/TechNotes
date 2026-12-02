<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    public function create()
{
    return view('admin.posts.create');
}

public function store(Request $request)
{
    $request->validate([
    'title' => 'required|string|max:255',
    'content' => 'required',
    'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
]);

$imagePath = null;

if ($request->hasFile('image')) {
    $imagePath = $request->file('image')->store('posts', 'public');
}

Post::create([
    'title' => $request->title,
    'content' => $request->content,
    'image' => $imagePath,
    'admin_id' => Auth::guard('admin')->id(),
]);

return redirect('/admin/dashboard')
    ->with('success', 'Post created successfully.');

}

public function edit($id)
{
    $post = Post::findOrFail($id);

    return view('admin.posts.edit', compact('post'));
}

public function update(Request $request, $id)
{
    $post = Post::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $post->title = $request->title;
    $post->content = $request->content;

    if ($request->hasFile('image')) {

        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }

        $post->image = $request->file('image')->store('posts', 'public');
    }

    $post->save();

    return redirect('/admin/dashboard')
        ->with('success', 'Post updated successfully.');
}

public function destroy($id)
{
    $post = Post::findOrFail($id);

    if ($post->image) {
        Storage::disk('public')->delete($post->image);
    }

    $post->delete();

    return redirect('/admin/dashboard')
        ->with('success', 'Post deleted successfully.');
}

}