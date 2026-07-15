<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel Corporate Customer (CC) — data pelanggan korporat.
     * NIPNAS adalah nomor identitas pelanggan di sistem Telkom.
     */
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('nipnas', 20)->unique()->comment('Nomor identitas pelanggan di sistem Telkom');
            $table->string('nama_cc')->comment('Nama Corporate Customer');
            $table->text('alamat')->nullable();
            $table->string('pic_name')->nullable()->comment('Person In Charge pelanggan');
            $table->string('pic_phone', 20)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('nipnas');
            $table->index('nama_cc');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};