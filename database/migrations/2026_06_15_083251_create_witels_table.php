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
        // Master WITEL (Wilayah Telekomunikasi)
        Schema::create('witels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('treg_id')->constrained('tregs')->cascadeOnDelete();
            $table->string('kode', 30)->unique()->comment('Contoh: SULBAGTENG');
            $table->string('nama');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('witels');
    }
};
