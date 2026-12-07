<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('name');
            $table->unsignedTinyInteger('semester')->default(1);
            $table->unsignedTinyInteger('sks')->default(2);
            $table->enum('course_type', ['wajib', 'pilihan'])->default('wajib');
            $table->string('status_label')->default('Belum final');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};