<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // Ruang Kelas & Dosen, Perpustakaan, Laboratorium & AI, Inkubator & Kewirausahaan
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->string('status_label')->default('Tersedia');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};