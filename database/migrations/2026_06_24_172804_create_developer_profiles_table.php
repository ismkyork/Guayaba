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
    Schema::create('developer_profiles', function (Blueprint $table) {
        $table->id();
        // Conectamos este perfil directamente con el usuario
        $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete(); 
        $table->text('bio')->nullable(); // La Biografía
        $table->string('main_role')->nullable(); // Ej: Desarrollador Backend (Laravel)
        $table->string('portfolio_url')->nullable();
        $table->string('github_url')->nullable();
        $table->string('linkedin_url')->nullable();
        $table->json('portfolio_sections')->nullable(); // Secciones dinámicas con enlaces
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('developer_profiles');
    }
};
