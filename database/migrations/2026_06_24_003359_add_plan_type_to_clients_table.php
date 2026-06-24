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
    Schema::table('clients', function (Blueprint $table) {
        // Por defecto todos nacen siendo 'esencial'
        $table->enum('plan_type', ['esencial', 'pro'])->default('esencial')->after('id');
        
        // Campos preparados para cuando conectemos Stripe/PayPal
        $table->string('stripe_customer_id')->nullable();
        $table->string('paypal_subscription_id')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            //
        });
    }
};
