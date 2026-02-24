<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$templates = \App\Models\PermitTemplate::select('id', 'code', 'name', 'category', 'is_active')->get();

echo "Total Templates: " . $templates->count() . "\n\n";

foreach ($templates as $t) {
    $status = $t->is_active ? '✓' : '✗';
    echo "{$status} [{$t->id}] {$t->code} - {$t->name}\n";
    echo "   Category: {$t->category}\n\n";
}
