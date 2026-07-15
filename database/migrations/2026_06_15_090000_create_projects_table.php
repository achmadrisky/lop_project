<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel utama project LOP.
     * Data yang bersifat TETAP disimpan di sini.
     * Data yang berubah per bulan disimpan di tabel project_updates.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Identitas project
            $table->string('id_lop', 30)->unique()->comment('Contoh: S26-200626');
            $table->string('no_lop')->nullable()->comment('Nomor urut dari data asli');

            // Relasi ke master data
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('am_id')->constrained('users')->restrictOnDelete()->comment('Account Manager PIC');
            $table->foreignId('witel_id')->constrained('witels')->restrictOnDelete();
            $table->foreignId('bud_id')->constrained('buds')->restrictOnDelete();
            $table->foreignId('segmen_id')->constrained('segmens')->restrictOnDelete();
            $table->foreignId('strategi_gtm_id')->constrained('strategi_gtm')->restrictOnDelete();

            // Data project (tetap)
            $table->string('nama_project');
            $table->text('detail_layanan')->nullable();

            // Produk digital
            $table->boolean('has_produk_digital')->default(false);
            $table->string('qty_produk_digital')->nullable()->comment('Bandwidth/User');
            $table->decimal('est_rev_digital', 18, 2)->nullable()->comment('NULL jika tidak ada atau tanda -');

            // Data order awal (snapshot saat LOP dibuat)
            $table->enum('type_order_awal', ['AO', 'MO', 'RO'])->nullable()->comment('AO=Add Order, MO=Modify Order, RO=Renewal Order');
            $table->string('detail_mitra')->nullable()->comment('Contoh: TELKOM');
            $table->decimal('nilai_project_mytens', 18, 2)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('id_lop');
            $table->index('am_id');
            $table->index('customer_id');
            $table->index('witel_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};