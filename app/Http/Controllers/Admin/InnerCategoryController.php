<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Innercategory;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class InnerCategoryController extends Controller
{
    public function index()
    {
        $innercategories = Innercategory::with('subcategory.category')->get();
        return view('admin-panel.innercategory.index', compact('innercategories'));
    }

    public function create()
    {
        $subcategories = Subcategory::where('status', 'active')
            ->with('category')
            ->get();
        return view('admin-panel.innercategory.create', compact('subcategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subcategory_id' => 'required|exists:subcategories,id',
            'name' => 'required|string|max:255|unique:innercategories',
            'status' => 'required|in:active,inactive',
        ]);

        Innercategory::create($request->only('subcategory_id', 'name', 'status'));

        return redirect()->route('admin.innercategories.index')
            ->with('success', 'Innercategory created!');
    }

    public function edit($id)
    {
        $innercategory = Innercategory::findOrFail($id);
        $subcategories = Subcategory::where('status', 'active')->get();
        return view('admin-panel.innercategory.edit', compact('innercategory', 'subcategories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'subcategory_id' => 'required|exists:subcategories,id',
            'name' => 'required|string|max:255|unique:innercategories,name,' . $id,
            'status' => 'required|in:active,inactive',
        ]);

        $innercategory = Innercategory::findOrFail($id);
        $innercategory->update($request->only('subcategory_id', 'name', 'status'));

        return redirect()->route('admin.innercategories.index')
            ->with('success', 'Innercategory updated!');
    }

    public function toggleStatus($id)
    {
        $innercategory = Innercategory::findOrFail($id);
        $innercategory->status = $innercategory->status === 'active' ? 'inactive' : 'active';
        $innercategory->save();

        return back()->with('success', 'Status changed to ' . ucfirst($innercategory->status) . '!');
    }

    public function getSubcategories($category_id)
    {
        $subcategories = Subcategory::where('category_id', $category_id)
            ->where('status', 'active')
            ->get(['id', 'name']);

        return response()->json($subcategories);
    }
}
