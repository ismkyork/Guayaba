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
    Schema::create('squad_user', function (Blueprint $table) {
        $table->id();
        
        // Conexión con el Squad
        $table->foreignId('squad_id')->constrained('squads')->cascadeOnDelete();
        
        // Conexión con el Usuario (Miembro)
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
        
        $table->timestamps();

        // Evitar que un usuario se una dos veces al mismo equipo
        $table->unique(['squad_id', 'user_id']); 
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('squad_user');
    }
};
