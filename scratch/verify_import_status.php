<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;
use App\Services\StatistikService;

echo "Total Menara di Database: " . Place::count() . PHP_EOL;
$stats = StatistikService::getHomeStats();
echo "Stats Total Menara: " . $stats['total_menara'] . PHP_EOL;
echo "Stats Total Provider Menara: " . $stats['total_provider_menara'] . PHP_EOL;

echo PHP_EOL . "=== TOP 5 PROVIDERS DI DATABASE LOKAL ===" . PHP_EOL;
$topProviders = Place::select('provider', \Illuminate\Support\Facades\DB::raw('COUNT(*) as total'))
    ->groupBy('provider')
    ->orderByDesc('total')
    ->limit(10)
    ->get();

foreach ($topProviders as $tp) {
    echo "- {$tp->provider}: {$tp->total} menara" . PHP_EOL;
}
