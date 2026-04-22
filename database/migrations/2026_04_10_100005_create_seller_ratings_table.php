<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('seller_profiles');
            $table->foreignId('order_id')->constrained();
            $table->foreignId('customer_id')->constrained('users');
            $table->unsignedTinyInteger('rating'); // 1-5
            $table->text('comment')->nullable();
            $table->json('categories')->nullable(); // {'communication': 5, 'shipping': 4, ...}
            $table->boolean('is_verified_purchase')->default(true);
            $table->timestamps();
            $table->unique(['seller_id', 'order_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_ratings');
    }
};
