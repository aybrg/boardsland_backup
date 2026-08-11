<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // N-zidou 'role' ghir ila makantch déjà kayna
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user'); 
            }
            
            // N-zidou 'artist_status' 7it hadi akid makaynash
            if (!Schema::hasColumn('users', 'artist_status')) {
                $table->string('artist_status')->nullable(); 
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            if (Schema::hasColumn('users', 'artist_status')) {
                $table->dropColumn('artist_status');
            }
        });
    }
};