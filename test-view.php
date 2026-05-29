<?php
// Test if view can render
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

// Get auth and bypass
$auth = $app->make('auth');
$user = \App\Models\User::find(1);

if ($user) {
    echo "✓ User found: " . $user->email . "\n";
    echo "✓ User name: " . $user->name . "\n";
    echo "✓ Role ID: " . $user->role_id . "\n";
} else {
    echo "✗ User not found\n";
}

// Check criteria and documents
$criteria = \App\Models\Criterion::with('documentItems.documents')->orderBy('order_number')->get();
echo "\n✓ Criteria loaded: " . count($criteria) . " criteria\n";

foreach ($criteria as $criterion) {
    echo "  - Kriteria {$criterion->order_number}: {$criterion->name} ({$criterion->documentItems->count()} items)\n";
}

echo "\n✓ Test complete\n";
