<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cms_gallery', function (Blueprint $table) {
            $table->enum('type', ['image', 'video'])->default('image')->after('description');
            $table->string('image')->nullable()->change();
            $table->string('video_url')->nullable()->after('image');
            $table->string('thumbnail')->nullable()->after('video_url');
        });
    }

    public function down(): void
    {
        Schema::table('cms_gallery', function (Blueprint $table) {
            $table->dropColumn(['type', 'video_url', 'thumbnail']);
        });
    }
};
