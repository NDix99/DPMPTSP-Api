<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Login Flow with Activity Log\n";
echo "=====================================\n\n";

// Get a test user
$user = DB::table('users')->where('role', 'ADMIN')->first();

if (!$user) {
    echo "❌ No admin user found. Please create one first.\n";
    exit(1);
}

echo "✓ Test user found: {$user->name} ({$user->email})\n\n";

// Simulate login request
$request = Request::create('/api/login', 'POST', [
    'email' => $user->email,
    'password' => 'password123',
]);

// Set request headers
$request->headers->set('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
$request->server->set('REMOTE_ADDR', '192.168.1.100');

echo "Simulating login...\n";
echo "  IP: " . $request->ip() . "\n";
echo "  User Agent: " . $request->userAgent() . "\n\n";

// Create activity log service
$activityLogService = app(\App\Services\ActivityLogService::class);

// Simulate successful login
$userModel = \App\Models\User::find($user->id);
$activityLogService->logLogin($userModel, $request);

echo "✓ Login logged successfully!\n\n";

// Check the log
$log = DB::table('activity_logs')
    ->where('user_id', $user->id)
    ->where('type', 'login')
    ->latest('created_at')
    ->first();

if ($log) {
    echo "Activity Log Details:\n";
    echo "  Type: {$log->type}\n";
    echo "  Description: {$log->description}\n";
    echo "  IP: {$log->ip_address}\n";
    echo "  Device: {$log->device_type}\n";
    echo "  Browser: {$log->browser}\n";
    echo "  Platform: {$log->platform}\n";
    echo "  Is Suspicious: " . ($log->is_suspicious ? 'YES' : 'NO') . "\n";
    echo "  Created: {$log->created_at}\n\n";
}

// Check notifications
$notifications = DB::table('notifications')
    ->where('notifiable_id', $user->id)
    ->latest('created_at')
    ->first();

if ($notifications) {
    echo "✓ Notification created!\n";
    echo "  Type: {$notifications->type}\n";
    echo "  Created: {$notifications->created_at}\n\n";
} else {
    echo "ℹ️  No notification in database (might be sent via email only)\n\n";
}

echo "Testing complete!\n";
echo "\nNext steps:\n";
echo "1. Check email inbox for notification\n";
echo "2. Visit /admin/activity-logs in frontend\n";
echo "3. Try logging in from different IPs to test new device detection\n";
