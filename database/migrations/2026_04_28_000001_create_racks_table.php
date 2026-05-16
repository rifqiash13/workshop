<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('racks', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();          // Kode rak, misal: RAK-A1-L2
            $table->string('name');                    // Nama rak, misal: "Rak A"
            $table->string('row')->nullable();          // Baris: A, B, C...
            $table->string('column')->nullable();       // Kolom: 1, 2, 3...
            $table->tinyInteger('level')->default(1);  // Tingkat: 1, 2, 3
            $table->string('zone')->nullable();         // Zona gudang: Front, Back, Side
            $table->integer('capacity')->default(0);   // Kapasitas max item
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('racks');
    }
};
