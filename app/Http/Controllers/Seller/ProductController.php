<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\SellerAuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of seller's products
     */
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;
        $query = $seller->products();

        // Filter by status
        if ($request->has('status')) {
            $query->where('approval_status', $request->status);
        }

        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(15);

        return view('seller.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new product
     */
    public function create(Request $request)
    {
        $categories = \App\Models\Category::all();

        return view('seller.products.create', compact('categories'));
    }

    /**
     * Store a newly created product
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'images.*' => 'nullable|image|max:5120|mimes:jpeg,png,webp',
        ]);

        $seller = auth()->user()->seller;

        $product = $seller->products()->create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'status' => 'active',
            'approval_status' => 'pending', // Product pending admin approval
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            $isPrimary = true;
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $isPrimary,
                ]);
                $isPrimary = false;
            }

            // Set first image as product primary image
            $firstImage = $product->images()->first();
            if ($firstImage) {
                $product->update(['image' => $firstImage->image_path]);
            }
        }

        // Log activity
        SellerAuditService::logProductCreated($seller, $product->id, $validated);

        return redirect()->route('seller.products.index')
            ->with('success', 'Product created successfully! It\'s pending admin approval.');
    }

    /**
     * Show the form for editing a product
     */
    public function edit(Product $product)
    {
        $seller = auth()->user()->seller;

        $categories = \App\Models\Category::all();

        return view('seller.products.edit', compact('product', 'categories', 'seller'));
    }

    /**
     * Update the specified product
     */
    public function update(Request $request, Product $product)
    {
        $seller = auth()->user()->seller;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'images.*' => 'nullable|image|max:5120|mimes:jpeg,png,webp',
        ]);

        $changes = [];
        foreach (['name', 'description', 'category_id', 'price', 'stock'] as $field) {
            if ($product->$field != $validated[$field]) {
                $changes[$field] = [$product->$field, $validated[$field]];
            }
        }

        $product->update($validated);

        // Handle new image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => false,
                ]);
            }
        }

        // Log activity
        if (!empty($changes)) {
            SellerAuditService::logProductUpdated($seller, $product->id, $changes);
        }

        return redirect()->route('seller.products.edit', $product)
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Delete a product
     */
    public function destroy(Product $product)
    {
        $this->authorize('delete', $product);
        $seller = auth()->user()->seller;

        // Delete all images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $product->delete();

        SellerAuditService::logProductDeleted($seller, $product->id);

        return redirect()->route('seller.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    /**
     * Delete product image
     */
    public function deleteImage(Product $product, ProductImage $image)
    {
        $this->authorize('update', $product);

        if ($image->product_id !== $product->id) {
            abort(403);
        }

        Storage::disk('public')->delete($image->image_path);
        $image->delete();

        return back()->with('success', 'Image deleted successfully!');
    }

    /**
     * Set primary image
     */
    public function setPrimaryImage(Product $product, ProductImage $image)
    {
        $this->authorize('update', $product);

        if ($image->product_id !== $product->id) {
            abort(403);
        }

        ProductImage::where('product_id', $product->id)->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);
        $product->update(['image' => $image->image_path]);

        return back()->with('success', 'Primary image updated!');
    }

    /**
     * Update product status (enable/disable)
     */
    public function updateStatus(Request $request, Product $product)
    {
        $this->authorize('update', $product);

        $validated = $request->validate(['status' => 'required|in:active,inactive']);
        $product->update(['status' => $validated['status']]);

        return back()->with('success', 'Product status updated!');
    }
}
