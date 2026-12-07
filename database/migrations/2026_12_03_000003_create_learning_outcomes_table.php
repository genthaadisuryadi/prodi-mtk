<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_outcomes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // CPL01 - CPL06
            $table->string('aspect'); // Sikap, Pengetahuan, Keterampilan Umum, Keterampilan Khusus
            $table->string('reference_framework')->nullable(); // SN-Dikti, KKNI Level 6, I-MES
            $table->text('description');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_outcomes');
    }
};