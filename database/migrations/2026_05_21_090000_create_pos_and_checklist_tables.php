<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add POS payment fields to bookings table
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'payment_method')) {
                $table->string('payment_method')->default('none'); // 'cash', 'transfer', 'qris', 'none'
            }
            if (!Schema::hasColumn('bookings', 'payment_status')) {
                $table->string('payment_status')->default('unpaid'); // 'unpaid', 'paid'
            }
            if (!Schema::hasColumn('bookings', 'paid_amount')) {
                $table->decimal('paid_amount', 12, 2)->default(0);
            }
            if (!Schema::hasColumn('bookings', 'change_amount')) {
                $table->decimal('change_amount', 12, 2)->default(0);
            }
            if (!Schema::hasColumn('bookings', 'payment_at')) {
                $table->timestamp('payment_at')->nullable();
            }
        });

        // 2. Create booking_checklists table
        Schema::create('booking_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');
            $table->string('fuel_level')->nullable(); // 'E', '1/4', '1/2', '3/4', 'F'
            $table->string('odometer')->nullable();
            $table->text('body_condition')->nullable(); // notes or description
            $table->json('items_checked')->nullable(); // json checklist of components
            $table->text('additional_notes')->nullable();
            $table->longText('customer_signature')->nullable(); // Base64 signature image
            $table->string('inspected_by')->nullable(); // Name of Service Advisor / Mechanic
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_checklists');

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'payment_status',
                'paid_amount',
                'change_amount',
                'payment_at'
            ]);
        });
    }
};
