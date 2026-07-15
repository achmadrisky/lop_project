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
        // Master Strategi GTM Model
        Schema::create('strategi_gtm', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique()->comment('Contoh: OWN CHANNEL');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('strategi_gtm');
    }
};
