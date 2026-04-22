<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Notifications\CustomNotification;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        abort_if(!auth()->user()->can('view orders'), 403);

        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        abort_if(!auth()->user()->can('view orders'), 403);

        $order->load('user', 'orderItems.product', 'payment', 'statusHistory');
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        abort_if(!auth()->user()->can('update order'), 403);

        return view('admin.orders.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        abort_if(!auth()->user()->can('update order'), 403);

        $request->validate([
            'status' => 'required|in:placed,confirmed,processing,packed,shipped,out_for_delivery,delivered,cancelled,returned',
        ]);

        $oldStatus = $order->status;
        $newStatus = $request->status;

        $order->update(['status' => $newStatus]);

        $statusMessages = [
            'placed' => 'Order has been placed by customer.',
            'confirmed' => 'Order has been confirmed and is being processed.',
            'processing' => 'Order is being processed.',
            'packed' => 'Order has been packed and ready for shipment.',
            'shipped' => 'Order has been shipped via courier.',
            'out_for_delivery' => 'Order is out for delivery.',
            'delivered' => 'Order has been delivered successfully.',
            'cancelled' => 'Order has been cancelled.',
            'returned' => 'Return request has been processed.',
        ];

        $order->addStatusHistory(
            $newStatus,
            $statusMessages[$newStatus] ?? 'Status updated.',
            $request->notes ?? null,
            $request->location ?? null
        );

        if (in_array($newStatus, ['shipped', 'out_for_delivery']) && !$order->estimated_delivery) {
            $daysToDeliver = $newStatus === 'shipped' ? 4 : 1;
            $order->update(['estimated_delivery' => now()->addDays($daysToDeliver)]);
        }

        if ($order->user) {
            $this->sendStatusNotification($order, $oldStatus, $newStatus);
        }

        return redirect()->route('admin.orders.index')->with('success', 'Order status updated successfully.');
    }

    /**
     * Send notification based on order status.
     */
    private function sendStatusNotification(Order $order, string $oldStatus, string $newStatus)
    {
        $user = $order->user;
        $orderId = $order->id;
        $orderLink = '/orders/' . $order->id;

        $notifications = [
            'placed' => [
                'icon' => 'fa-shopping-cart',
                'title' => '📋 Order Received',
                'message' => "Your order #{$orderId} has been received and is pending review.",
            ],
            'confirmed' => [
                'icon' => 'fa-check-circle',
                'title' => '✅ Order Confirmed',
                'message' => "Your order #{$orderId} has been confirmed and is being processed.",
            ],
            'processing' => [
                'icon' => 'fa-cog',
                'title' => '⚙️ Order Processing',
                'message' => "Your order #{$orderId} is now being processed.",
            ],
            'packed' => [
                'icon' => 'fa-box',
                'title' => '📦 Order Packed',
                'message' => "Your order #{$orderId} has been packed and ready for shipment.",
            ],
            'shipped' => [
                'icon' => 'fa-truck',
                'title' => '🚚 Order Shipped!',
                'message' => "Great news! Your order #{$orderId} has been shipped and is on its way.",
            ],
            'out_for_delivery' => [
                'icon' => 'fa-shipping-fast',
                'title' => '🚛 Out for Delivery!',
                'message' => "Your order #{$orderId} is out for delivery today!",
            ],
            'delivered' => [
                'icon' => 'fa-home',
                'title' => '✅ Order Delivered',
                'message' => "Your order #{$orderId} has been delivered! We hope you love your purchase.",
            ],
            'cancelled' => [
                'icon' => 'fa-times-circle',
                'title' => '❌ Order Cancelled',
                'message' => "Your order #{$orderId} has been cancelled. If you have questions, please contact support.",
            ],
            'returned' => [
                'icon' => 'fa-undo',
                'title' => '↩️ Return Processed',
                'message' => "Your return request for order #{$orderId} has been processed.",
            ],
        ];

        if (isset($notifications[$newStatus])) {
            $user->notify(new CustomNotification(
                'order',
                $notifications[$newStatus]['title'],
                $notifications[$newStatus]['message'],
                $orderLink
            ));
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        abort_if(!auth()->user()->can('update order'), 403);

        if ($order->status !== 'cancelled') {
            return redirect()->route('admin.orders.index')->with('error', 'Only cancelled orders can be deleted.');
        }

        $order->delete();

        return redirect()->route('admin.orders.index')->with('success', 'Order deleted successfully.');
    }
}
