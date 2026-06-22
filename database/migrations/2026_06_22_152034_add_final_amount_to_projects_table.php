<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            // Agregamos un número decimal exacto (ej: 1500.50). 
            // Nullable porque al principio no hay un precio fijo, solo el rango.
            $table->decimal('final_amount', 10, 2)->nullable()->after('budget_range');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn('final_amount');
        });
    }
};