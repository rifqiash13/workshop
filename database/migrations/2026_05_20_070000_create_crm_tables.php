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
        // 1. Customer Feedbacks / CRM Feedback Table
        if (!Schema::hasTable('customer_feedbacks')) {
            Schema::create('customer_feedbacks', function (Blueprint $table) {
                $table->id();
                $table->char('user_id', 26)->nullable();
                $table->unsignedBigInteger('booking_id')->nullable();
                $table->string('customer_name');
                $table->integer('rating');
                $table->text('comments');
                $table->text('complaint')->nullable();
                $table->text('response')->nullable();
                $table->string('status')->default('pending'); // pending, resolved, ignored
                $table->timestamps();

                $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
                $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('set null');
            });
        }

        // 2. CRM Broadcast Campaigns Table
        if (!Schema::hasTable('crm_broadcasts')) {
            Schema::create('crm_broadcasts', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('message');
                $table->string('target_type')->default('all'); // all, active_customers, inactive_customers
                $table->char('sent_by', 26);
                $table->integer('sent_count')->default(0);
                $table->timestamps();

                $table->foreign('sent_by')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // 3. Mechanic Salaries Table
        if (!Schema::hasTable('mechanic_salaries')) {
            Schema::create('mechanic_salaries', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('mechanic_id');
                $table->string('period'); // e.g., '2026-05'
                $table->decimal('base_salary', 12, 2)->default(0.00);
                $table->decimal('service_commissions', 12, 2)->default(0.00);
                $table->decimal('bonus', 12, 2)->default(0.00);
                $table->decimal('deductions', 12, 2)->default(0.00);
                $table->decimal('net_salary', 12, 2)->default(0.00);
                $table->string('status')->default('pending'); // pending, paid
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();

                $table->foreign('mechanic_id')->references('id')->on('mechanics')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mechanic_salaries');
        Schema::dropIfExists('crm_broadcasts');
        Schema::dropIfExists('customer_feedbacks');
    }
};
