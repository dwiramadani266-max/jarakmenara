<?php

$url = 'https://nominatim.openstreetmap.org/search?county=' . urlencode('Kabupaten Tulungagung') . '&format=json&polygon_geojson=1&limit=50';
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) JarakMenara/1.0');
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$res = curl_exec($ch);
$data = json_decode($res, true);

echo "Total items returned: " . (is_array($data) ? count($data) : 0) . "\n";
if (is_array($data)) {
    foreach ($data as $item) {
        $type = $item['geojson']['type'] ?? 'None';
        $name = $item['name'] ?? $item['display_name'] ?? 'Unknown';
        echo "ITEM: $name | GEOM: $type\n";
    }
}
