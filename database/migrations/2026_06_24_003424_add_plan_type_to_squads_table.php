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
    Schema::table('squads', function (Blueprint $table) {
        $table->enum('plan_type', ['esencial', 'pro'])->default('esencial')->after('squad_name');
        
        $table->string('stripe_customer_id')->nullable();
        $table->string('paypal_subscription_id')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('squads', function (Blueprint $table) {
            //
        });
    }
};
