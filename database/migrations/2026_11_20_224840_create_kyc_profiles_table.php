<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('kyc_profiles')) {
            Schema::create('kyc_profiles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->date('birth_date')->nullable();
                $table->string('domicile')->nullable();
                $table->string('city', 100)->nullable();
                $table->string('postal_code', 20)->nullable();
                $table->string('document_type', 50)->nullable();
                $table->string('document_number', 50)->nullable()->index();
                $table->string('document_photo_path')->nullable();
                $table->string('face_photo_path')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Revierte la migración eliminando la tabla kyc_profiles.
     */
    public function down(): void
    {
        Schema::dropIfExists('kyc_profiles');
    }
};