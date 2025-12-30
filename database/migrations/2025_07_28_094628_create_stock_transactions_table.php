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
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consumable_asset_id')->constrained('consumable_assets')->onDelete('cascade');
            $table->enum('transaction_type', ['in', 'out']); // Stock In or Stock Out
            $table->integer('quantity'); // Quantity (positive for in, positive for out)
            $table->date('transaction_date'); // Date of transaction
            $table->string('recipient_name')->nullable(); // For stock out - who received it
            $table->text('purpose')->nullable(); // For stock out - purpose/reason
            $table->text('notes')->nullable(); // General notes/keterangan
            $table->integer('stock_before'); // Stock before this transaction
            $table->integer('stock_after'); // Stock after this transaction
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Who made the transaction
            $table->timestamps();

            // Add indexes for better performance
            $table->index(['consumable_asset_id', 'transaction_date']);
            $table->index('transaction_type');
            $table->index('transaction_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
