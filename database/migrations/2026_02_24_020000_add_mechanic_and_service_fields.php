<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('mechanic_name')->nullable()->after('admin_notes');
            $table->text('damage_description')->nullable()->after('mechanic_name');
            $table->json('damage_photos')->nullable()->after('damage_description');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->boolean('show_on_homepage')->default(true)->after('is_active');
            $table->string('category')->nullable()->after('show_on_homepage');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['mechanic_name', 'damage_description', 'damage_photos']);
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['show_on_homepage', 'category']);
        });
    }
};
