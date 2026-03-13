<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Innercategory;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function products()
    {
        $products = Product::latest()->get();
        return view('admin-panel.products.index', compact('products'));
    }

    // ✅ Show Create Product Page
    public function createProduct()
    {
        $categories = Category::where('status', 'active')->get();
        return view('admin-panel.products.create', compact('categories'));
    }

    // ✅ Store Product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
            'material' => 'nullable|string',
            'description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'features' => 'nullable|string',
            'sizes' => 'nullable|array',
            'colors' => 'nullable|array',
            'thumbnail' => 'nullable',
            'images.*' => 'nullable',
            'gender' => 'nullable|string',
            'status' => 'nullable|in:active,inactive',
            'category_id' => 'required|exists:categories,id', // ADDED
            'subcategory_id' => 'required|exists:subcategories,id', // ADDED
            'innercategory_id' => 'required|exists:innercategories,id', // ADDED
        ]);

        // Upload Thumbnail
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('uploads/products', 'public');
        }

        // Upload Multiple Images
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('uploads/products', 'public');
            }
            $validated['images'] = json_encode($images);
        }

        // Features to JSON
        $validated['features'] = $request->filled('features')
            ? json_encode(array_map('trim', explode(',', $request->features)))
            : null;

        // Sizes to JSON
        $validated['sizes'] = $request->filled('sizes')
            ? json_encode($request->sizes)
            : null;

        // Colors to JSON
        if ($request->has('colors.name') && $request->has('colors.code')) {
            $colors = [];
            foreach ($request->colors['name'] as $index => $colorName) {
                if (!empty($colorName)) {
                    $colors[] = [
                        'name' => $colorName,
                        'code' => $request->colors['code'][$index] ?? '#000000',
                    ];
                }
            }
            $validated['colors'] = json_encode($colors);
        }

        // Slug
        $validated['slug'] = Str::slug($request->name . '-' . uniqid());

        // Create Product
        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', '✅ Product added successfully!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::where('status', 'active')->get();
        return view('admin-panel.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|unique:products,sku,' . $id,
            'price' => 'required|numeric',
            'material' => 'nullable|string',
            'description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'features' => 'nullable|string',
            'sizes' => 'nullable|array',
            'colors' => 'nullable|array',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gender' => 'nullable|string',
            'status' => 'nullable|string|in:active,inactive',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id', // ADDED
            'subcategory_id' => 'required|exists:subcategories,id', // ADDED
            'innercategory_id' => 'required|exists:innercategories,id', // ADDED
        ]);

        // Thumbnail Update
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('uploads/products', 'public');
        } else {
            $validated['thumbnail'] = $product->thumbnail;
        }

        // Multiple Images Update
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $images[] = $image->store('uploads/products', 'public');
            }
            $validated['images'] = json_encode($images);
        } else {
            $validated['images'] = $product->images;
        }

        // Features
        $validated['features'] = !empty($request->features)
            ? json_encode(array_map('trim', explode(',', $request->features)))
            : $product->features;

        // Sizes
        $validated['sizes'] = $request->filled('sizes')
            ? json_encode($request->sizes)
            : $product->sizes;

        // Colors
        if ($request->filled('colors.name') && $request->filled('colors.code')) {
            $colors = [];
            foreach ($request->colors['name'] as $index => $colorName) {
                if (!empty($colorName)) {
                    $colors[] = [
                        'name' => $colorName,
                        'code' => $request->colors['code'][$index] ?? '#000000',
                    ];
                }
            }
            $validated['colors'] = json_encode($colors);
        } else {
            $validated['colors'] = $product->colors;
        }

        // Stock
        $validated['stock'] = $request->stock;

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Delete thumbnail
        if ($product->thumbnail && file_exists(storage_path('app/public/' . $product->thumbnail))) {
            unlink(storage_path('app/public/' . $product->thumbnail));
        }

        // Delete images
        if (!empty($product->images)) {
            $images = json_decode($product->images, true);
            foreach ($images as $imagePath) {
                $fullPath = storage_path('app/public/' . $imagePath);
                if (file_exists($fullPath)) {
                    unlink($fullPath);
                }
            }
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }

    // ADDED AJAX METHODS
    public function getSubcategories($category_id)
    {
        $subcategories = Subcategory::where('category_id', $category_id)
            ->where('status', 'active')
            ->get(['id', 'name']);
        return response()->json($subcategories);
    }

    public function getInnercategories($subcategory_id)
    {
        $innercategories = Innercategory::where('subcategory_id', $subcategory_id)
            ->where('status', 'active')
            ->get(['id', 'name']);
        return response()->json($innercategories);
    }
}
