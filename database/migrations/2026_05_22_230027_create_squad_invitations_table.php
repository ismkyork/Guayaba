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
        Schema::create('squad_invitations', function (Blueprint $table) {
            $table->id();
            // Si el squad se borra, las invitaciones pendientes también
            $table->foreignId('squad_id')->constrained()->cascadeOnDelete();
            $table->string('email');
            //Token para la invitación de correo
            $table->string('token')->unique();
            //Status de la invitación
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('squad_invitations');
    }
};
