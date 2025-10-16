<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lokets', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('number'); // nomor loket
            $table->foreignId('service_id')->constrained('services')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('label', 100)->nullable(); // tampilan label (opsional)
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokets');
    }
};