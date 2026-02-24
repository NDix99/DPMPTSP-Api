<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_awards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('year');
            $table->string('description');
            $table->string('issuer'); // Pemberi penghargaan
            $table->string('icon')->default('Award')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('year');
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_awards');
    }
};
