
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();


            


            // Customer details
            $table->string('name');
            $table->string('contact');
            $table->string('email')->nullable();
            $table->string('city');

            // Booking details
            $table->unsignedInteger('persons')->default(1);
            $table->date('booking_date');

            // Tourist place details
            $table->foreignId('tourist_place_id')
                ->nullable()
                ->constrained('tourist_places')
                ->nullOnDelete();

            // Snapshot of the place/package at booking time
            $table->string('place_name');
            $table->string('category');
            $table->decimal('price', 10, 2)->nullable();

            // Booking status: pending, confirmed, cancelled
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
