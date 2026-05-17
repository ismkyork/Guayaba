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
        Schema::create('project_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('squad_id')->constrained('squads')->cascadeOnDelete(); 
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete(); 
            $table->boolean('is_interested')->default(false); 
            $table->enum('status', ['pending', 'accepted_by_client', 'rejected'])->default('pending'); 
            $table->timestamps(); 
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_matches');
    }
};
