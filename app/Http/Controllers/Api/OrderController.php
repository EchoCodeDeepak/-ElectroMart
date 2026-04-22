<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\RazorpayPayment; // Optional model
use App\Notifications\CustomNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        $orders = Order::with(['user', 'orderItems.product', 'payment'])->where('user_id', request()->user()->id)->latest()->paginate(10);

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'total_amount' => 0,
                'status' => 'pending',
            ]);

            $total = 0;
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $price = $product->price * $item['quantity'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);
                $total += $price;
            }

            $order->update(['total_amount' => $total]);

            DB::commit();

            // Send notification to user
            $user = $request->user();
            $user->notify(new CustomNotification(
                'order',
                '🎉 Order Placed Successfully!',
                "Your order #{$order->id} has been placed. Total: ₹" . number_format($total, 2),
                '/orders/' . $order->id
            ));

            $order->load(['orderItems.product', 'payment']);

            return response()->json($order, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Order creation failed'], 422);
        }
    }

    public function show(Order $order)
    {
        if ($order->user_id !== request()->user()->id) {
            abort(403);
        }

        $order->load(['orderItems.product', 'payment']);

        return response()->json($order);
    }

    public function payWithRazorpay(Request $request, Order $order)
    {
        if ($order->user_id !== $request->user()->id || $order->status !== 'pending') {
            abort(403);
        }

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        $razorpayOrder = $api->order->create([
            'receipt' => 'order_' . $order->id,
            'amount' => $order->total_amount * 100, // paise
            'currency' => 'INR',
            'payment_capture' => 1,
        ]);

        return response()->json([
            'razorpay_order_id' => $razorpayOrder['id'],
            'amount' => $razorpayOrder['amount'],
        ]);
    }
}
