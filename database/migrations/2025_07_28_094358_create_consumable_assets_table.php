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
        Schema::create('consumable_assets', function (Blueprint $table) {
            $table->id();
            $table->string('nama_barang', 255); // Item Name
            $table->string('kode_barang', 50)->unique(); // Item Code (HBSP-001, etc.)
            $table->string('satuan', 50); // Unit (box, pcs, rim, etc.)
            $table->integer('stok_awal')->default(0); // Initial Stock
            $table->integer('stok_saat_ini')->default(0); // Current Stock (calculated)
            $table->text('deskripsi')->nullable(); // Description
            $table->boolean('is_active')->default(true); // For soft delete
            $table->timestamps();

            // Add indexes for better performance
            $table->index('kode_barang');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consumable_assets');
    }
};
