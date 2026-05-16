<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'mechanic_id')) {
                $table->foreignId('mechanic_id')->nullable()->constrained('mechanics')->nullOnDelete()->after('admin_notes');
            }
            // we keep this if it needs to be modified, but actually we can just let it be if it's already modified
            // we'll just check if it needs changing
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Mechanic::class);
            $table->dropColumn('mechanic_id');
        });
    }
};
