<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST NOTIFICATION FLOW ===\n\n";

// 1. Cek Permit Template
echo "1. Checking Permit Templates...\n";
$templates = \App\Models\PermitTemplate::with('dinas')->get();
foreach ($templates as $t) {
    echo "   - {$t->name} (Dinas: {$t->dinas->name}, ID: {$t->dinas_id})\n";
}
echo "\n";

// 2. Cek Verifikator per Dinas
echo "2. Checking Verifikators per Dinas...\n";
$dinases = \App\Models\Dinas::all();
foreach ($dinases as $dinas) {
    $verifikators = \App\Models\User::where('role', 'VERIFIKATOR')
        ->where('dinas_id', $dinas->id)
        ->get();
    echo "   - {$dinas->name} ({$dinas->code}): {$verifikators->count()} verifikator(s)\n";
    foreach ($verifikators as $v) {
        echo "     * {$v->name} ({$v->email})\n";
    }
}
echo "\n";

// 3. Simulasi Flow
echo "3. Simulating Notification Flow...\n";
$template = \App\Models\PermitTemplate::first();
if ($template) {
    echo "   Template: {$template->name}\n";
    echo "   Dinas: {$template->dinas->name} (ID: {$template->dinas_id})\n";
    
    $verifikators = \App\Models\User::where('role', 'VERIFIKATOR')
        ->where('dinas_id', $template->dinas_id)
        ->get();
    
    echo "   Verifikators yang akan menerima notifikasi:\n";
    if ($verifikators->count() > 0) {
        foreach ($verifikators as $v) {
            echo "     ✓ {$v->name} ({$v->email})\n";
        }
    } else {
        echo "     ✗ TIDAK ADA VERIFIKATOR!\n";
    }
}
echo "\n";

// 4. Cek Notification Service
echo "4. Checking Notification Service...\n";
$service = app(\App\Services\PermitNotificationService::class);
echo "   ✓ PermitNotificationService loaded\n";
echo "   ✓ Method notifyNewSubmission exists: " . (method_exists($service, 'notifyNewSubmission') ? 'YES' : 'NO') . "\n";
echo "   ✓ Method notifyVerificators exists: " . (method_exists($service, 'notifyVerificators') ? 'YES' : 'NO') . "\n";
echo "\n";

// 5. Cek Email Configuration
echo "5. Checking Email Configuration...\n";
echo "   MAIL_MAILER: " . config('mail.default') . "\n";
echo "   MAIL_FROM_ADDRESS: " . config('mail.from.address') . "\n";
echo "   MAIL_FROM_NAME: " . config('mail.from.name') . "\n";
echo "\n";

echo "=== TEST COMPLETED ===\n";
