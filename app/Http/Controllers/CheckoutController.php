<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Notifications\CustomNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    // Show checkout page
    public function show()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('message', 'Please login to checkout');
        }

        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart')->with('message', 'Your cart is empty');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $subtotal = $total;
        $shipping = $total > 2500 ? 0 : 200;
        $tax = $total * 0.1;
        $grandTotal = $total + $shipping + $tax;

        $user = Auth::user();

        return view('checkout', compact('cartItems', 'subtotal', 'shipping', 'tax', 'grandTotal', 'user'));
    }

    // Process order
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('message', 'Please login to complete purchase');
        }

        // Validate form data
        $request->validate([
            'email' => 'required|email',
            'firstName' => 'required|string',
            'lastName' => 'required|string',
            'address' => 'required|string',
            'city' => 'required|string',
            'zipCode' => 'required|string',
            'cardNumber' => 'required|string',
            'cardName' => 'required|string',
            'cardExpiry' => 'required|string',
            'cardCVV' => 'required|string',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty');
        }

        // Calculate totals
        $total = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        $shipping = $total > 2500 ? 0 : 200;
        $tax = $total * 0.1;
        $grandTotal = $total + $shipping + $tax;

        // Create actual order with DB transaction
        $orderId = null;
        $createdOrder = null;

        DB::transaction(function () use ($cartItems, $grandTotal, &$orderId, &$createdOrder) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'invoice_number' => 'INV-' . time(),
                'total_amount' => $grandTotal,
                'status' => 'pending',
            ]);
            $orderId = $order->id;
            $createdOrder = $order;

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method' => 'card',
                'transaction_id' => 'TXN-' . Str::random(10),
                'status' => 'completed',
            ]);

            Cart::where('user_id', Auth::id())->delete();
        });

        // Send notification to user about order placement
        if ($createdOrder) {
            $user = Auth::user();
            $user->notify(new CustomNotification(
                'order',
                '🎉 Order Placed Successfully!',
                "Your order #{$createdOrder->id} has been placed and is being processed. Total: ₹" . number_format($grandTotal, 2),
                route('orders.show', $createdOrder->id)
            ));

            // Also send payment notification
            $user->notify(new CustomNotification(
                'payment',
                '💳 Payment Received',
                "Payment of ₹" . number_format($grandTotal, 2) . " for order #{$createdOrder->id} has been received.",
                route('orders.show', $createdOrder->id)
            ));
        }

        return redirect()->route('home')
            ->with(['success' => 'Order placed successfully!', 'order_id' => $orderId]);
    }
}
