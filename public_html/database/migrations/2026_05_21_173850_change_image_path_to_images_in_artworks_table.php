<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('artworks', function (Blueprint $table) {
            // N-7iydou column qdim w n-zidou column jdid JSON
            $table->dropColumn('image_path');
            $table->json('images')->nullable()->after('height');
        });
    }

    public function down(): void
    {
        Schema::table('artworks', function (Blueprint $table) {
            $table->dropColumn('images');
            $table->string('image_path')->after('height');
        });
    }
};