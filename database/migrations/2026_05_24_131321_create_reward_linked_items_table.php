<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reward_linked_items')) {
            Schema::create('reward_linked_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('reward_id');
                $table->string('linked_type'); // App\Models\Sparepart or App\Models\Service
                $table->unsignedBigInteger('linked_id');
                $table->timestamps();

                $table->foreign('reward_id')->references('id')->on('rewards')->cascadeOnDelete();
            });
        }

        // Migrate existing single linked_item data to the new table
        $rewards = DB::table('rewards')
            ->whereNotNull('linked_type')
            ->whereNotNull('linked_id')
            ->get();

        foreach ($rewards as $reward) {
            DB::table('reward_linked_items')->insertOrIgnore([
                'reward_id'   => $reward->id,
                'linked_type' => $reward->linked_type,
                'linked_id'   => $reward->linked_id,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reward_linked_items');
    }
};
