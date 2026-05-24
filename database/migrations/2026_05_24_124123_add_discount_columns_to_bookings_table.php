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
        Schema::table('bookings', function (Blueprint $table) {
            $table->decimal('discount_amount', 12, 2)->default(0)->after('grand_total');
            $table->foreignId('reward_claim_id')->nullable()->after('discount_amount')->constrained('reward_claims')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['reward_claim_id']);
            $table->dropColumn(['discount_amount', 'reward_claim_id']);
        });
    }
};
