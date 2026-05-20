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
            $table->string('booking_code')->unique();
            $table->foreignUlid('user_id')->constrained()->onDelete('cascade');
            $table->string('vehicle_type'); // Motor type
            $table->string('vehicle_brand');
            $table->string('vehicle_year')->nullable();
            $table->string('license_plate');
            $table->text('complaint'); // Keluhan
            $table->date('booking_date');
            $table->time('booking_time');
            $table->boolean('pickup_delivery')->default(false); // Antar jemput
            $table->string('pickup_address')->nullable();
            $table->decimal('pickup_distance_km', 8, 2)->nullable(); // Jarak dalam KM
            $table->decimal('pickup_cost_per_km', 10, 2)->nullable(); // Biaya per KM
            $table->decimal('pickup_total_cost', 12, 2)->nullable(); // Total biaya antar jemput
            $table->decimal('service_total', 12, 2)->default(0);
            $table->decimal('sparepart_total', 12, 2)->default(0);
            $table->decimal('grand_total', 12, 2)->default(0);
            $table->enum('status', [
                'pending',
                'confirmed',
                'pickup_on_the_way',
                'vehicle_picked_up',
                'checking',
                'in_progress',
                'waiting_sparepart',
                'almost_done',
                'completed',
                'delivery_on_the_way',
                'delivered',
                'cancelled'
            ])->default('pending');
            $table->text('admin_notes')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
