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
        Schema::create('permit_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('submission_id');
            $table->unsignedBigInteger('user_id'); // Who made the action
            
            // Action details
            $table->string('action'); // e.g., 'SUBMITTED', 'VERIFIED', 'APPROVED', 'REJECTED', 'REVISION_REQUESTED'
            $table->string('status_from')->nullable(); // Previous status
            $table->string('status_to')->nullable(); // New status
            $table->text('notes')->nullable(); // Action notes/comments
            $table->json('metadata')->nullable(); // Additional data (e.g., changed fields)
            
            $table->timestamp('created_at');
            
            // Foreign keys
            $table->foreign('submission_id')
                ->references('id')
                ->on('permit_submissions')
                ->onDelete('cascade');
            
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('restrict');
            
            // Indexes
            $table->index('submission_id');
            $table->index('user_id');
            $table->index('action');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permit_histories');
    }
};
