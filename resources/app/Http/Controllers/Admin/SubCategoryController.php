<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    public function index()
    {
        $subcategories = Subcategory::with('category')->get();
        return view('admin-panel.subcategory.index', compact('subcategories'));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')->get();
        return view('admin-panel.subcategory.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:subcategories',
            'status' => 'required|in:active,inactive',
        ]);

        Subcategory::create($request->only('category_id', 'name', 'status'));

        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategory created!');
    }

    public function edit($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::where('status', 'active')->get();
        return view('admin-panel.subcategory.edit', compact('subcategory', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255|unique:subcategories,name,' . $id,
            'status' => 'required|in:active,inactive',
        ]);

        $subcategory = Subcategory::findOrFail($id);
        $subcategory->update($request->only('category_id', 'name', 'status'));

        return redirect()->route('admin.subcategories.index')
            ->with('success', 'Subcategory updated!');
    }

    public function toggleStatus($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->status = $subcategory->status === 'active' ? 'inactive' : 'active';
        $subcategory->save();

        return back()->with('success', 'Status changed to ' . ucfirst($subcategory->status) . '!');
    }
}
