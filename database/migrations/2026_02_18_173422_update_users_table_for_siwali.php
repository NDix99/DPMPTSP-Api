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
        // Update role column to use enum
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['SUPERADMIN', 'ADMIN', 'VERIFIKATOR', 'USER'])
                ->default('USER')
                ->change();
        });

        // Add dinas_id column
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('dinas_id')->nullable()->after('role');
            
            // Add foreign key constraint (will be created after dinas table exists)
            // $table->foreign('dinas_id')->references('id')->on('dinas')->onDelete('set null');
        });

        // Make name nullable if not already
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->nullable()->change();
        });

        // Remove avatar column if exists (not needed in SIWALI)
        if (Schema::hasColumn('users', 'avatar')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('avatar');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Revert role to string
            $table->string('role')->default('user')->change();
            
            // Drop dinas_id
            if (Schema::hasColumn('users', 'dinas_id')) {
                $table->dropForeign(['dinas_id']);
                $table->dropColumn('dinas_id');
            }
            
            // Make name required again
            $table->string('name')->nullable(false)->change();
            
            // Add back avatar if needed
            $table->string('avatar')->nullable()->after('email');
        });
    }
};
