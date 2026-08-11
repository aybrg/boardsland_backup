<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            // Kanzidou base_width w base_height
            $table->integer('base_width')->nullable()->after('price'); 
            $table->integer('base_height')->nullable()->after('base_width');
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['base_width', 'base_height']);
        });
    }
};