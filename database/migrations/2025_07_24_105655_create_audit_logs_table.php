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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action'); // 'permanent_delete', 'restore', 'soft_delete'
            $table->string('model_type'); // 'Item', 'Room', 'Category', 'Location'
            $table->unsignedBigInteger('model_id');
            $table->string('model_name'); // Name of the deleted item for reference
            $table->json('model_data')->nullable(); // Store the full data before deletion
            $table->unsignedBigInteger('user_id');
            $table->string('user_name'); // Store user name for reference
            $table->text('reason')->nullable(); // Optional reason for deletion
            $table->json('additional_data')->nullable(); // Any additional context
            $table->timestamps();

            // Add indexes for better performance
            $table->index(['model_type', 'model_id']);
            $table->index(['user_id']);
            $table->index(['action']);
            $table->index(['created_at']);

            // Foreign key constraint
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
