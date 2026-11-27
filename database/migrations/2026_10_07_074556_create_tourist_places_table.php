<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tourist_places', function (Blueprint $table) {
            $table->id();

            // Category: stay / experience / explore
            $table->string('category')->default('explore');

            // District + Type (NEW)
            $table->string('district', 100)->nullable()->index();
            $table->string('destination_type', 100)->nullable()->index();

            // Basic
            $table->string('name');
            $table->longText('description')->nullable();
            $table->longText('highlights')->nullable();
            $table->longText('things_to_do')->nullable();

            // Location
            $table->string('city')->nullable();
            $table->string('area')->nullable();
            $table->string('state')->default('Odisha');
            $table->string('country')->default('India');

            // Price
            $table->decimal('actual_price', 10, 2)->nullable();
            $table->decimal('discount_price', 10, 2)->nullable();

            // Time
            $table->string('time_taking')->nullable();

            // Stay
            $table->unsignedInteger('stay_days')->nullable();
            $table->unsignedInteger('persons')->nullable();
            $table->text('room_text')->nullable();

            // Availability
            $table->boolean('is_available')->default(true);

            // Activity images
            $table->string('activity_image_1')->nullable();
            $table->string('activity_image_2')->nullable();
            $table->string('activity_image_3')->nullable();

            // Place images
            $table->string('place_image_1')->nullable();
            $table->string('place_image_2')->nullable();
            $table->string('place_image_3')->nullable();
            $table->string('place_image_4')->nullable();
            $table->string('place_image_5')->nullable();

            // Map / other
            $table->text('google_map_link')->nullable();
            $table->longText('nearby_attractions')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('pdf_file')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tourist_places');
    }
};