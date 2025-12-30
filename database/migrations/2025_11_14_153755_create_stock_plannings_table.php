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
        Schema::create('stock_plannings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consumable_asset_id')->constrained('consumable_assets')->onDelete('cascade');
            $table->integer('quantity_planned'); // Jumlah yang direncanakan untuk dibeli
            $table->date('planned_date'); // Tanggal rencana pembelian
            $table->enum('status', ['approved', 'ordered', 'received', 'cancelled'])->default('approved');
            $table->decimal('estimated_price', 15, 2)->nullable(); // Estimasi harga
            $table->string('supplier')->nullable(); // Nama supplier
            $table->text('notes')->nullable(); // Catatan
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();

            // Indexes
            $table->index('consumable_asset_id');
            $table->index('status');
            $table->index('planned_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_plannings');
    }
};
