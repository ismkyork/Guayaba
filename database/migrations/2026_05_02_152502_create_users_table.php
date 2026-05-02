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
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name'); //[cite: 2]
        $table->string('last_name'); //[cite: 2]
        $table->string('email')->unique(); //[cite: 2]
        $table->string('password'); //[cite: 2]
        $table->boolean('kyc_verified')->default(false); // tinyint(1)[cite: 2]
        $table->timestamp('created_at')->nullable(); // Tu SQL solo tiene created_at[cite: 2]
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
