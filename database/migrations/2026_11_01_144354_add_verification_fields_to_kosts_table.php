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
            $table->string('foto_ktp')->nullable()->after('no_hp');
            $table->string('bukti_kepemilikan')->nullable()->after('foto_ktp');
            $table->text('catatan_verifikasi')->nullable()->after('bukti_kepemilikan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kosts', function (Blueprint $table) {
            $table->dropColumn(['foto_ktp', 'bukti_kepemilikan', 'catatan_verifikasi']);
        });
    }
};
