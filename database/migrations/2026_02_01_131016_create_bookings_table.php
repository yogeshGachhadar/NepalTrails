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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('package_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->integer('adults');
            $table->integer('children')->default(0);
            $table->date('booking_date');
            $table->date('checkout_date')->nullable();
            $table->enum('payment_option', ['advance', 'full']);
            $table->string('promo_code')->nullable();
            $table->decimal('discount', 8, 2)->default(0);
            $table->decimal('final_amount', 10, 2)->nullable();
            $table->enum('status', ['pending', 'paid', 'cancelled', 'refunded'])->default('pending');
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('amount_charged', 10, 2)->default(0);
            $table->decimal('remaining_amount', 10, 2)->default(0);
            $table->string('transaction_id')->nullable();
            $table->string('payment_gateway')->default('khalti');
            $table->decimal('paid_amount', 10, 2)->nullable();
            $table->timestamp('payment_verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
