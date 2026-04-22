<?php

namespace Database\Seeders;

use App\Models\HeroBanner;
use Illuminate\Database\Seeder;

class HeroBannerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Note: Sample banners are commented out since they require actual images.
     * Uncomment and add real images when needed.
     */
    public function run(): void
    {
        // Example banner structure (requires actual image upload):
        /*
        HeroBanner::create([
            'title' => 'Premium Wireless Headphones',
            'description' => 'Immerse yourself in crystal-clear audio with our flagship noise-cancelling headphones.',
            'image' => 'hero-banners/headphones.jpg', // Upload this image
            'category' => 'Electronics',
            'badge_text' => 'Free Shipping',
            'price' => 7999.00,
            'old_price' => 15999.00,
            'discount' => 50,
            'button_text' => 'Shop Now',
            'button_link' => '/shop',
            'status' => 'active',
            'position' => 1,
            'end_time' => now()->addDays(7),
        ]);
        */

        // No default banners - admin should add banners with real images
    }
}
