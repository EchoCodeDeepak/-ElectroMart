<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Models\Review;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->paginate(10);

        return ProductResource::collection($products);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'integer|min:0',
            'image' => 'nullable|string',
        ]);

        $product = Product::create($request->validated());

        return new ProductResource($product->load('category'));
    }

    public function show(Product $product)
    {
        $product->load(['category', 'reviews.user']);
        $product->average_rating = $product->average_rating;

        return new ProductResource($product);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'integer|min:0',
            'image' => 'nullable|string',
        ]);

        $product->update($request->validated());

        return new ProductResource($product->load('category'));
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json(['message' => 'Product deleted']);
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        // Main search results
        $products = Product::with('category')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->limit(6)
            ->get();

        // Trending/recent popular (top sales or views)
        $trending = Product::with('category')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Recent searches simulation (static for demo, replace with session/user history)
        $recent = ['iphone', 'samsung', 'laptop', 'headphones'];

        return response()->json([
            'products' => ProductResource::collection($products),
            'trending' => ProductResource::collection($trending),
            'recent' => $recent
        ]);
    }

    public function globalSearch(Request $request)
    {
        $query = $request->get('q', '');

        // If query is too short, return empty results
        if (strlen($query) < 2) {
            return response()->json([
                'products' => [],
                'orders' => [],
                'users' => [],
                'categories' => [],
                'recent' => []
            ]);
        }

        // Fuzzy search using LIKE with wildcards for partial matching
        $searchTerm = "%{$query}%";

        // Search products
        $products = Product::with(['category'])
            ->where(function ($query) use ($searchTerm) {
                $query->where('name', 'like', $searchTerm)
                    ->orWhere('description', 'like', $searchTerm);
            })
            ->limit(8)
            ->get();

        // Search orders
        $orders = Order::with(['user'])
            ->where(function ($query) use ($searchTerm) {
                $query->where('id', 'like', $searchTerm)
                    ->orWhereHas('user', function ($q) use ($searchTerm) {
                        $q->where('name', 'like', $searchTerm)
                            ->orWhere('email', 'like', $searchTerm);
                    });
            })
            ->limit(8)
            ->get();

        // Search users
        $users = User::where(function ($query) use ($searchTerm) {
            $query->where('name', 'like', $searchTerm)
                ->orWhere('email', 'like', $searchTerm);
        })
            ->limit(8)
            ->get();

        // Search categories
        $categories = Category::where('name', 'like', $searchTerm)
            ->limit(8)
            ->get();

        // Recent searches (in a real app, this would come from session/user history)
        $recent = ['iphone', 'samsung', 'laptop', 'headphones'];

        return response()->json([
            'products' => $products,
            'orders' => $orders,
            'users' => $users,
            'categories' => $categories,
            'recent' => $recent
        ]);
    }

    public function reviews(Product $product)
    {
        $reviews = $product->reviews()->with('user')->latest()->paginate(10);

        return response()->json($reviews);
    }
}
