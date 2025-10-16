<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique(); // misal: cs, kasir, rj, farmasi, lab, rad
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('hours', 50)->nullable();
            $table->string('location', 100)->nullable();
            $table->json('categories')->nullable(); // ["Umum","BPJS","Asuransi/Perusahaan"]
            $table->string('icon', 50)->nullable(); // igd, cs, kasir, rj, dll
            $table->string('gradient', 50)->nullable(); // kelas tailwind gradient
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};