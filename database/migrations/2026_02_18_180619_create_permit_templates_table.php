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
        Schema::create('permit_templates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dinas_id');
            $table->string('code')->unique(); // e.g., 'IMB-001', 'SIUP-001'
            $table->string('name'); // e.g., 'Izin Mendirikan Bangunan'
            $table->text('description')->nullable();
            $table->string('category')->nullable(); // e.g., 'Bangunan', 'Usaha', 'Lingkungan'
            
            // Template configuration
            $table->string('blade_template_name'); // e.g., 'permits.imb_template'
            $table->json('form_fields'); // Dynamic form builder config
            $table->json('field_mapping'); // Mapping form fields to template variables
            $table->json('required_documents')->nullable(); // List of required document types
            
            // Processing configuration
            $table->integer('estimated_days')->default(7); // Estimasi waktu proses
            $table->decimal('fee', 15, 2)->default(0); // Biaya administrasi
            
            // Status
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0); // Untuk sorting
            
            $table->timestamps();
            $table->softDeletes();
            
            // Foreign keys
            $table->foreign('dinas_id')
                ->references('id')
                ->on('dinas')
                ->onDelete('cascade');
            
            // Indexes
            $table->index('dinas_id');
            $table->index('category');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permit_templates');
    }
};
