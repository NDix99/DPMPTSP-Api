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
        Schema::table('cms_hero', function (Blueprint $table) {
            $table->text('description')->nullable()->after('subtitle');
            $table->string('image')->nullable()->after('description');
            $table->string('image_url')->nullable()->after('image');
            $table->string('cta_text')->nullable()->after('image_url');
            $table->string('cta_link')->nullable()->after('cta_text');
            $table->integer('order')->default(0)->after('cta_link');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cms_hero', function (Blueprint $table) {
            $table->dropColumn(['description', 'image', 'image_url', 'cta_text', 'cta_link', 'order']);
        });
    }
};
