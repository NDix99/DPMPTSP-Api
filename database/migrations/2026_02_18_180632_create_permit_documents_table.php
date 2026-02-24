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
        Schema::create('permit_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('submission_id');
            
            // Document info
            $table->string('document_type'); // e.g., 'KTP', 'NPWP', 'Surat Tanah', 'Denah Bangunan'
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type'); // mime type
            $table->integer('file_size'); // in bytes
            
            // Verification
            $table->enum('status', ['PENDING', 'VERIFIED', 'REJECTED'])->default('PENDING');
            $table->unsignedBigInteger('verified_by')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign keys
            $table->foreign('submission_id')
                ->references('id')
                ->on('permit_submissions')
                ->onDelete('cascade');
            
            $table->foreign('verified_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
            
            // Indexes
            $table->index('submission_id');
            $table->index('document_type');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permit_documents');
    }
};
