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
        Schema::create('driver_payments', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->foreignId('driver_id')->constrained()->onDelete('cascade'); // Foreign key to drivers table
            $table->double('payout_amount', 10, 2)->unsigned()->default(0.00);
            $table->string('transaction_id')->nullable();
            $table->enum('status', ['pending', 'paid'])->default('pending');
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('driver_payments');
    }
};
