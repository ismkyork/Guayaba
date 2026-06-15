<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('project_matches', function (Blueprint $table) {
            $table->string('status', 50)->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_matches', function (Blueprint $table) {
            // Note: SQLite doesn't natively support dropping columns or complex alters easily via schema,
            // but Laravel wraps it if doctrine/dbal is installed.
            // For this test environment, we'll try to change it back.
            $table->string('status')->default('pending')->change();
        });
    }
    
};
