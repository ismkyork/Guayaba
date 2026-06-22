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
        Schema::table('project_matches', function (Blueprint $table) {
            // Firmas y control de tiempo
            $table->boolean('client_accepted')->default(false);
            $table->boolean('squad_accepted')->default(false);
            $table->timestamp('negotiation_started_at')->nullable();
            $table->decimal('proposed_price', 10, 2)->nullable(); // Precio acordado 
            $table->integer('proposed_duration_days')->nullable(); //Tiempo de entrega acordado
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_matches', function (Blueprint $table) {
            $table->dropColumn(['client_accepted', 'squad_accepted', 'negotiation_started_at', 'proposed_price', 'proposed_duration_days']);
        });
    }
};
