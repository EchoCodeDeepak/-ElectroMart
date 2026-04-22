<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorize('viewAny', Product::class);

        $user = auth()->user();
        if ($user->isAdmin()) {
            $products = Product::with('category')->latest()->paginate(15);
        } elseif ($user->isSeller()) {
            $products = Product::with('category')
                ->where('seller_id', $user->id)
                ->latest()
                ->paginate(15);
        } else {
            abort(403, 'Unauthorized');
        }

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Product::class);

        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Product::class);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'primary_image' => 'nullable|string',
        ]);

        $productData = $request->only(['name', 'description', 'price', 'stock', 'category_id']);

        $user = auth()->user();
        if ($user->isSeller()) {
            $productData['seller_id'] = $user->id;
            $productData['approval_status'] = 'pending';
        }

        $product = Product::create($productData);
        $category = Category::findOrFail($request->category_id);
        $categorySlug = $category->slug;
        $productFolder = "images/products/{$categorySlug}/{$product->id}";

        Storage::disk('public')->makeDirectory($productFolder);

        $uploadedPaths = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs($productFolder, $filename, 'public');
                $uploadedPaths[] = $path;

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => false,
                ]);
            }
        }

        if (!$product->image && count($uploadedPaths)) {
            $product->image = $uploadedPaths[0];
            $product->save();
        }

        if ($request->filled('primary_image')) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            ProductImage::where('product_id', $product->id)
                ->where('image_path', $request->primary_image)
                ->update(['is_primary' => true]);
            $product->image = $request->primary_image;
            $product->save();
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $this->authorize('view', $product);

        $product->load('category', 'reviews.user', 'seller');
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $this->authorize('update', $product);

        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'primary_image' => 'nullable|string',
        ]);

        $oldCategorySlug = $product->category->slug;
        $category = Category::findOrFail($request->category_id);
        $newCategorySlug = $category->slug;

        $product->fill($request->only(['name', 'description', 'price', 'stock', 'category_id']));

        if ($oldCategorySlug !== $newCategorySlug) {
            $oldPath = "images/products/{$oldCategorySlug}/{$product->id}";
            $newPath = "images/products/{$newCategorySlug}/{$product->id}";
            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->move($oldPath, $newPath);
                foreach ($product->images as $pi) {
                    $pi->image_path = str_replace($oldPath, $newPath, $pi->image_path);
                    $pi->save();
                }
            }
        }

        if ($request->hasFile('images')) {
            $productFolder = "images/products/{$newCategorySlug}/{$product->id}";
            Storage::disk('public')->makeDirectory($productFolder);

            foreach ($request->file('images') as $file) {
                $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs($productFolder, $filename, 'public');

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => false,
                ]);
            }

            if (!$product->image && $product->images()->exists()) {
                $product->image = $product->images()->first()->image_path;
            }
        }

        if ($request->filled('primary_image')) {
            ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
            ProductImage::where('product_id', $product->id)
                ->where('image_path', $request->primary_image)
                ->update(['is_primary' => true]);
            $product->image = $request->primary_image;
        }

        $product->save();

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);

        $folder = "images/products/{$product->category->slug}/{$product->id}";
        Storage::disk('public')->deleteDirectory($folder);

        ProductImage::where('product_id', $product->id)->delete();

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    public function deleteImage(Product $product, ProductImage $image)
    {
        $this->authorize('update', $product);
        
        if ($image->product_id !== $product->id) {
            return back()->with('error', 'Image does not belong to this product.');
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        if ($product->image === $image->image_path) {
            $primary = $product->images()->first();
            $product->image = $primary?->image_path;
            $product->save();
        }

        return back()->with('success', 'Image deleted successfully.');
    }

    public function setPrimaryImage(Product $product, ProductImage $image)
    {
        $this->authorize('update', $product);

        if ($image->product_id !== $product->id) {
            return back()->with('error', 'Image does not belong to this product.');
        }

        ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        $image->is_primary = true;
        $image->save();

        $product->image = $image->image_path;
        $product->save();

        return back()->with('success', 'Primary image updated.');
    }
}
