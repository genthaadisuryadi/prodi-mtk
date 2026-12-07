<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prodi_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('prodi_name')->default('S1 Pendidikan Matematika');
            $table->string('university_name')->default('Universitas Catur Insan Cendekia');
            $table->string('tagline_headline');
            $table->text('tagline_subheadline')->nullable();
            $table->string('kaprodi_name')->nullable();
            $table->text('kaprodi_welcome')->nullable();
            $table->string('kaprodi_photo')->nullable();
            $table->string('kaprodi_status_label')->default('Menunggu naskah final Kaprodi');
            $table->text('vision');
            $table->json('missions');
            $table->json('great_values');
            $table->json('governance_pillars');
            $table->string('accreditation_status')->default('BAN-PT (Terakreditasi)');
            $table->string('accreditation_sk')->nullable();
            $table->string('accreditation_certificate_path')->nullable();
            $table->string('address')->default('Jl. Kesambi No. 202, Kota Cirebon, Jawa Barat');
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('operational_hours')->nullable();
            $table->text('maps_embed_url')->nullable();
            $table->json('social_links')->nullable();
            $table->json('pmb_info')->nullable();
            $table->json('quick_links')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prodi_profiles');
    }
};