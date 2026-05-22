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
        Schema::table('mechanics', function (Blueprint $table) {
            $table->string('ktp_number')->nullable()->after('phone');
            $table->text('address')->nullable()->after('ktp_number');
            $table->string('emergency_contact_name')->nullable()->after('address');
            $table->string('emergency_contact_phone')->nullable()->after('emergency_contact_name');
            $table->date('birth_date')->nullable()->after('emergency_contact_phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mechanics', function (Blueprint $table) {
            $table->dropColumn([
                'ktp_number',
                'address',
                'emergency_contact_name',
                'emergency_contact_phone',
                'birth_date'
            ]);
        });
    }
};
