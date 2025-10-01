<?php

namespace App\Http\Controllers;

use App\Models\Category;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = 'categorie_' . time() . '.' . $request->image->extension();
            $request->image->storeAs('public/images', $imageName);

        }

        Category::create([
            'name' => $request->name,
            'image' => $imageName,
        ]);

        return redirect()->route('category.index');
    }

    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }
    public function create()
    {
        return view('categories.create');
    }
    
}
