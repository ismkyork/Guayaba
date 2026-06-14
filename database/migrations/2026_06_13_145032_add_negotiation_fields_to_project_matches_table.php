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
        Schema::table('project_matches', function (Blueprint $table) {
            $table->boolean('client_accepted')->default(false);
            $table->boolean('squad_accepted')->default(false);
            $table->timestamp('negotiation_started_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_matches', function (Blueprint $table) {
            $table->dropColumn(['client_accepted', 'squad_accepted', 'negotiation_started_at']);
        });
    }
};
