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
        Schema::table('consumable_assets', function (Blueprint $table) {
            $table->integer('minimum_stok')->default(0)->after('stok_saat_ini'); // Minimum stock threshold
            $table->integer('reorder_point')->default(0)->after('minimum_stok'); // Reorder point for planning
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consumable_assets', function (Blueprint $table) {
            $table->dropColumn(['minimum_stok', 'reorder_point']);
        });
    }
};
