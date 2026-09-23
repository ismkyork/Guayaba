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
        if (config('database.default') !== 'sqlite' && config('database.default') !== 'testing') {
            DB::statement("ALTER TABLE project_matches MODIFY status VARCHAR(50) DEFAULT 'pending'");
        } else {
             Schema::table("project_matches", function (Blueprint $table) { $table->string("status", 50)->default("pending")->change(); });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config('database.default') !== 'sqlite' && config('database.default') !== 'testing') {
            DB::statement("ALTER TABLE project_matches MODIFY status ENUM('pending', 'accepted_by_client', 'rejected') DEFAULT 'pending'");
        }
    }
    
};
