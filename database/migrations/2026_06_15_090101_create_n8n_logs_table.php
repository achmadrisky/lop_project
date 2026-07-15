<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Log setiap kali admin menekan tombol trigger N8N.
     * Menyimpan status respons dari N8N dan siapa yang memicunya.
     */
    public function up(): void
    {
        Schema::create('n8n_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('triggered_by')->constrained('users')->restrictOnDelete();
            $table->string('webhook_url')->comment('URL webhook N8N yang dipanggil');
            $table->json('payload')->nullable()->comment('Data yang dikirim ke N8N');
            $table->integer('response_code')->nullable()->comment('HTTP status code dari N8N');
            $table->text('response_body')->nullable();
            $table->enum('status', ['success', 'failed', 'pending'])->default('pending');
            $table->text('error_message')->nullable();
            $table->timestamp('triggered_at')->useCurrent();
            $table->timestamps();

            $table->index('triggered_by');
            $table->index('status');
            $table->index('triggered_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('n8n_logs');
    }
};