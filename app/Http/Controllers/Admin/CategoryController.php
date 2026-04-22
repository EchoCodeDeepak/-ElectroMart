<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        abort_if(!auth()->user()->can('view categories'), 403);

        $query = $request->input('q');

        $categoriesQuery = Category::withCount('products');

        if ($query) {
            $categoriesQuery->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('slug', 'like', "%{$query}%");
            });
        }

        $categories = $categoriesQuery->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.categories.index', compact('categories', 'query'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort_if(!auth()->user()->can('create category'), 403);

        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('create category'), 403);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $categoryData = $request->only(['name', 'description']);
        $categoryData['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->storeAs(
                "images/categories/{$categoryData['slug']}",
                time() . '_' . Str::slug(pathinfo($request->file('image')->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $request->file('image')->getClientOriginalExtension(),
                'public'
            );
            $categoryData['image'] = $imagePath;
        }

        $category = Category::create($categoryData);

        if (empty($category->slug)) {
            $category->slug = Str::slug($category->name);
            $category->save();
        }

        Storage::disk('public')->makeDirectory("images/categories/{$category->slug}");
        Storage::disk('public')->makeDirectory("images/products/{$category->slug}");

        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        abort_if(!auth()->user()->can('view categories'), 403);

        $category->load('products');
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        abort_if(!auth()->user()->can('edit category'), 403);

        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        abort_if(!auth()->user()->can('edit category'), 403);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $oldSlug = $category->slug;
        $newSlug = Str::slug($request->name);

        $category->name = $request->name;
        $category->description = $request->description;
        $category->slug = $newSlug;

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $imagePath = $request->file('image')->storeAs(
                "images/categories/{$newSlug}",
                time() . '_' . Str::slug(pathinfo($request->file('image')->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $request->file('image')->getClientOriginalExtension(),
                'public'
            );
            $category->image = $imagePath;
        }

        $category->save();

        if ($oldSlug !== $newSlug) {
            if (Storage::disk('public')->exists("images/categories/{$oldSlug}")) {
                Storage::disk('public')->move("images/categories/{$oldSlug}", "images/categories/{$newSlug}");
            }
            if (Storage::disk('public')->exists("images/products/{$oldSlug}")) {
                Storage::disk('public')->move("images/products/{$oldSlug}", "images/products/{$newSlug}");
            }
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        abort_if(!auth()->user()->can('delete category'), 403);

        if ($category->products()->count() > 0) {
            return redirect()->route('admin.categories.index')->with('error', 'Cannot delete category with existing products.');
        }

        $slug = $category->slug;
        Storage::disk('public')->deleteDirectory("images/categories/{$slug}");
        Storage::disk('public')->deleteDirectory("images/products/{$slug}");

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
    }
}
