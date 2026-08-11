<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Kan-zidou 'phone' f l-table 'users'
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
        });

        // 2. Kan-zidou l-liens f l-table 'artist_profiles'
        Schema::table('artist_profiles', function (Blueprint $table) {
            $table->string('portfolio_link')->nullable()->after('rib');
            $table->string('instagram_handle')->nullable()->after('portfolio_link');
        });
    }

    public function down()
    {
        // Bash ila bghina n-tراجعou (rollback) y-tms7ou
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('phone');
        });

        Schema::table('artist_profiles', function (Blueprint $table) {
            $table->dropColumn(['portfolio_link', 'instagram_handle']);
        });
    }
};