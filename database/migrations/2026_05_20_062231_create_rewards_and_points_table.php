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
        // 1. Add points to users table
        if (!Schema::hasColumn('users', 'points')) {
            Schema::table('users', function (Blueprint $table) {
                $table->integer('points')->default(0)->after('email');
            });
        }

        // 2. Create rewards table
        if (!Schema::hasTable('rewards')) {
            Schema::create('rewards', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('points_required');
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // 3. Create point_redemptions table
        if (!Schema::hasTable('point_redemptions')) {
            Schema::create('point_redemptions', function (Blueprint $table) {
                $table->id();
                $table->foreignUlid('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('reward_id')->nullable();
                $table->string('reward_type');
                $table->integer('points_redeemed');
                $table->string('status')->default('pending'); // 'pending', 'claimed'
                $table->string('claim_code')->unique();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('point_redemptions');
        Schema::dropIfExists('rewards');

        if (Schema::hasColumn('users', 'points')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('points');
            });
        }
    }
};
