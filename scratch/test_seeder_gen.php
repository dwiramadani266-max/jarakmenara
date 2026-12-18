<?php

require 'vendor/autoload.php';

function pointInPolygon($lat, $lng, $polygon) {
    $inside = false;
    $count = count($polygon);
    for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
        $xi = $polygon[$i][0]; // lng
        $yi = $polygon[$i][1]; // lat
        $xj = $polygon[$j][0]; // lng
        $yj = $polygon[$j][1]; // lat

        $intersect = (($yi > $lat) != ($yj > $lat))
            && ($lng < ($xj - $xi) * ($lat - $yi) / ($yj - $yi + 0.0000000001) + $xi);
        if ($intersect) $inside = !$inside;
    }
    return $inside;
}

function isPointInGeoJson($lat, $lng, $geoJsonPath) {
    static $geoData = null;
    if ($geoData === null) {
        $geoData = json_decode(file_get_contents($geoJsonPath), true);
    }
    foreach ($geoData['features'] as $feature) {
        $geom = $feature['geometry'];
        if ($geom['type'] === 'Polygon') {
            foreach ($geom['coordinates'] as $ring) {
                if (pointInPolygon($lat, $lng, $ring)) return true;
            }
        } elseif ($geom['type'] === 'MultiPolygon') {
            foreach ($geom['coordinates'] as $poly) {
                foreach ($poly as $ring) {
                    if (pointInPolygon($lat, $lng, $ring)) return true;
                }
            }
        }
    }
    return false;
}

$geoPath = 'public/geojson/tulungagung.geojson';
$centerLat = -8.066;
$centerLng = 111.902;

$generated = 0;
$attempts = 0;

$start = microtime(true);
while ($generated < 254) {
    $attempts++;
    $latOffset = (mt_rand(-2000, 2000)) / 10000;
    $lngOffset = (mt_rand(-2000, 2000)) / 10000;
    $lat = round($centerLat + $latOffset, 8);
    $lng = round($centerLng + $lngOffset, 8);

    if (isPointInGeoJson($lat, $lng, $geoPath)) {
        $generated++;
    }
}
$time = microtime(true) - $start;

echo "Generated 254 valid points in {$attempts} attempts ({$time}s)" . PHP_EOL;
