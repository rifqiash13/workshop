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
        Schema::create('vehicle_brands', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('vehicle_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('vehicle_models', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_brand_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_type_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // Seed basic types and brands
        DB::table('vehicle_brands')->insert([
            ['name' => 'Honda', 'slug' => 'honda', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Yamaha', 'slug' => 'yamaha', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Suzuki', 'slug' => 'suzuki', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kawasaki', 'slug' => 'kawasaki', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Vespa', 'slug' => 'vespa', 'created_at' => now(), 'updated_at' => now()],
        ]);

        DB::table('vehicle_types')->insert([
            ['name' => 'Matic', 'slug' => 'matic', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bebek (Cub)', 'slug' => 'bebek', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sport', 'slug' => 'sport', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Naked', 'slug' => 'naked', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Trail/Offroad', 'slug' => 'trail', 'created_at' => now(), 'updated_at' => now()],
        ]);
        
        // Seed some common models
        $honda = DB::table('vehicle_brands')->where('slug', 'honda')->first()->id;
        $yamaha = DB::table('vehicle_brands')->where('slug', 'yamaha')->first()->id;
        
        $matic = DB::table('vehicle_types')->where('slug', 'matic')->first()->id;
        $bebek = DB::table('vehicle_types')->where('slug', 'bebek')->first()->id;
        
        DB::table('vehicle_models')->insert([
            ['vehicle_brand_id' => $honda, 'vehicle_type_id' => $matic, 'name' => 'Beat', 'slug' => 'honda-beat', 'created_at' => now(), 'updated_at' => now()],
            ['vehicle_brand_id' => $honda, 'vehicle_type_id' => $matic, 'name' => 'Vario', 'slug' => 'honda-vario', 'created_at' => now(), 'updated_at' => now()],
            ['vehicle_brand_id' => $honda, 'vehicle_type_id' => $bebek, 'name' => 'Supra X', 'slug' => 'honda-supra-x', 'created_at' => now(), 'updated_at' => now()],
            ['vehicle_brand_id' => $yamaha, 'vehicle_type_id' => $matic, 'name' => 'NMAX', 'slug' => 'yamaha-nmax', 'created_at' => now(), 'updated_at' => now()],
            ['vehicle_brand_id' => $yamaha, 'vehicle_type_id' => $matic, 'name' => 'Mio', 'slug' => 'yamaha-mio', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_models');
        Schema::dropIfExists('vehicle_types');
        Schema::dropIfExists('vehicle_brands');
    }
};
