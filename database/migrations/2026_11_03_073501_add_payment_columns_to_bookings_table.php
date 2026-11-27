<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            // URL mein id ki jagah ye random code use hoga (guess nahi hota)
            if (!Schema::hasColumn('bookings', 'public_id')) {
                $table->uuid('public_id')->nullable()->unique();
            }

            if (!Schema::hasColumn('bookings', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable();
            }

            // Total payable amount (price x persons)
            if (!Schema::hasColumn('bookings', 'amount')) {
                $table->decimal('amount', 10, 2)->nullable();
            }

            // unpaid / paid / failed
            if (!Schema::hasColumn('bookings', 'payment_status')) {
                $table->string('payment_status', 20)->default('unpaid')->index();
            }

            if (!Schema::hasColumn('bookings', 'razorpay_order_id')) {
                $table->string('razorpay_order_id')->nullable();
            }

            if (!Schema::hasColumn('bookings', 'razorpay_payment_id')) {
                $table->string('razorpay_payment_id')->nullable();
            }

            if (!Schema::hasColumn('bookings', 'razorpay_signature')) {
                $table->string('razorpay_signature')->nullable();
            }

            if (!Schema::hasColumn('bookings', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropUnique(['public_id']);
            $table->dropIndex(['payment_status']);

            $table->dropColumn([
                'public_id',
                'amount',
                'payment_status',
                'razorpay_order_id',
                'razorpay_payment_id',
                'razorpay_signature',
                'paid_at',
            ]);
        });
    }
};