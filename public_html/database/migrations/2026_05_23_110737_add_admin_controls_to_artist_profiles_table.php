<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('artist_profiles', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false)->after('bio');
            $table->decimal('balance', 10, 2)->default(0)->after('is_featured');
            $table->json('badges')->nullable()->after('balance');
        });
    }

    public function down(): void
    {
        Schema::table('artist_profiles', function (Blueprint $table) {
            $table->dropColumn(['is_featured', 'balance', 'badges']);
        });
    }
};