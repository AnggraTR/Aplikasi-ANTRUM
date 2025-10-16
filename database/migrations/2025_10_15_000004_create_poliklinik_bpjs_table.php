<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('poliklinik_bpjs', function (Blueprint $table) {
            $table->id();
            $table->string('clinic_slug', 50);       // anak, bedah, saraf, internis, obgyn, mata
            $table->string('clinic_name', 100);      // Poli Anak, Poli Bedah, ...
            $table->string('clinic_icon', 50)->nullable();
            $table->string('clinic_gradient', 50)->nullable();
            $table->string('doctor_name', 100);
            $table->string('schedule', 100)->nullable();
            $table->string('type', 20)->default('BPJS');
            $table->unsignedInteger('quota_total')->default(0);
            $table->unsignedInteger('quota_remaining')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['clinic_slug', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poliklinik_bpjs');
    }
};