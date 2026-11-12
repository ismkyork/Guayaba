<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   /**
     * Agrega la fecha de expiración del ciclo de facturación Pro en clientes y squads.
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->timestamp('pro_ends_at')->nullable()->after('paypal_subscription_id');
        });

        Schema::table('squads', function (Blueprint $table) {
            $table->timestamp('pro_ends_at')->nullable()->after('paypal_subscription_id');
        });
    }

    /**
     * Revierte los cambios eliminando la columna pro_ends_at.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('pro_ends_at');
        });

        Schema::table('squads', function (Blueprint $table) {
            $table->dropColumn('pro_ends_at');
        });
    }
};
