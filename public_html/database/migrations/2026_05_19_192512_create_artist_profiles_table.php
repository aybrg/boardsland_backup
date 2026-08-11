<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('artist_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Kay-tmsse7 l-profile ila tmsse7 l-user
            $table->text('bio')->nullable();
            $table->string('rib')->nullable(); // 👈 Ha l-RIB li hderna 3lih
            $table->json('portfolio_images')->nullable(); // Dok 3 tsawer d-l'inscription
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('artist_profiles');
    }
};