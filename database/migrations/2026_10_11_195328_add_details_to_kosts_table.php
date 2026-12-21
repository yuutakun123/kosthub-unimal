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
        Schema::table('kosts', function (Blueprint $table) {
            $table->text('deskripsi')->nullable();
            $table->string('no_hp')->nullable(); // format nomor WA, contoh 628123456789
            $table->boolean('is_verified')->default(true); // untuk verifikasi admin
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kosts', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'no_hp', 'is_verified']);
        });
    }
};
