<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel history update project per bulan.
     * Setiap bulan AM mengisi update: funnel, status, type order, nilai, skema pembayaran.
     * Constraint UNIQUE (project_id, bulan, tahun) memastikan 1 update per project per bulan.
     */
    public function up(): void
    {
        Schema::create('project_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->foreignId('updated_by')->constrained('users')->restrictOnDelete()->comment('AM yang mengisi update');

            // Periode update
            $table->tinyInteger('bulan')->unsigned()->comment('1-12');
            $table->smallInteger('tahun')->unsigned()->comment('Contoh: 2024');

            // Data funnel & status di MyTens
            $table->string('funnel_mytens', 10)->nullable()->comment('Contoh: F1, F2, F3, F4, F5');
            $table->string('status_project', 50)->nullable()->comment('Contoh: Draft, Prospek, WIN, LOSS, HOLD');

            // Data order update bulan ini
            $table->enum('type_order', ['AO', 'MO', 'RO'])->nullable();
            $table->decimal('nilai_scalling', 18, 2)->nullable()->comment('Nilai jika MO, NULL jika tidak ada');
            $table->string('skema_pembayaran', 50)->nullable()->comment('Contoh: RECURRING, ONE TIME');

            // Catatan tambahan AM
            $table->text('catatan')->nullable();

            $table->timestamps();

            // Satu project hanya boleh 1 update per bulan per tahun
            $table->unique(['project_id', 'bulan', 'tahun'], 'unique_project_period');
            $table->index(['bulan', 'tahun']);
            $table->index('project_id');
            $table->index('status_project');
            $table->index('funnel_mytens');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_updates');
    }
};  