<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('membership_levels', function (Blueprint $table) {
            if (!Schema::hasColumn('membership_levels', 'min_points')) {
                $table->integer('min_points')->default(0)->after('name');
            }
            if (!Schema::hasColumn('membership_levels', 'max_points')) {
                $table->integer('max_points')->nullable()->after('min_points');
            }
        });
    }

    public function down(): void
    {
        Schema::table('membership_levels', function (Blueprint $table) {
            $table->dropColumn(['min_points', 'max_points']);
        });
    }
};
