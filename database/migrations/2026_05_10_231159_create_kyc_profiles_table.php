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
        Schema::create('kyc_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Los nuevos campos exactos del Frontend
            $table->date('birth_date'); // Fecha de nacimiento
            $table->string('domicile'); // Domicilio
            $table->string('city'); // Ciudad
            $table->string('postal_code')->nullable(); // Código postal (Opcional)
            
            // Datos del documento
            $table->string('document_type'); // Tipo (Cédula, Pasaporte, etc)
            $table->string('document_number'); // Número de documento
            $table->string('document_photo_path'); // Ruta de la foto del documento
            $table->string('face_photo_path'); // Ruta de la foto de la cara
            
            $table->timestamps();
        });
    }
};
