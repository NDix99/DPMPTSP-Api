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
        Schema::create('permit_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('submission_number')->unique(); // e.g., 'IMB/2026/02/0001'
            $table->unsignedBigInteger('template_id');
            $table->unsignedBigInteger('user_id'); // Pemohon
            $table->unsignedBigInteger('dinas_id');
            
            // Submission data
            $table->json('form_data'); // Data dari form yang diisi user
            $table->text('notes')->nullable(); // Catatan pemohon
            
            // Processing info
            $table->enum('status', [
                'DRAFT',           // Belum disubmit
                'SUBMITTED',       // Sudah disubmit, menunggu verifikasi
                'VERIFIED',        // Sudah diverifikasi, menunggu approval
                'REVISION',        // Perlu revisi
                'APPROVED',        // Disetujui
                'REJECTED',        // Ditolak
                'COMPLETED',       // Selesai (surat sudah diterbitkan)
                'CANCELLED'        // Dibatalkan
            ])->default('DRAFT');
            
            $table->unsignedBigInteger('verified_by')->nullable(); // Verifikator
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            
            $table->unsignedBigInteger('approved_by')->nullable(); // Admin/Kepala Dinas
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();
            
            // Generated documents
            $table->string('pdf_path')->nullable(); // Path ke file PDF surat
            $table->string('pdf_filename')->nullable(); // Original filename
            
            // Tracking
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->date('expired_at')->nullable(); // Tanggal kadaluarsa izin (jika ada)
            
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign keys
            $table->foreign('template_id')
                ->references('id')
                ->on('permit_templates')
                ->onDelete('restrict');
            
            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('restrict');
            
            $table->foreign('dinas_id')
                ->references('id')
                ->on('dinas')
                ->onDelete('restrict');
            
            $table->foreign('verified_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
            
            $table->foreign('approved_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
            
            // Indexes
            $table->index('template_id');
            $table->index('user_id');
            $table->index('dinas_id');
            $table->index('status');
            $table->index('submitted_at');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permit_submissions');
    }
};
