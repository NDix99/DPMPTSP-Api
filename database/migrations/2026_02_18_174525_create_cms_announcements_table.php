<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content')->nullable();
            $table->string('category');
            $table->boolean('is_urgent')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('date')->useCurrent();
            $table->timestamps();
            
            $table->index('date');
            $table->index('is_urgent');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_announcements');
    }
};
