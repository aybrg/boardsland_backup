<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            // Kanzidou tsawira w taman dyal Custom Design
            $table->string('custom_image')->nullable()->after('height');
            $table->decimal('custom_price', 10, 2)->nullable()->after('custom_image');
            
            // Kanrdou product_id yqder ykoun null (7it l'custom design machi produit 3adi)
            $table->unsignedBigInteger('product_id')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['custom_image', 'custom_price']);
        });
    }
};