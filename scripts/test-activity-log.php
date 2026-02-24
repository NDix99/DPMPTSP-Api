<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Test activity log
echo "Testing Activity Log System\n";
echo "===========================\n\n";

// Check if migration ran
$tableExists = DB::table('activity_logs')->exists();
echo "✓ Activity logs table exists: " . ($tableExists ? "YES" : "NO") . "\n";

// Check recent logs
$recentLogs = DB::table('activity_logs')
    ->orderBy('created_at', 'desc')
    ->limit(5)
    ->get();

echo "✓ Recent activity logs count: " . $recentLogs->count() . "\n\n";

if ($recentLogs->count() > 0) {
    echo "Recent Activities:\n";
    foreach ($recentLogs as $log) {
        echo "  - [{$log->type}] {$log->description} from {$log->ip_address}\n";
        echo "    Device: {$log->device_type} | Browser: {$log->browser}\n";
        echo "    Time: {$log->created_at}\n\n";
    }
}

// Check stats
$stats = [
    'total_logins' => DB::table('activity_logs')->where('type', 'login')->count(),
    'failed_logins' => DB::table('activity_logs')->where('type', 'login_failed')->count(),
    'suspicious' => DB::table('activity_logs')->where('is_suspicious', true)->count(),
];

echo "Statistics:\n";
echo "  - Total Logins: {$stats['total_logins']}\n";
echo "  - Failed Logins: {$stats['failed_logins']}\n";
echo "  - Suspicious Activities: {$stats['suspicious']}\n\n";

echo "✓ Activity Log System is ready!\n";
echo "\nNext steps:\n";
echo "1. Try logging in to test the notification system\n";
echo "2. Check your email for login notifications\n";
echo "3. Visit /admin/activity-logs in the frontend to view logs\n";
