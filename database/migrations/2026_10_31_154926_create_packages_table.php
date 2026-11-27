<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();

            // Type: Temple, Heritage, Beach, Museum ...
            $table->string('package_type', 100)->index();

            // Card ke upar chhota label, jaise "Odisha Tour 01"
            $table->string('tag_label')->nullable();

            $table->string('title');

            // Bhubaneswar→Puri→Konark→Pipili
            $table->string('route_text')->nullable();

            // 4 days / 3 nights
            $table->string('duration')->nullable();

            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();

            // Location
            $table->string('location')->nullable();
            $table->string('area')->nullable();
            $table->string('district', 100)->nullable()->index();
            $table->string('contact_no', 50)->nullable();

            // Price: CHAR/STRING field (text jaisa likha jaye waisa hi dikhega)
            $table->string('old_price')->nullable();   // up to ₹9,499
            $table->string('price')->nullable();       // ₹7,999
            $table->string('price_note')->nullable();  // Estimated price / person

            // 4 images
            $table->string('image_1')->nullable();
            $table->string('image_2')->nullable();
            $table->string('image_3')->nullable();
            $table->string('image_4')->nullable();

            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};