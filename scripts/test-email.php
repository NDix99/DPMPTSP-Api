<?php

require __DIR__.'/vendor/autoload.php';

use Illuminate\Support\Facades\Mail;

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Testing Email Configuration...\n";
echo "================================\n\n";

// Check mail configuration
$config = config('mail');
echo "Mail Driver: " . $config['default'] . "\n";
echo "SMTP Host: " . config('mail.mailers.smtp.host') . "\n";
echo "SMTP Port: " . config('mail.mailers.smtp.port') . "\n";
echo "SMTP Username: " . config('mail.mailers.smtp.username') . "\n";
echo "SMTP Encryption: " . config('mail.mailers.smtp.encryption') . "\n";
echo "From Address: " . config('mail.from.address') . "\n";
echo "From Name: " . config('mail.from.name') . "\n\n";

// Test email
$toEmail = 'antoniedik99@gmail.com';
$toName = 'Antoni Edik';

echo "Sending test email to: {$toEmail}\n";
echo "Please wait...\n\n";

try {
    Mail::raw('This is a test email from DPMPTSP Kab. Madiun Laravel API.', function ($message) use ($toEmail, $toName) {
        $message->to($toEmail, $toName)
                ->subject('Test Email - DPMPTSP Kab. Madiun');
    });
    
    echo "✅ Email sent successfully!\n";
    echo "Please check inbox: {$toEmail}\n";
    echo "Also check spam/junk folder if not in inbox.\n";
} catch (\Exception $e) {
    echo "❌ Failed to send email!\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    echo "Stack trace:\n";
    echo $e->getTraceAsString() . "\n";
}

echo "\n================================\n";
echo "Test completed.\n";
