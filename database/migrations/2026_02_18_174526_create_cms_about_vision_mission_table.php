<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cms_about_vision_mission', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // "vision" atau "mission"
            $table->string('title');
            $table->text('content');
            $table->string('icon')->default('Eye');
            $table->string('color')->default('from-blue-600 to-indigo-600');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('type');
            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cms_about_vision_mission');
    }
};
