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
        $table->foreignId('leader_user_id')->constrained('users')->cascadeOnDelete(); //[cite: 2]
        $table->string('squad_name'); //[cite: 2]
        $table->string('specialty'); //[cite: 2]
        $table->decimal('reputation_score', 3, 2)->default(0.00); //[cite: 2]
        $table->timestamp('created_at')->nullable(); //[cite: 2]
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
