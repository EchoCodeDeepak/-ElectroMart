<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Show all products in shop with categories
     */
    public function index(Request $request)
    {
        $query = Category::with('products');

        // Apply category filter if provided
        if ($request->has('category') && !empty($request->category)) {
            $categoryId = $request->category;
            $categories = Category::where('id', $categoryId)->with('products')->get();
        } else {
            $categories = Category::with(['products' => function ($q) use ($request) {
                // Apply search filter
                if ($request->has('search') && !empty($request->search)) {
                    $search = $request->search;
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('description', 'like', "%$search%");
                }

                // Apply sorting
                $sort = $request->get('sort', 'newest');
                if ($sort === 'price-low') {
                    $q->orderBy('price', 'asc');
                } elseif ($sort === 'price-high') {
                    $q->orderBy('price', 'desc');
                } elseif ($sort === 'popular') {
                    $q->orderBy('stock', 'desc');
                } else {
                    $q->latest();
                }
            }])->get();
        }

        return view('shop', [
            'categories' => $categories,
        ]);
    }

    /**
     * Show products for a specific category
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->with('products')->firstOrFail();
        $categories = Category::with('products')->get();

        return view('shop-category', [
            'category' => $category,
            'categories' => $categories,
        ]);
    }

    /**
     * Show single product details
     */
    public function show($id)
    {
        $product = Product::with(['category', 'images', 'reviews'])->findOrFail($id);
        $categories = Category::with('products')->get();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('products.show', compact('product', 'categories', 'relatedProducts'));
    }

    /**
     * Search products
     */
    public function search(Request $request)
    {
        $query = strtolower($request->input('q', ''));

        if (empty($query)) {
            return redirect()->route('shop');
        }

        $results = Product::where('name', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->get();

        return view('search', [
            'results' => $results,
            'query' => $query,
        ]);
    }

    /**
     * Live search API for auto-suggestions
     */
    public function liveSearch(Request $request)
    {
        $query = $request->input('q', '');

        if (empty($query) || strlen($query) < 2) {
            return response()->json([
                'products' => [],
                'categories' => [],
                'popular' => []
            ]);
        }

        // Search products
        $products = Product::where('name', 'like', "%$query%")
            ->orWhere('description', 'like', "%$query%")
            ->with('category')
            ->limit(8)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'image' => $product->primary_image,
                    'category' => $product->category->name ?? 'Uncategorized',
                    'url' => route('product.show', $product->id)
                ];
            });

        // Search categories
        $categories = Category::where('name', 'like', "%$query%")
            ->limit(5)
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'url' => route('shop', ['category' => $category->id])
                ];
            });

        // Get popular searches (products with most orders)
        $popular = Product::withCount('orderItems')
            ->orderBy('order_items_count', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'url' => route('product.show', $product->id)
                ];
            });

        return response()->json([
            'products' => $products,
            'categories' => $categories,
            'popular' => $popular
        ]);
    }
}
