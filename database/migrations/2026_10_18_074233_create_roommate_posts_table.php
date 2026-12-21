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
        Schema::create('roommate_posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('tipe_gender', ['putra', 'putri']);
            $table->string('judul');
            $table->string('kampus_jurusan');
            $table->decimal('budget_patungan', 12, 2);
            $table->string('lokasi_diinginkan')->default('Sekitar Kampus Unimal');
            $table->text('kriteria');
            $table->string('no_wa')->nullable();
            $table->enum('status', ['mencari', 'sudah_dapat'])->default('mencari');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roommate_posts');
    }
};
