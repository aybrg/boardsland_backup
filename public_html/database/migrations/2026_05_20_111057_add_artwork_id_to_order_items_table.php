<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 👈 Bdelna 'order_items' b 'orders'
        Schema::table('orders', function (Blueprint $table) { 
            $table->string('item_type')->default('print')->after('product_id');
            $table->unsignedBigInteger('artwork_id')->nullable()->after('product_id');
            
            // N-redou product_id kay-qbel null (7it ila kan artwork maghaykounsh 3ndo product_id)
            $table->unsignedBigInteger('product_id')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['item_type', 'artwork_id']);
        });
    }
};