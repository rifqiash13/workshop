<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // Seed initial data based on previous constants
        $categories = [
            ['name' => 'Servis Ringan', 'slug' => 'service_ringan'],
            ['name' => 'Servis Rutin', 'slug' => 'servis_rutin'],
            ['name' => 'Perawatan CVT', 'slug' => 'perawatan_cvt'],
            ['name' => 'Pelumasan (Ganti Oli)', 'slug' => 'pelumasan'],
            ['name' => 'Tune Up & Injeksi', 'slug' => 'tune_up'],
            ['name' => 'Pengereman', 'slug' => 'pengereman'],
            ['name' => 'Perbaikan Berat', 'slug' => 'perbaikan_berat'],
            ['name' => 'Lainnya', 'slug' => 'lainnya'],
        ];

        foreach ($categories as $cat) {
            $cat['created_at'] = now();
            $cat['updated_at'] = now();
            DB::table('service_categories')->insert($cat);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_categories');
    }
};
