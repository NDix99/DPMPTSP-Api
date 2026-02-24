<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cms_service_details', function (Blueprint $table) {
            $table->string('slug')->after('name')->unique();
        });

        // Generate slugs for existing records
        DB::table('cms_service_details')->get()->each(function ($service) {
            DB::table('cms_service_details')
                ->where('id', $service->id)
                ->update(['slug' => Str::slug($service->name)]);
        });
    }

    public function down(): void
    {
        Schema::table('cms_service_details', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
