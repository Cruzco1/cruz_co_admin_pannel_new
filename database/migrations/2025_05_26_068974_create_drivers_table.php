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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id(); // bigint unsigned auto_increment
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('front_licence_image')->nullable();
            $table->string('back_licence_image')->nullable();
            $table->string('status', 100)->default('offline');
            $table->boolean('approved')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
