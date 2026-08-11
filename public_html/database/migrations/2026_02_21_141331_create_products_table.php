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
        Schema::create('products', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('description')->nullable(); // TEXT
    $table->decimal('price', 10, 2); // DECIMAL(10,2) NOT NULL
    $table->string('image')->nullable(); // VARCHAR(255)
    
    // category_id BIGINT UNSIGNED + FOREIGN KEY ... ON DELETE SET NULL
    $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
    
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
