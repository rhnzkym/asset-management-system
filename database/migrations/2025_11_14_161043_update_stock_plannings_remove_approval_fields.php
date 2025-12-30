<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update existing pending status to approved
        DB::table('stock_plannings')
            ->where('status', 'pending')
            ->update(['status' => 'approved']);

        // Drop approval-related columns if they exist
        Schema::table('stock_plannings', function (Blueprint $table) {
            if (Schema::hasColumn('stock_plannings', 'approved_by')) {
                $table->dropForeign(['approved_by']);
                $table->dropColumn('approved_by');
            }
            if (Schema::hasColumn('stock_plannings', 'approved_at')) {
                $table->dropColumn('approved_at');
            }
        });

        // Update status enum to remove 'pending'
        DB::statement("ALTER TABLE stock_plannings MODIFY COLUMN status ENUM('approved', 'ordered', 'received', 'cancelled') DEFAULT 'approved'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Add back approval columns
        Schema::table('stock_plannings', function (Blueprint $table) {
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
        });

        // Restore status enum with 'pending'
        DB::statement("ALTER TABLE stock_plannings MODIFY COLUMN status ENUM('pending', 'approved', 'ordered', 'received', 'cancelled') DEFAULT 'pending'");
    }
};
