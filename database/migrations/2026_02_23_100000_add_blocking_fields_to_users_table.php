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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_blocked')->default(false)->after('email_verified_at');
            $table->timestamp('blocked_at')->nullable()->after('is_blocked');
            $table->unsignedBigInteger('blocked_by')->nullable()->after('blocked_at');
            $table->text('block_reason')->nullable()->after('blocked_by');
            $table->integer('failed_login_attempts')->default(0)->after('block_reason');
            $table->timestamp('last_failed_login_at')->nullable()->after('failed_login_attempts');
            
            // Add foreign key for blocked_by
            $table->foreign('blocked_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['blocked_by']);
            $table->dropColumn([
                'is_blocked',
                'blocked_at',
                'blocked_by',
                'block_reason',
                'failed_login_attempts',
                'last_failed_login_at',
            ]);
        });
    }
};
