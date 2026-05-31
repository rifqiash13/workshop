<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_ledger', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('ref_type')->default('manual'); // booking, expense, salary, manual
            $table->string('ref_id')->nullable(); // FK to source table
            $table->string('transaction_code')->unique(); // TRX-2024-001
            $table->string('category'); // COA category
            $table->string('sub_category')->nullable();
            $table->text('description')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('vehicle_info')->nullable();
            $table->string('payment_method')->nullable(); // cash, transfer, debit, credit
            $table->decimal('debit', 15, 2)->default(0);   // uang masuk
            $table->decimal('credit', 15, 2)->default(0);  // uang keluar
            $table->decimal('running_balance', 15, 2)->default(0);
            $table->foreignUlid('recorded_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('transaction_date');
            $table->boolean('is_void')->default(false);
            $table->string('void_reason')->nullable();
            $table->foreignUlid('voided_by_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('voided_at')->nullable();
            $table->timestamps();

            $table->index(['transaction_date', 'category']);
            $table->index(['ref_type', 'ref_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_ledger');
    }
};
