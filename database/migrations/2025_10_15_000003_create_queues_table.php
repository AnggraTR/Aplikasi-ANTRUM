<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->string('ticket', 50)->unique(); // nomor antrian, misal CS-012
            $table->foreignId('service_id')->constrained('services')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('loket_id')->nullable()->constrained('lokets')->cascadeOnUpdate()->nullOnDelete();
            $table->string('doctor_name', 100)->nullable(); // untuk poliklinik
            $table->string('jaminan', 20)->nullable();      // Umum/Asuransi/BPJS
            $table->string('status', 20)->default('waiting'); // waiting/called/cancelled
            $table->timestamp('called_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->unsignedInteger('recall_count')->default(0);
            $table->timestamps();

            $table->index(['service_id', 'loket_id']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};