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
        $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete(); 
        $table->string('title'); 
        $table->text('general_objective'); 
        $table->text('detailed_requirements')->nullable(); 
        $table->string('budget_range', 100)->nullable(); 
        $table->enum('status', ['open', 'matched', 'in_progress', 'completed'])->default('open'); 
        $table->timestamps();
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
