<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lecturers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nidn')->nullable();
            $table->enum('employment_status', ['Dosen Tetap', 'Dosen Tidak Tetap', 'Tenaga Kependidikan'])->default('Dosen Tetap');
            $table->string('expertise_area')->default('Matematika'); // Matematika, Pedagogi, Teknologi Pendidikan & AI, Kewirausahaan Digital
            $table->string('qualification')->nullable();
            $table->text('certifications')->nullable();
            $table->string('photo')->nullable();
            $table->string('sinta_url')->nullable();
            $table->string('scholar_url')->nullable();
            $table->string('scopus_url')->nullable();
            $table->string('orcid_url')->nullable();
            $table->string('status_label')->default('Belum final / sedang diperbarui');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lecturers');
    }
};