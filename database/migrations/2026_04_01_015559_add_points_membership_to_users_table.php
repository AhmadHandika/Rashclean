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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'points')) {
                $table->integer('points')->default(0)->after('password');
            }
            if (!Schema::hasColumn('users', 'membership_level_id')) {
                $table->foreignId('membership_level_id')->nullable()->after('points')
                    ->constrained('membership_levels')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['membership_level_id']);
            $table->dropColumn(['points', 'membership_level_id']);
        });
    }
};
