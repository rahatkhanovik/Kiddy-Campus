<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('admin.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|image|max:2048',
        ]);

        Category::storeCategory($request);

        return redirect('/admin/category/')
            ->with('store_message', 'A new category has been inserted!!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.category.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'image' => 'nullable|image|max:2048',
            'status' => 'nullable|in:0,1',
        ]);

        Category::updateCategory($request, $id);

        return redirect('/admin/category/')
            ->with('update_message', 'A category has been updated!!');
    }

    public function destroy(string $id)
    {
        Category::destroyCategory($id);

        return redirect('/admin/category/')
            ->with('delete_message', 'A category has been deleted!!');
    }
}
