<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Kanzidou width w height li khtar l'client f l'commande dyalo
            $table->integer('width')->nullable()->after('quantity');
            $table->integer('height')->nullable()->after('width');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['width', 'height']);
        });
    }
};