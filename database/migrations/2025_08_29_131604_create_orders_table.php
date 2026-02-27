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
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->string('pickup_address');
            $table->string('pickup_lat');
            $table->string('pickup_long');
            $table->string('pickup_contact_number');
            $table->text('pickup_notes')->nullable();
            $table->string('delivery_address');
            $table->string('delivery_lat');
            $table->string('delivery_long');
            $table->string('delivery_contact_number');
            $table->text('delivery_notes')->nullable();
            $table->float('sub_total', 8, 2);
            $table->float('total', 8, 2);
            $table->float('service_fee', 8, 2);
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('assigned_at')->nullable();
            $table->dateTime('picked_at')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->dateTime('canceled_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->integer('qty')->default(1);
            $table->float('weight', 8, 2)->nullable();
            $table->string('category')->nullable();
            $table->string('status')->default('pending'); // pending, assigned, picked, delivered, canceled, completed
            $table->string('transaction_id')->nullable();
            $table->string('payment_status')->default('unpaid'); // unpaid, paid
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('set null');
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('set null');
            $table->timestamps();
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
