<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PermitSubmission;
use App\Services\PermitPdfService;

// Get PKKPR submission
$pkkprSubmission = PermitSubmission::whereHas('template', function($q) {
    $q->where('code', 'PKKPR-BERUSAHA');
})->where('status', 'APPROVED')->first();

if (!$pkkprSubmission) {
    echo "❌ No APPROVED PKKPR submission found\n";
    exit(1);
}

echo "✅ Found PKKPR submission: {$pkkprSubmission->submission_number}\n";
echo "📋 Template: {$pkkprSubmission->template->name}\n";
echo "🎨 Blade: {$pkkprSubmission->template->blade_template_name}\n";

// Get Dinkes submission
$dinkesSubmission = PermitSubmission::whereHas('template', function($q) {
    $q->where('code', 'DINKES-PENCABUTAN');
})->where('status', 'APPROVED')->first();

if (!$dinkesSubmission) {
    echo "❌ No APPROVED Dinkes submission found\n";
    exit(1);
}

echo "\n✅ Found Dinkes submission: {$dinkesSubmission->submission_number}\n";
echo "📋 Template: {$dinkesSubmission->template->name}\n";
echo "🎨 Blade: {$dinkesSubmission->template->blade_template_name}\n";

// Test PDF generation
$pdfService = new PermitPdfService();

echo "\n🔄 Generating PKKPR PDF...\n";
$result1 = $pdfService->generatePdf($pkkprSubmission);
if ($result1['success']) {
    echo "✅ PKKPR PDF generated: {$result1['path']}\n";
} else {
    echo "❌ PKKPR PDF failed: {$result1['message']}\n";
}

echo "\n🔄 Generating Dinkes PDF...\n";
$result2 = $pdfService->generatePdf($dinkesSubmission);
if ($result2['success']) {
    echo "✅ Dinkes PDF generated: {$result2['path']}\n";
} else {
    echo "❌ Dinkes PDF failed: {$result2['message']}\n";
}

echo "\n✅ Test completed!\n";
