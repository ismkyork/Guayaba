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
        // Alteración de columna
        DB::statement("ALTER TABLE project_matches MODIFY status VARCHAR(50) DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // En caso de rollback se regresa la columna anterior
        DB::statement("ALTER TABLE project_matches MODIFY status ENUM('pending', 'accepted_by_client', 'rejected') DEFAULT 'pending'");
    }
    
};
