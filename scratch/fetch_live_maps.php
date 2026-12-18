<?php

$ch = curl_init('https://jarakmenara.tulungagung.go.id/maps');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: " . $httpCode . PHP_EOL;
echo "Response Length: " . strlen($response) . " bytes" . PHP_EOL;

file_put_contents('scratch/live_maps.html', $response);

// Search for script tags and json/places references
if (preg_match('/places\s*=\s*(\[.*?\]);/s', $response, $matches)) {
    echo "FOUND inline 'places = [...]' array in HTML!" . PHP_EOL;
    echo "Length of places string: " . strlen($matches[1]) . " characters" . PHP_EOL;
    file_put_contents('scratch/live_places.json', $matches[1]);
} else {
    echo "No direct 'places = [...]' inline match found." . PHP_EOL;
}

// Search for fetch/axios/ajax endpoints in JS
preg_match_all('/(fetch|axios\.get|\$\.get|\$\.ajax)\s*\(\s*[\'"]([^\'"]+)[\'"]/i', $response, $apiMatches);
if (!empty($apiMatches[2])) {
    echo "Found endpoints in JS:" . PHP_EOL;
    print_r(array_unique($apiMatches[2]));
} else {
    echo "No obvious AJAX fetch endpoints matched." . PHP_EOL;
}
