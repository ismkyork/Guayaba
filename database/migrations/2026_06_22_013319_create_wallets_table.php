<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('wallets', function (Blueprint $table) {
        $table->id();
        // Puede pertenecer a un User (Cliente) o a un Squad
        $table->morphs('walletable'); 
        
        // Usamos decimal para precisión financiera (ej. 9999999.99)
        $table->decimal('balance_available', 10, 2)->default(0);
        $table->decimal('balance_held', 10, 2)->default(0); // El dinero en Escrow
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
