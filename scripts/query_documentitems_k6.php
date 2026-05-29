<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$criterionId = \App\Models\Criterion::where('order_number', 6)->value('id');
if (! $criterionId) {
    echo "Criterion with order_number=6 not found\n";
    exit(1);
}

$items = \App\Models\DocumentItem::where('criterion_id', $criterionId)->orderBy('sort_order')->get();
echo $items->toJson(JSON_PRETTY_PRINT);
