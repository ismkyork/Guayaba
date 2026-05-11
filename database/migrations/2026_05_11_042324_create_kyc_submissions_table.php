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
       Schema::create('kyc_submissions', function (Blueprint $table) {
        $table->id();
        
        // ¿De quién es este documento?
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        // Tipo de documento (Cédula, RIF, Pasaporte, Registro Mercantil)
        $table->string('document_type'); 
        
        // Aquí va el texto con la ruta del archivo Ej: kyc/user_5_cedula.pdf)
        $table->string('document_path'); 
        
        // El estado de la solicitud
        $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
        
        // Si el Admin rechaza el documento, aquí escribe por qué (Ej: "La foto está borrosa")
        $table->text('rejection_reason')->nullable(); 
        
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kyc_submissions');
    }
};
