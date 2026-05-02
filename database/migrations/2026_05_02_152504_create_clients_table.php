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
    Schema::create('clients', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); //[cite: 2]
        $table->enum('client_type', ['individual', 'company'])->default('individual'); //[cite: 2]
        $table->string('company_name')->nullable(); //[cite: 2]
        $table->string('industry')->nullable(); //[cite: 2]
        $table->text('description')->nullable(); //[cite: 2]
        $table->timestamp('created_at')->nullable(); //[cite: 2]
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
