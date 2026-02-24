<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PermitTemplate;

echo "=== Testing Form Schema for Dinkes Pencabutan ===\n\n";

$template = PermitTemplate::where('code', 'DINKES-PENCABUTAN')->first();

if (!$template) {
    echo "❌ Template not found!\n";
    exit(1);
}

echo "✅ Template Found:\n";
echo "   ID: {$template->id}\n";
echo "   Code: {$template->code}\n";
echo "   Name: {$template->name}\n\n";

// Check form_fields
echo "📋 Checking form_fields...\n";
$formFields = $template->form_fields;

if (is_string($formFields)) {
    echo "   Type: JSON String\n";
    $formFields = json_decode($formFields, true);
} else if (is_array($formFields)) {
    echo "   Type: Array\n";
} else {
    echo "   Type: " . gettype($formFields) . "\n";
}

if (!$formFields) {
    echo "❌ form_fields is empty or invalid!\n";
    exit(1);
}

echo "\n📊 Form Schema Structure:\n";
echo "   Title: " . ($formFields['title'] ?? 'NOT SET') . "\n";
echo "   Has sections: " . (isset($formFields['sections']) ? 'YES' : 'NO') . "\n";

if (isset($formFields['sections'])) {
    echo "   Number of sections: " . count($formFields['sections']) . "\n\n";
    
    foreach ($formFields['sections'] as $index => $section) {
        echo "   Section " . ($index + 1) . ":\n";
        echo "      ID: " . ($section['id'] ?? 'NOT SET') . "\n";
        echo "      Title: " . ($section['title'] ?? 'NOT SET') . "\n";
        echo "      Visibility: " . ($section['visibility'] ?? 'NOT SET') . "\n";
        echo "      Fields: " . (isset($section['fields']) ? count($section['fields']) : 0) . "\n";
        
        if (isset($section['fields']) && count($section['fields']) > 0) {
            echo "      Field names: ";
            $fieldNames = array_map(function($f) { return $f['name'] ?? '?'; }, $section['fields']);
            echo implode(', ', $fieldNames) . "\n";
        }
        echo "\n";
    }
}

// Check if variables exist
echo "📝 Checking variables...\n";
if (isset($formFields['variables'])) {
    echo "   Has variables: YES\n";
    echo "   Number of variables: " . count($formFields['variables']) . "\n";
    echo "   Variable names: " . implode(', ', array_keys($formFields['variables'])) . "\n";
} else {
    echo "   Has variables: NO\n";
}

echo "\n=== API Response Simulation ===\n";
$apiResponse = [
    'id' => $template->id,
    'name' => $template->name,
    'description' => $template->description,
    'dinasCode' => $template->dinas->code ?? null,
    'permitTypeCode' => $template->code,
    'hasTemplateDownload' => !empty($template->pdf_template_path),
    'formSchema' => $formFields,
];

echo json_encode($apiResponse, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

echo "\n\n✅ Test completed!\n";
