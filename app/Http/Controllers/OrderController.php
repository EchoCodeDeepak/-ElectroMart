<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Notifications\CustomNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// use Illuminate\Support\Facades\Auth;



class OrderController extends Controller
{
    /**
     * Display a listing of user's orders.
     */
    public function index()
    {
        // dd(Auth::check(), Auth::user());
//         $orders = Order::where('user_id', Auth::id())->get();
// dd($orders);
        $orders = Order::with(['orderItems.product', 'statusHistory'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
            // dd(auth()->check(), auth()->user());
            

        return view('orders.index', compact('orders'));
    }

    /**
     * Display the specified order.
     */
    public function show($id)
    {
        $order = Order::with([
            'orderItems.product.images',
            'statusHistory',
            'payment',
            'user'
        ])
        ->where('user_id', Auth::id())
        ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    /**
     * Cancel an order.
     */
    public function cancel(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if (!$order->canCancel()) {
            return back()->with('error', 'This order cannot be cancelled at this stage.');
        }

        $request->validate([
            'cancel_reason' => 'required|string|max:500',
        ]);

        $order->update(['status' => 'cancelled']);
        
        $order->addStatusHistory(
            'cancelled',
            'Order Cancelled',
            $request->cancel_reason
        );

        // Send notification
        $order->user->notify(new CustomNotification(
            'order',
            '❌ Order Cancelled',
            "Your order #{$order->id} has been cancelled. Reason: {$request->cancel_reason}",
            '/orders/' . $order->id
        ));

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Order cancelled successfully.');
    }

    /**
     * Request return for an order.
     */
    public function return(Request $request, $id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);

        if (!$order->canReturn()) {
            return back()->with('error', 'This order cannot be returned.');
        }

        $request->validate([
            'return_reason' => 'required|string|max:500',
        ]);

        $order->update(['status' => 'returned']);
        
        $order->addStatusHistory(
            'returned',
            'Return Requested',
            $request->return_reason
        );

        // Send notification
        $order->user->notify(new CustomNotification(
            'order',
            '↩️ Return Requested',
            "Your return request for order #{$order->id} has been submitted.",
            '/orders/' . $order->id
        ));

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Return request submitted successfully.');
    }

    /**
     * Get order tracking data (API).
     */
    public function tracking($id)
    {
        $order = Order::with('statusHistory')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'order' => [
                'id' => $order->id,
                'status' => $order->status,
                'current_step' => $order->current_step,
                'progress' => $order->delivery_progress,
                'estimated_delivery' => $order->estimated_delivery_date,
                'status_message' => $order->status_message,
            ],
            'status_history' => $order->statusHistory->map(function ($history) {
                return [
                    'status' => $history->status,
                    'status_name' => $history->status_name,
                    'message' => $history->message,
                    'description' => $history->description,
                    'location' => $history->location,
                    'created_at' => $history->created_at->toIso8601String(),
                ];
            }),
        ]);
    }
}
