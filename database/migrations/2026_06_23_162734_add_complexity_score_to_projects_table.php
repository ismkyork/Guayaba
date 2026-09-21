<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Inyectamos la columna permitiendo nulos para no romper los proyectos que ya existen
            $table->integer('complexity_score')->nullable()->after('detailed_requirements');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Ruta de escape en caso de hacer rollback
            $table->dropColumn('complexity_score');
        });
    }
};