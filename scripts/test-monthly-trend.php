<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\PermitSubmission;

echo "=== TESTING MONTHLY TREND API ===\n\n";

$submissions = PermitSubmission::orderBy('created_at', 'asc')->get();

if ($submissions->isEmpty()) {
    echo "No submissions found!\n";
    exit;
}

// Group by month
$grouped = $submissions->groupBy(function($item) {
    return $item->created_at->format('Y-m');
});

// Format data for chart
$months = $grouped->map(function($items, $month) {
    $date = \Carbon\Carbon::createFromFormat('Y-m', $month);
    
    return [
        'month' => $date->format('M'),
        'year' => $date->format('Y'),
        'full_date' => $date->format('M Y'),
        'total' => $items->count(),
        'approved' => $items->where('status', 'APPROVED')->count(),
        'rejected' => $items->where('status', 'REJECTED')->count(),
        'pending' => $items->whereIn('status', ['SUBMITTED', 'VERIFIED'])->count(),
    ];
})->values();

echo "Result:\n";
echo json_encode([
    'success' => true,
    'data' => $months,
    'total_records' => $submissions->count()
], JSON_PRETTY_PRINT);
