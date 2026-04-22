<?php

namespace App\Http\Controllers\Seller;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display seller's orders
     */
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;

        // Get all orders that contain products from this seller
        $orderIds = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.seller_id', auth()->id())
            ->pluck('order_items.order_id');

        $query = Order::whereIn('id', $orderIds)->with('user', 'orderItems.product');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->has('from') && $request->has('to')) {
            $query->whereBetween('created_at', [
                $request->from . ' 00:00:00',
                $request->to . ' 23:59:59'
            ]);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('seller.orders.index', compact('orders', 'seller'));
    }

    /**
     * Display a specific order
     */
    public function show(Order $order)
    {
        $seller = auth()->user()->seller;

        // Check if seller has products in this order
        $sellerItems = $order->orderItems()
            ->whereHas('product', function($q) {
                $q->where('seller_id', auth()->id());
            })
            ->with('product')
            ->get();

        if ($sellerItems->isEmpty()) {
            abort(403, 'You do not have access to this order.');
        }

        $earnings = $order->sellerEarnings()
            ->where('seller_id', $seller->id)
            ->get();

        return view('seller.orders.show', compact('order', 'sellerItems', 'earnings', 'seller'));
    }

    /**
     * Update order status (seller fulfillment)
     */
    public function updateStatus(Request $request, Order $order)
    {
        $seller = auth()->user()->seller;

        // Verify seller has products in this order
        $sellerItems = $order->orderItems()
            ->whereHas('product', function($q) {
                $q->where('seller_id', auth()->id());
            })
            ->count();

        if ($sellerItems === 0) {
            abort(403, 'You do not have access to this order.');
        }

        $validated = $request->validate([
            'status' => 'required|in:processing,packed,shipped,out_for_delivery,delivered',
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => $validated['status']]);
        $order->addStatusHistory($validated['status'], 'Status updated by seller');

        // If delivered, mark earnings as completed
        if ($validated['status'] === 'delivered') {
            $order->sellerEarnings()
                ->where('seller_id', $seller->id)
                ->where('status', '!=', 'completed')
                ->update(['status' => 'completed']);
        }

        return back()->with('success', 'Order status updated to ' . ucfirst($validated['status']));
    }

    /**
     * Generate invoice for order items from this seller
     */
    public function invoice(Order $order)
    {
        $seller = auth()->user()->seller;

        $sellerItems = $order->orderItems()
            ->whereHas('product', function($q) {
                $q->where('seller_id', auth()->id());
            })
            ->with('product')
            ->get();

        if ($sellerItems->isEmpty()) {
            abort(403);
        }

        $total = $sellerItems->sum(function($item) {
            return $item->price * $item->quantity;
        });

        return view('seller.orders.invoice', compact('order', 'sellerItems', 'total', 'seller'));
    }
}
