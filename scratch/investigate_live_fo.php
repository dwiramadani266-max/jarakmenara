<?php

$urlsToTest = [
    'https://jarakmenara.tulungagung.go.id/tiang-fo',
    'https://jarakmenara.tulungagung.go.id/tiang-fo/map',
    'https://jarakmenara.tulungagung.go.id/map-fo',
    'https://jarakmenara.tulungagung.go.id/maps-fo',
    'https://jarakmenara.tulungagung.go.id/fiber-optic',
    'https://jarakmenara.tulungagung.go.id/maps/tiang-fo',
    'https://jarakmenara.tulungagung.go.id/api/tiang-fo',
    'https://jarakmenara.tulungagung.go.id/get-tiang-fo',
    'https://jarakmenara.tulungagung.go.id/admin/tiang-fo/map-data',
    'https://jarakmenara.tulungagung.go.id/admin/tiang-fo',
];

foreach ($urlsToTest as $url) {
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $effectiveUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    curl_close($ch);

    echo "Testing: {$url}" . PHP_EOL;
    echo "  -> Code: {$httpCode} | Final URL: {$effectiveUrl} | Length: " . strlen($response) . " bytes" . PHP_EOL;

    // Check if response contains array or json or tiang_fo data
    if (strpos($response, 'tiang') !== false || strpos($response, 'latitude') !== false) {
        echo "  -> CONTAINS POSITIVE KEYWORDS!" . PHP_EOL;
    }
}
