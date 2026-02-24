<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_organization_structure', function (Blueprint $table) {
            $table->id();
            $table->string('position'); // Jabatan
            $table->string('name');
            $table->string('nip')->nullable();
            $table->string('department'); // Bidang
            $table->string('photo')->nullable(); // URL foto atau emoji
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_organization_structure');
    }
};
