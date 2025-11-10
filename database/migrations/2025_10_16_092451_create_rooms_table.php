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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_number');
            $table->string('building');
            $table->integer('floor');
            $table->integer('capacity');
            $table->integer('current_occupancy')->default(0);
            $table->json('amenities')->nullable(); // e.g., {"ac": true, "wifi": true}
            $table->enum('status', ['available', 'occupied', 'under_maintenance'])->default('available');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
