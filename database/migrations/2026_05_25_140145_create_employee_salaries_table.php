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
        Schema::create('employee_salaries', function (Blueprint $table) {
            $table->id();
            $table->char('user_id', 26);
            $table->string('period'); // e.g. 2026-05
            $table->decimal('base_salary', 12, 2)->default(0); // Gaji Fixed
            $table->decimal('kpi_bonus', 12, 2)->default(0); // Bonus KPI
            $table->decimal('commission', 12, 2)->default(0); // Komisi/Insentif
            $table->decimal('team_bonus', 12, 2)->default(0); // Bonus Tim
            $table->decimal('deductions', 12, 2)->default(0); // Potongan
            $table->decimal('net_salary', 12, 2)->default(0); // Gaji Bersih
            $table->string('status')->default('pending'); // pending, paid
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_salaries');
    }
};
