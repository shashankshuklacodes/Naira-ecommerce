<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin-panel.category.index', compact('categories'));
    }

    public function create()
    {
        return view('admin-panel.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'status' => 'required|in:active,inactive',
        ]);

        Category::create($request->only('name', 'status'));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created!');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin-panel.category.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'status' => 'required|in:active,inactive',
        ]);

        $category = Category::findOrFail($id);
        $category->update($request->only('name', 'status'));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category updated!');
    }

    // TOGGLE STATUS (Active to Inactive to Active)
    public function toggleStatus($id)
    {
        $category = Category::findOrFail($id);
        $category->status = $category->status === 'active' ? 'inactive' : 'active';
        $category->save();

        return back()->with('success', 'Status updated to ' . ucfirst($category->status) . '!');
    }
}
