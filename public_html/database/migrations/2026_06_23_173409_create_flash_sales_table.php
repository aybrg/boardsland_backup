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
        Schema::create('flash_sales', function (Blueprint $table) {
            $table->id();
            // L-Commande l-asliya li t-annulat
            $table->foreignId('order_id')->constrained()->onDelete('cascade'); 
            
            // T-taman j-jdid dyal l-hmza
            $table->decimal('discounted_price', 10, 2); 
            
            // Wesh baghi t-biyynha f s-site awla la (Par défaut: la)
            $table->boolean('is_published')->default(false); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flash_sales');
    }
};
