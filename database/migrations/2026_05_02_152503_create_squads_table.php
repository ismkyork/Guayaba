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
    Schema::create('squads', function (Blueprint $table) {
        $table->id();
        $table->foreignId('leader_user_id')->constrained('users')->cascadeOnDelete(); 
        $table->string('squad_name'); 
        $table->string('specialty'); 
        $table->decimal('reputation_score', 3, 2)->default(0.00); 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('squads');
    }
};
