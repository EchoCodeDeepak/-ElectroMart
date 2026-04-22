<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('seller_profiles');
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['requested', 'approved', 'processing', 'completed', 'rejected'])->default('requested');
            $table->string('bank_account_holder')->nullable();
            $table->string('bank_account_number', 30)->nullable();
            $table->string('bank_ifsc_code', 11)->nullable();
            $table->string('bank_name')->nullable();
            $table->enum('withdrawal_method', ['bank_transfer', 'upi'])->default('bank_transfer');
            $table->string('transaction_id')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('requested_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['seller_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_withdrawals');
    }
};
