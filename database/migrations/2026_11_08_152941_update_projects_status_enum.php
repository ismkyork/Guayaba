<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modifica el ENUM para incluir 'draft' y ponerlo por defecto
        DB::statement("ALTER TABLE projects MODIFY COLUMN status ENUM('draft', 'open', 'matched', 'in_progress', 'completed') NOT NULL DEFAULT 'draft';");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE projects MODIFY COLUMN status ENUM('open', 'matched', 'in_progress', 'completed') NOT NULL DEFAULT 'open';");
    }
};
