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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('currency', 25)->nullable();
            $table->string('logo')->nullable();
            $table->string('favicon')->nullable();
            $table->longText('privacy_policy')->nullable();
            $table->longText('terms_conditions')->nullable();
            $table->integer('radius');
            $table->string('firebase_api_key', 1000)->nullable();
            $table->string('firebase_server_key', 1000)->nullable();
            $table->string('firebase_database_url')->nullable();
            $table->string('google_api_key', 1000)->nullable();
            $table->string('google_store_link', 1000)->nullable();
            $table->string('apple_store_link', 1000)->nullable();
            $table->string('facebook_link', 1000)->nullable();
            $table->string('twitter_link', 1000)->nullable();
            $table->string('youtube_link', 1000)->nullable();
            $table->string('instagram_link', 1000)->nullable();
            $table->string('order_prefix')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
