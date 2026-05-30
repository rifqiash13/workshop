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
        Schema::table('customer_feedbacks', function (Blueprint $table) {
            $table->integer('mechanic_rating')->nullable()->after('comments');
            $table->text('mechanic_comments')->nullable()->after('mechanic_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_feedbacks', function (Blueprint $table) {
            $table->dropColumn(['mechanic_rating', 'mechanic_comments']);
        });
    }
};
