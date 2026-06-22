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
        // Todo squad nuevo nace con nivel 1 (100 puntos de capacidad máxima)
        $table->integer('max_capacity')->default(100)->after('squad_name');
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
