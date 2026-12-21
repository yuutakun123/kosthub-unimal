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
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // contoh: WiFi, Kamar Mandi Dalam, AC, Kasur, Lemari, Parkir Motor/Mobil
            $table->string('icon')->nullable(); // emoji atau icon name, contoh: 📶, 🚿, ❄️
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
