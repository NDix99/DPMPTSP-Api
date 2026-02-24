<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PermitSubmission;
use App\Services\PermitPdfService;

echo "=== Testing PDF Generation for Dinkes Pencabutan ===\n\n";

// Get a Dinkes Pencabutan submission
$submission = PermitSubmission::whereHas('template', function($q) {
    $q->where('code', 'DINKES-PENCABUTAN');
})->where('status', 'APPROVED')->first();

if (!$submission) {
    echo "❌ No APPROVED Dinkes Pencabutan submission found\n";
    echo "Looking for any Dinkes submission...\n";
    
    $submission = PermitSubmission::whereHas('template', function($q) {
        $q->where('code', 'DINKES-PENCABUTAN');
    })->first();
    
    if (!$submission) {
        echo "❌ No Dinkes Pencabutan submission found at all!\n";
        exit(1);
    }
    
    echo "⚠️  Found submission with status: {$submission->status}\n";
    echo "Changing status to APPROVED for testing...\n";
    $submission->update(['status' => 'APPROVED']);
}

echo "✅ Found submission:\n";
echo "   ID: {$submission->id}\n";
echo "   Number: {$submission->submission_number}\n";
echo "   Template ID: {$submission->template_id}\n";
echo "   Status: {$submission->status}\n\n";

// Load template
$submission->load('template');

echo "📋 Template Info:\n";
echo "   ID: {$submission->template->id}\n";
echo "   Code: {$submission->template->code}\n";
echo "   Name: {$submission->template->name}\n";
echo "   Blade: {$submission->template->blade_template_name}\n\n";

// Check if blade template file exists
$bladePath = resource_path('views/' . str_replace('.', '/', $submission->template->blade_template_name) . '.blade.php');
echo "📁 Blade file path: {$bladePath}\n";
echo "   Exists: " . (file_exists($bladePath) ? "✅ YES" : "❌ NO") . "\n\n";

// Try to generate PDF
echo "🔄 Generating PDF...\n";
$pdfService = new PermitPdfService();
$result = $pdfService->generatePdf($submission);

if ($result['success']) {
    echo "✅ PDF Generated Successfully!\n";
    echo "   Path: {$result['path']}\n";
    echo "   Message: {$result['message']}\n";
} else {
    echo "❌ PDF Generation Failed!\n";
    echo "   Message: {$result['message']}\n";
}

echo "\n=== Test Completed ===\n";
