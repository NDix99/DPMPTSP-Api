<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_support_services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description');
            $table->string('icon')->default('MessageSquare');
            $table->string('availability'); // Waktu tersedia
            $table->string('action'); // Text button
            $table->string('link')->nullable(); // Link tujuan
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_support_services');
    }
};
