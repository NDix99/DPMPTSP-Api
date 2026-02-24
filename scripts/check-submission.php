<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Clear model cache
App\Models\PermitTemplate::clearBootedModels();

$submission = App\Models\PermitSubmission::with('template')->find(15);

if (!$submission) {
    echo "Submission not found\n";
    exit;
}

echo "=== SUBMISSION DATA ===\n";
echo "ID: {$submission->id}\n";
echo "Template: {$submission->template->name}\n";
echo "Status: {$submission->status}\n\n";

echo "=== FORM DATA KEYS ===\n";
$formData = is_array($submission->form_data) ? $submission->form_data : json_decode($submission->form_data, true);
foreach (array_keys($formData) as $key) {
    echo "  - {$key}\n";
}

echo "\n=== FORM SCHEMA SECTIONS ===\n";
$formFields = $submission->template->form_fields;
// Force decode if still string
if (is_string($formFields)) {
    $formFields = json_decode($formFields, true);
}
echo "form_fields type: " . gettype($formFields) . "\n";
echo "form_fields is_array: " . (is_array($formFields) ? 'YES' : 'NO') . "\n";
if (is_array($formFields)) {
    echo "form_fields keys: " . implode(', ', array_keys($formFields)) . "\n";
}
if (isset($formFields['sections'])) {
    echo "sections count: " . count($formFields['sections']) . "\n";
    foreach ($formFields['sections'] as $section) {
        echo "Section: {$section['title']}\n";
        echo "  Fields:\n";
        foreach ($section['fields'] as $field) {
            echo "    - {$field['name']} ({$field['label']})\n";
        }
        echo "\n";
    }
} else {
    echo "No sections found!\n";
}

echo "\n=== CHECKING FIELD MAPPING ===\n";
$formDataKeys = array_keys($formData);
$schemaFields = [];
if (isset($formFields['sections'])) {
    foreach ($formFields['sections'] as $section) {
        foreach ($section['fields'] as $field) {
            $schemaFields[] = $field['name'];
        }
    }
}

echo "Form Data Keys: " . count($formDataKeys) . "\n";
echo "Schema Fields: " . count($schemaFields) . "\n\n";

echo "Fields in form_data but NOT in schema:\n";
foreach ($formDataKeys as $key) {
    if (!in_array($key, $schemaFields)) {
        echo "  - {$key}\n";
    }
}

echo "\nFields in schema but NOT in form_data:\n";
foreach ($schemaFields as $field) {
    if (!in_array($field, $formDataKeys)) {
        echo "  - {$field}\n";
    }
}
