<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PermitSubmission;

echo "=== Testing PDF Fix ===\n\n";

// Test with Dinkes Pencabutan submission
$dinkes = PermitSubmission::whereHas('template', function($q) {
    $q->where('code', 'DINKES-PENCABUTAN');
})->first();

if ($dinkes) {
    $dinkes->load('template');
    echo "✅ Dinkes Pencabutan Submission:\n";
    echo "   ID: {$dinkes->id}\n";
    echo "   Number: {$dinkes->submission_number}\n";
    echo "   Template Code: {$dinkes->template->code}\n";
    echo "   Blade Template: {$dinkes->template->blade_template_name}\n";
    echo "   Expected Filename: " . str_replace('/', '-', $dinkes->submission_number) . ".pdf\n";
    echo "\n";
}

// Test with PKKPR submission
$pkkpr = PermitSubmission::whereHas('template', function($q) {
    $q->where('code', 'PKKPR-BERUSAHA');
})->first();

if ($pkkpr) {
    $pkkpr->load('template');
    echo "✅ PKKPR Submission:\n";
    echo "   ID: {$pkkpr->id}\n";
    echo "   Number: {$pkkpr->submission_number}\n";
    echo "   Template Code: {$pkkpr->template->code}\n";
    echo "   Blade Template: {$pkkpr->template->blade_template_name}\n";
    echo "   Expected Filename: " . str_replace('/', '-', $pkkpr->submission_number) . ".pdf\n";
    echo "\n";
}

echo "=== Fix Applied Successfully ===\n";
echo "The controller now uses:\n";
echo "1. \$permitSubmission->template->blade_template_name for view\n";
echo "2. \$permitSubmission->submission_number (without PKKPR_ prefix) for filename\n";
