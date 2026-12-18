<?php

$jsonStr = file_get_contents('scratch/live_places.json');
$places = json_decode($jsonStr, true);

echo "JSON decode success: " . (json_last_error() === JSON_ERROR_NONE ? "YES" : "NO (" . json_last_error_msg() . ")") . PHP_EOL;
echo "Total Real Places/Menara Count: " . count($places) . PHP_EOL;

if (!empty($places)) {
    echo PHP_EOL . "=== SAMPLE RECORD 1 ===" . PHP_EOL;
    print_r($places[0]);

    echo PHP_EOL . "=== SAMPLE RECORD 2 ===" . PHP_EOL;
    print_r($places[1]);

    // Aggregate providers summary
    $providers = [];
    foreach ($places as $p) {
        $prov = $p['provider'] ?? 'Tanpa Nama';
        $providers[$prov] = ($providers[$prov] ?? 0) + 1;
    }

    arsort($providers);
    echo PHP_EOL . "=== PROVIDER SUMMARY (TOTAL PROVIDERS: " . count($providers) . ") ===" . PHP_EOL;
    foreach ($providers as $prov => $count) {
        echo "- {$prov}: {$count} menara" . PHP_EOL;
    }
}
