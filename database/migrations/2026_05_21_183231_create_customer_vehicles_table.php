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
        Schema::create('customer_vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignUlid('user_id')->constrained()->onDelete('cascade');
            $table->string('license_plate', 20)->index();
            $table->string('brand', 50);
            $table->string('model', 100);
            $table->string('year', 4)->nullable();
            $table->string('engine_number', 50)->nullable();
            $table->string('color', 50)->nullable();
            $table->string('photo')->nullable(); // URL or path for a photo
            $table->timestamps();
        });
        
        // Also add customer_vehicle_id to bookings table
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('customer_vehicle_id')->nullable()->after('user_id')->constrained()->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['customer_vehicle_id']);
            $table->dropColumn('customer_vehicle_id');
        });
        
        Schema::dropIfExists('customer_vehicles');
    }
};
