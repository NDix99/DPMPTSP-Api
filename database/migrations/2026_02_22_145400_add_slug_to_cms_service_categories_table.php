<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cms_service_categories', function (Blueprint $table) {
            $table->string('slug')->after('name')->unique();
        });

        // Generate slugs for existing records
        DB::table('cms_service_categories')->get()->each(function ($category) {
            DB::table('cms_service_categories')
                ->where('id', $category->id)
                ->update(['slug' => Str::slug($category->name)]);
        });
    }

    public function down(): void
    {
        Schema::table('cms_service_categories', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
