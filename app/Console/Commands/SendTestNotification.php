<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\CustomNotification;
use Illuminate\Console\Command;

class SendTestNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notifications:send-test {user_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send a test notification to a user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->argument('user_id');

        if ($userId) {
            $user = User::find($userId);
            if (!$user) {
                $this->error("User with ID {$userId} not found!");
                return;
            }
        } else {
            $user = User::first();
            if (!$user) {
                $this->error("No users found in the database!");
                return;
            }
        }

        $types = ['order', 'payment', 'shipping', 'promo', 'alert', 'message', 'review', 'wishlist'];
        $type = $types[array_rand($types)];

        $user->notify(new CustomNotification(
            $type,
            '🎉 Test Notification',
            'This is a test notification to verify the notification system is working correctly!',
            '/notifications/all'
        ));

        $this->info("✅ Test notification sent to: {$user->name} ({$user->email})");
        $this->info("Type: {$type}");
        $this->info("");
        $this->info("To view the notification:");
        $this->info("1. Log in as {$user->email}");
        $this->info("2. Look for the bell icon 🔔 in the navbar");
        $this->info("3. Click to see your notification");
    }
}
