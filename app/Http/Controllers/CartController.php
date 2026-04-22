<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // Show cart page
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $subtotal = $total;
        $shipping = $total > 2500 ? 0 : 200;
        $tax = $total * 0.1;
        $grandTotal = $total + $shipping + $tax;

        return view('cart', compact('cartItems', 'total', 'subtotal', 'shipping', 'tax', 'grandTotal'));
    }

    // Add to cart (AJAX)
    public function add(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Please login first', 'redirect' => route('login')], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $userId = Auth::id();
        $productId = $request->product_id;
        $quantity = $request->quantity;

        // Check if product already in cart
        $cartItem = Cart::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            // Update quantity
            $cartItem->update(['quantity' => $cartItem->quantity + $quantity]);
        } else {
            // Create new cart item
            Cart::create([
                'user_id' => $userId,
                'product_id' => $productId,
                'quantity' => $quantity,
            ]);
        }

        $cartCount = Cart::where('user_id', $userId)->count();

        return response()->json([
            'message' => 'Product added to cart',
            'cartCount' => $cartCount,
            'success' => true,
        ]);
    }

    // Update cart item quantity
    public function update(Request $request, Cart $cart)
    {
        if (!Auth::check() || $cart->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart->update(['quantity' => $request->quantity]);

        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $shipping = $total > 2500 ? 0 : 200;
        $tax = $total * 0.1;
        $grandTotal = $total + $shipping + $tax;

        return response()->json([
            'message' => 'Cart updated',
            'total' => $total,
            'shipping' => $shipping,
            'tax' => $tax,
            'grandTotal' => $grandTotal,
        ]);
    }

    // Remove from cart
    public function remove(Cart $cart)
    {
        if (!Auth::check() || $cart->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $cart->delete();

        $cartCount = Cart::where('user_id', Auth::id())->count();
        $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return response()->json([
            'message' => 'Product removed from cart',
            'cartCount' => $cartCount,
            'total' => $total,
        ]);
    }

    // Clear cart
    public function clear()
    {
        if (!Auth::check()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        Cart::where('user_id', Auth::id())->delete();

        return response()->json(['message' => 'Cart cleared']);
    }

    // Get cart count for navbar (AJAX) - total quantity
    public function getCount()
    {
        $count = 0;
        if (Auth::check()) {
            $count = Cart::where('user_id', Auth::id())->sum('quantity');
        }
        return response()->json(['count' => $count]);
    }

    // Get full cart summary for navbar dropdown (AJAX)
    public function cartItems()
    {
        $items = [];
        $total_items = 0;
        $total = 0;

        if (Auth::check()) {
            $cartItems = Cart::where('user_id', Auth::id())
                ->with(['product.images' => function ($query) {
                    $query->where('is_primary', true);
                }])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            $items = $cartItems->map(function ($item) {
                $primaryImagePath = $item->product?->images?->first()?->image_path;
                $imagePath = $primaryImagePath ?: $item->product->image;

                if (!$imagePath) {
                    $imageUrl = asset('storage/images/products/default.png');
                } elseif (str_starts_with($imagePath, 'http://') || str_starts_with($imagePath, 'https://')) {
                    $imageUrl = $imagePath;
                } elseif (str_starts_with($imagePath, 'storage/')) {
                    $imageUrl = asset($imagePath);
                } else {
                    $imageUrl = asset('storage/' . $imagePath);
                }

                return [
                    'id' => $item->id,
                    'product' => [
                        'id' => $item->product->id,
                        'name' => $item->product->name,
                        'price' => $item->product->price,
                        'image' => $imageUrl,
                        'slug' => $item->product->slug ?? $item->product->id
                    ],
                    'quantity' => $item->quantity,
                    'subtotal' => $item->product->price * $item->quantity
                ];
            })->toArray();

            $total_items = (int) Cart::where('user_id', Auth::id())->sum('quantity');
            $total = $cartItems->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });
        }

        return response()->json([
            'items' => $items,
            'total_items' => $total_items,
            'total' => number_format($total, 2)
        ]);
    }
}
