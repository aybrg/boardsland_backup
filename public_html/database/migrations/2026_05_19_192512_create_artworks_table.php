<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('artworks', function (Blueprint $table) {
    $table->id();
    $table->foreignId('artist_id')->constrained('users')->onDelete('cascade');
    $table->string('title');
    $table->text('description')->nullable();
    $table->decimal('price', 10, 2);
    $table->string('image_path');
    $table->integer('width')->nullable();
    $table->integer('height')->nullable();
    $table->enum('status', ['available', 'sold'])->default('available');
    $table->timestamps();
});
    }

    public function down()
    {
        Schema::dropIfExists('artworks');
    }
};