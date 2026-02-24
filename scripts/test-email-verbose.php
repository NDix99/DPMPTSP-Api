<?php

require __DIR__.'/vendor/autoload.php';

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Email Configuration (Verbose Mode)...\n";
echo "================================================\n\n";

// Check mail configuration
echo "📧 SMTP Configuration:\n";
echo "   Driver: " . config('mail.default') . "\n";
echo "   Host: " . config('mail.mailers.smtp.host') . "\n";
echo "   Port: " . config('mail.mailers.smtp.port') . "\n";
echo "   Username: " . config('mail.mailers.smtp.username') . "\n";
echo "   Encryption: " . config('mail.mailers.smtp.encryption') . "\n";
echo "   From: " . config('mail.from.address') . " (" . config('mail.from.name') . ")\n";
echo "   Verify Peer: " . (config('mail.mailers.smtp.verify_peer') ? 'true' : 'false') . "\n";
echo "   Allow Self-Signed: " . (config('mail.mailers.smtp.stream.ssl.allow_self_signed') ? 'true' : 'false') . "\n\n";

// Test email
$toEmail = 'antoniedik99@gmail.com';
$toName = 'Antoni Edik';

echo "📨 Sending test email...\n";
echo "   To: {$toEmail}\n";
echo "   Subject: Test Email - DPMPTSP Kab. Madiun\n";
echo "   Time: " . date('Y-m-d H:i:s') . "\n\n";

echo "⏳ Please wait...\n\n";

try {
    // Enable debug mode
    $startTime = microtime(true);
    
    Mail::raw("This is a test email from DPMPTSP Kab. Madiun Laravel API.\n\nSent at: " . date('Y-m-d H:i:s') . "\n\nIf you receive this email, SMTP is working correctly!", function ($message) use ($toEmail, $toName) {
        $message->to($toEmail, $toName)
                ->subject('Test Email - DPMPTSP Kab. Madiun - ' . date('H:i:s'));
    });
    
    $endTime = microtime(true);
    $duration = round($endTime - $startTime, 2);
    
    echo "✅ Email sent successfully!\n";
    echo "   Duration: {$duration} seconds\n";
    echo "   Status: Accepted by SMTP server\n\n";
    
    echo "📬 Please check:\n";
    echo "   1. Inbox: {$toEmail}\n";
    echo "   2. Spam/Junk folder\n";
    echo "   3. Promotions tab (Gmail)\n";
    echo "   4. All Mail folder\n\n";
    
    echo "⚠️  Note: Email might take 1-5 minutes to arrive\n";
    echo "   If not received after 5 minutes, there might be an issue with:\n";
    echo "   - SMTP server configuration\n";
    echo "   - Email being blocked by recipient server\n";
    echo "   - SPF/DKIM not configured\n\n";
    
} catch (\Exception $e) {
    echo "❌ Failed to send email!\n\n";
    echo "Error Type: " . get_class($e) . "\n";
    echo "Error Message: " . $e->getMessage() . "\n\n";
    
    echo "Possible causes:\n";
    echo "1. SMTP credentials incorrect\n";
    echo "2. SMTP server not responding\n";
    echo "3. Port blocked by firewall\n";
    echo "4. SSL/TLS configuration issue\n\n";
    
    echo "Full error:\n";
    echo $e->getTraceAsString() . "\n";
}

echo "\n================================================\n";
echo "Test completed at: " . date('Y-m-d H:i:s') . "\n";

// Check Laravel logs
echo "\n📋 Checking Laravel logs...\n";
$logFile = storage_path('logs/laravel.log');
if (file_exists($logFile)) {
    $logContent = file_get_contents($logFile);
    $lastLines = array_slice(explode("\n", $logContent), -20);
    echo "Last 20 lines of laravel.log:\n";
    echo "---\n";
    echo implode("\n", $lastLines);
    echo "\n---\n";
} else {
    echo "No log file found.\n";
}
