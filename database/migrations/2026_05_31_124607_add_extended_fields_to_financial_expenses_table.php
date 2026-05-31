<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('financial_expenses', function (Blueprint $table) {
            $table->string('sub_category')->nullable()->after('category');
            $table->string('vendor')->nullable()->after('notes');
            $table->string('payment_method')->nullable()->after('vendor'); // cash, transfer, debit
            $table->timestamp('approved_at')->nullable()->after('approved_by_id');
        });
    }

    public function down(): void
    {
        Schema::table('financial_expenses', function (Blueprint $table) {
            $table->dropColumn(['sub_category', 'vendor', 'payment_method', 'approved_at']);
        });
    }
};
