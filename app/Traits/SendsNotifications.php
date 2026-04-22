<?php

namespace App\Traits;

use App\Models\User;

trait SendsNotifications
{
    /**
     * Send a notification to a user.
     *
     * @param User $user
     * @param string $type
     * @param string $title
     * @param string $message
     * @param string|null $link
     * @return void
     */
    protected function sendNotification(User $user, string $type, string $title, string $message, ?string $link = null)
    {
        $user->notify(new \App\Notifications\CustomNotification($type, $title, $message, $link));
    }

    /**
     * Send order placed notification.
     */
    protected function notifyOrderPlaced(User $user, $order)
    {
        $this->sendNotification(
            $user,
            'order',
            'Order Placed Successfully!',
            "Your order #{$order->id} has been placed and is being processed.",
            route('orders.show', $order->id)
        );
    }

    /**
     * Send order shipped notification.
     */
    protected function notifyOrderShipped(User $user, $order)
    {
        $this->sendNotification(
            $user,
            'shipping',
            'Your Order Has Been Shipped!',
            "Order #{$order->id} has been shipped and is on its way.",
            route('orders.show', $order->id)
        );
    }

    /**
     * Send order delivered notification.
     */
    protected function notifyOrderDelivered(User $user, $order)
    {
        $this->sendNotification(
            $user,
            'order',
            'Order Delivered!',
            "Order #{$order->id} has been delivered. Enjoy your purchase!",
            route('orders.show', $order->id)
        );
    }

    /**
     * Send payment received notification.
     */
    protected function notifyPaymentReceived(User $user, $order)
    {
        $this->sendNotification(
            $user,
            'payment',
            'Payment Received',
            "Payment of ₹{$order->total} for order #{$order->id} has been received.",
            route('orders.show', $order->id)
        );
    }

    /**
     * Send promo notification.
     */
    protected function notifyPromo(User $user, string $title, string $message, ?string $link = null)
    {
        $this->sendNotification($user, 'promo', $title, $message, $link);
    }

    /**
     * Send alert notification.
     */
    protected function notifyAlert(User $user, string $title, string $message, ?string $link = null)
    {
        $this->sendNotification($user, 'alert', $title, $message, $link);
    }

    /**
     * Broadcast notification to multiple users.
     */
    protected function broadcastToUsers($userIds, string $type, string $title, string $message, ?string $link = null)
    {
        $users = User::whereIn('id', $userIds)->get();
        foreach ($users as $user) {
            $this->sendNotification($user, $type, $title, $message, $link);
        }
    }
}
