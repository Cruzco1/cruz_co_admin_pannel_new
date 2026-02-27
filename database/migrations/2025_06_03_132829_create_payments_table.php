<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('paymentable_id');
            $table->string('paymentable_type');
            $table->double('sub_total', 8, 2);
            $table->double('delivery_charges', 6, 2)->nullable();
            $table->double('discount', 6, 2)->nullable();
            $table->double('admin_commission', 8, 2)->default(0.00);
            $table->double('restaurant_amount', 8, 2)->default(0.00);
            $table->double('driver_amount', 8, 2)->default(0.00);
            $table->double('restaurant_transaction_fee', 8, 2)->default(0.00);
            $table->double('driver_transaction_fee', 8, 2)->default(0.00);
            $table->double('total', 8, 2);
            $table->double('driver_earning', 6, 2);
            $table->double('driver_tip', 6, 2)->nullable();
            $table->enum('payment_mode', ['cash', 'card', 'pos'])->default('card');
            $table->enum('payment_status', ['unpaid', 'paid'])->default('paid');
            $table->integer('payout_amount')->nullable();
            $table->unsignedBigInteger('provider_id')->nullable();
            $table->string('transaction_id')->nullable();
            $table->enum('status', ['pending', 'paid'])->default('pending');
            $table->enum('restaurant_payment', ['pending', 'paid'])->nullable()->default('pending');
            $table->string('restaurant_transaction_id')->nullable();
            $table->enum('driver_payment', ['pending', 'paid'])->default('pending');
            $table->string('driver_transaction_id')->nullable();
            $table->double('service', 6, 2);
            $table->double('tax', 6, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
