<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PermitTemplate;
use App\Models\PermitSubmission;

echo "=== Checking Dinkes Pencabutan Template ===\n\n";

$template = PermitTemplate::where('code', 'DINKES-PENCABUTAN')->first();

if ($template) {
    echo "✅ Template Found:\n";
    echo "   ID: {$template->id}\n";
    echo "   Code: {$template->code}\n";
    echo "   Name: {$template->name}\n";
    echo "   Blade: {$template->blade_template_name}\n";
    echo "   Dinas: {$template->dinas->name}\n";
} else {
    echo "❌ Template NOT found!\n";
    exit(1);
}

echo "\n=== Checking Submissions ===\n\n";

$submissions = PermitSubmission::where('template_id', $template->id)->get();

echo "Found {$submissions->count()} submissions:\n\n";

foreach ($submissions as $submission) {
    echo "📄 {$submission->submission_number}\n";
    echo "   Template ID: {$submission->template_id}\n";
    echo "   Template Code: {$submission->template->code}\n";
    echo "   Blade: {$submission->template->blade_template_name}\n";
    echo "   Status: {$submission->status}\n";
    echo "\n";
}

echo "\n=== Checking PKKPR Template ===\n\n";

$pkkprTemplate = PermitTemplate::where('code', 'PKKPR-BERUSAHA')->first();

if ($pkkprTemplate) {
    echo "✅ PKKPR Template Found:\n";
    echo "   ID: {$pkkprTemplate->id}\n";
    echo "   Code: {$pkkprTemplate->code}\n";
    echo "   Name: {$pkkprTemplate->name}\n";
    echo "   Blade: {$pkkprTemplate->blade_template_name}\n";
}

echo "\n✅ Check completed!\n";
