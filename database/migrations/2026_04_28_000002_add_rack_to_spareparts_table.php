<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('spareparts', function (Blueprint $table) {
            $table->foreignId('rack_id')->nullable()->constrained('racks')->nullOnDelete()->after('is_active');
            $table->string('rack_position')->nullable()->after('rack_id'); // Posisi detail di rak
        });
    }

    public function down(): void
    {
        Schema::table('spareparts', function (Blueprint $table) {
            $table->dropForeign(['rack_id']);
            $table->dropColumn(['rack_id', 'rack_position']);
        });
    }
};
