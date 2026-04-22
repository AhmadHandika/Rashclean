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
        if (!Schema::hasTable('membership_levels')) {
            Schema::create('membership_levels', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->integer('min_points');
                $table->integer('max_points')->nullable();
                $table->decimal('discount_percent', 5, 2);
                $table->string('badge_color')->default('#6c757d');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('membership_levels');
    }
};
