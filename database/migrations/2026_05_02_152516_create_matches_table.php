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
    Schema::create('matches', function (Blueprint $table) {
        $table->id();
        $table->foreignId('squad_id')->constrained('squads')->cascadeOnDelete(); //[cite: 2]
        $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete(); //[cite: 2]
        $table->boolean('is_interested')->default(false); // tinyint(1)[cite: 2]
        $table->enum('status', ['pending', 'accepted_by_client', 'rejected'])->default('pending'); //[cite: 2]
        $table->timestamps(); // Tu SQL sí tiene created_at y updated_at aquí[cite: 2]
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
