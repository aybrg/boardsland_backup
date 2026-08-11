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
        Schema::create('orders', function (Blueprint $table) {
    $table->id();
    
    // product_id BIGINT UNSIGNED + FOREIGN KEY ... ON DELETE CASCADE
    $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
    
    $table->string('customer_name');
    $table->string('phone', 50);
    $table->string('city', 100);
    $table->text('address');
    $table->integer('quantity')->default(1);
    $table->enum('status', ['pending', 'confirmed', 'shipped'])->default('pending');
    
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
