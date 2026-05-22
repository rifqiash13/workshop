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
        Schema::table('financial_expenses', function (Blueprint $table) {
            $table->string('status')->default('approved'); // pending, approved, rejected
            $table->string('receipt_path')->nullable();
            $table->foreignUlid('approved_by_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('financial_expenses', function (Blueprint $table) {
            $table->dropForeign(['approved_by_id']);
            $table->dropColumn(['status', 'receipt_path', 'approved_by_id']);
        });
    }
};
