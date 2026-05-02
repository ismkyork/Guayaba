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
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete(); //[cite: 2]
        $table->string('title'); //[cite: 2]
        $table->text('general_objective'); //[cite: 2]
        $table->text('detailed_requirements')->nullable(); //[cite: 2]
        $table->string('budget_range', 100)->nullable(); //[cite: 2]
        $table->enum('status', ['open', 'matched', 'in_progress', 'completed'])->default('open'); //[cite: 2]
        $table->timestamps(); // Tu SQL sí tiene created_at y updated_at aquí[cite: 2]
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
