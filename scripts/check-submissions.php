<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PermitSubmission;

echo "=== CHECKING PERMIT SUBMISSIONS ===\n\n";

$total = PermitSubmission::count();
echo "Total Submissions: {$total}\n\n";

if ($total > 0) {
    echo "Sample Data:\n";
    echo str_repeat("-", 100) . "\n";
    echo sprintf("%-5s | %-20s | %-15s | %-25s\n", "ID", "Number", "Status", "Created At");
    echo str_repeat("-", 100) . "\n";
    
    $submissions = PermitSubmission::orderBy('created_at', 'desc')->limit(10)->get();
    
    foreach ($submissions as $sub) {
        echo sprintf(
            "%-5s | %-20s | %-15s | %-25s\n",
            $sub->id,
            $sub->submission_number,
            $sub->status,
            $sub->created_at->format('Y-m-d H:i:s')
        );
    }
    
    echo str_repeat("-", 100) . "\n\n";
    
    // Group by month
    echo "Grouped by Month:\n";
    echo str_repeat("-", 50) . "\n";
    
    $grouped = $submissions->groupBy(function($item) {
        return $item->created_at->format('Y-m');
    });
    
    foreach ($grouped as $month => $items) {
        echo "{$month}: {$items->count()} submissions\n";
    }
    
    echo str_repeat("-", 50) . "\n";
} else {
    echo "No submissions found in database!\n";
}
