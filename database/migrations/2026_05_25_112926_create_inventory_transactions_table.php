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
        Schema::create('inventory_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sparepart_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['in', 'out', 'adjustment']);
            $table->integer('quantity'); // The amount added or subtracted (can be negative for adjustment/out)
            $table->integer('balance');  // The total stock after this transaction
            $table->string('reference_number')->nullable(); // e.g. Invoice number, supplier name, etc
            $table->text('notes')->nullable();
            $table->foreignUlid('user_id')->nullable()->constrained()->nullOnDelete(); // The user who made the change
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
