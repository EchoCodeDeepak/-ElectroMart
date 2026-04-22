<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;

class AdminSearchController extends Controller
{
    /**
     * Global search across all admin entities
     */
    public function search(Request $request)
    {
        $query = $request->input('q', '');

        if (empty($query) || strlen($query) < 2) {
            return response()->json([
                'users' => [],
                'products' => [],
                'orders' => [],
                'categories' => []
            ]);
        }

        $searchTerm = "%{$query}%";

        // Search Users
        $users = User::where('name', 'like', $searchTerm)
            ->orWhere('email', 'like', $searchTerm)
            ->limit(5)
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'url' => route('admin.users.edit', $user->id)
                ];
            });

        // Search Products
        $products = Product::where('name', 'like', $searchTerm)
            ->orWhere('description', 'like', $searchTerm)
            ->limit(5)
            ->get()
            ->map(function ($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'url' => route('admin.products.show', $product->id)
                ];
            });

        // Search Orders
        $orders = Order::where('invoice_number', 'like', $searchTerm)
            ->orWhere('status', 'like', $searchTerm)
            ->orWhereHas('user', function ($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm);
            })
            ->limit(5)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'invoice_number' => $order->invoice_number,
                    'status' => $order->status,
                    'total' => $order->total_amount,
                    'customer' => $order->user->name ?? 'Guest',
                    'url' => route('admin.orders.show', $order->id)
                ];
            });

        // Search Categories
        $categories = Category::where('name', 'like', $searchTerm)
            ->orWhere('slug', 'like', $searchTerm)
            ->limit(5)
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'url' => route('admin.categories.edit', $category->id)
                ];
            });

        return response()->json([
            'users' => $users,
            'products' => $products,
            'orders' => $orders,
            'categories' => $categories
        ]);
    }
}
