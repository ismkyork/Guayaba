<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Agrega campos legales al perfil de cliente para la generación de contratos PDF.
     */
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->string('nationality')->nullable()->after('description');
            $table->string('address')->nullable()->after('nationality');
            $table->string('id_document')->nullable()->after('address');
        });
    }

    /**
     * Revierte los cambios eliminando los campos legales de la tabla clients.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn(['nationality', 'address', 'id_document']);
        });
    }
};
