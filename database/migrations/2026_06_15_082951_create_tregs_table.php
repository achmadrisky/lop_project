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
        // Master TREG (Regional)
        Schema::create('tregs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique()->comment('Contoh: REG-5');
            $table->string('nama');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tregs');
    }
};
