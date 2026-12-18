<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            
            // PayPal
            $table->string('paypal_capture_id')->nullable();

            // Stripe
            $table->string('stripe_charge_id')->nullable();

            // PaymentMethod
            $table->enum('payment_method', ['paypal', 'stripe'])->nullable();

            $table->decimal('total', 10, 2);
            $table->enum('refund_status', ['not_refunded', 'refunded'])->default('not_refunded');
            $table->decimal('refunded_amount', 10, 2)->default(0);
            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
