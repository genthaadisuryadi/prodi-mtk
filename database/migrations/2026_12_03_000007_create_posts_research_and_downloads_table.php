<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('type', ['berita', 'agenda', 'prestasi_mahasiswa', 'pkm', 'hima'])->default('berita');
            $table->string('status_label')->nullable();
            $table->date('event_date')->nullable();
            $table->string('thumbnail')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('research_works', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('authors')->nullable();
            $table->enum('category', ['publikasi_ilmiah', 'hki', 'ojs_jurnal', 'kerjasama_mou'])->default('publikasi_ilmiah');
            $table->year('year')->nullable();
            $table->string('venue_or_partner')->nullable();
            $table->string('status_label')->nullable(); // misal: "Dalam tahap pengembangan / segera hadir"
            $table->string('external_url')->nullable();
            $table->text('summary')->nullable();
            $table->timestamps();
        });

        Schema::create('academic_documents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->enum('category', ['kalender_akademik', 'panduan_skripsi', 'peraturan_akademik', 'sop_layanan', 'formulir', 'spmi', 'brosur_pmb'])->default('sop_layanan');
            $table->string('status_label')->nullable(); // misal: "Dalam tahap pembaruan"
            $table->string('file_path')->nullable();
            $table->string('external_url')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_documents');
        Schema::dropIfExists('research_works');
        Schema::dropIfExists('posts');
    }
};