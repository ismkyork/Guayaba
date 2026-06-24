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
        Schema::table('squads', function (Blueprint $table) {
            $table->string('logo_path')->nullable()->after('squad_name');
            
            // Ojo: Si ya tenías un campo 'description' de antes, puedes omitir esta línea. 
            // Si no lo tenías, déjala para que se cree.
            $table->text('description')->nullable()->after('logo_path'); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('squads', function (Blueprint $table) {
            //
        });
    }
};
