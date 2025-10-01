<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $categories = \App\Models\Category::with('posts')->get();
        return view('posts.index', compact('categories'));
    }


    public function create()
    {
        $categories = Category::all();
        return view('posts.create', compact('categories'));

    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category_id' => 'required|exists:categories,id',
        ]);

        $imageName = 'Post_' . time() . '.' . $request->image->extension();
        $request->image->storeAs('public/images', $imageName);


        Post::create([
            'title' => $request->title,
            'image' => $imageName,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('post.index');
    }

    public function show(Post $post)
    {
        return view('post.show', compact('post'));
    }

    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('post.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $post->title = $request->title;
        $post->category_id = $request->category_id;

        if ($request->hasFile('image')) {
            $imageName = 'img_' . time() . '.' . $request->image->extension();
            $request->image->storeAs('public/images', $imageName);

            $post->image = $imageName;
        }

        $post->save();

        return redirect()->route('post.index');
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return redirect()->route('post.index');
    }
}
