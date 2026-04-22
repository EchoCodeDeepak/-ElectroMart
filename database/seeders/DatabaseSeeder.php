<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Review;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            HeroBannerSeeder::class,
        ]);

        // Create categories and sample data
        $categoriesData = [
            ['name' => 'Healthcare Industry', 'description' => 'Medical and healthcare components.'],
            ['name' => 'Information Technology', 'description' => 'IT hardware and networking.'],
            ['name' => 'Education & Research', 'description' => 'Educational electronics and research tools.'],
            ['name' => 'Finance & Banking', 'description' => 'POS and payment systems.'],
            ['name' => 'Manufacturing & Automation', 'description' => 'Industrial automation and manufacturing equipment.'],
            ['name' => 'Telecommunications', 'description' => 'Telecom hardware and communication systems.'],
            ['name' => 'Agriculture', 'description' => 'Agricultural technology and equipment.'],
            ['name' => 'Real Estate & Smart Buildings', 'description' => 'Smart building and real estate technology.'],
            ['name' => 'E-commerce & Retail', 'description' => 'E-commerce and retail solutions.'],
            ['name' => 'Hospitality & Tourism', 'description' => 'Hospitality and tourism technology.'],
        ];

        foreach ($categoriesData as $category) {
            \App\Models\Category::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }

        // Factories for more data
        \App\Models\Category::factory(5)->create();
        \App\Models\Product::factory(50)->create();
        \App\Models\User::factory(10)->create();
        \App\Models\Order::factory(20)->create();
    }
}
