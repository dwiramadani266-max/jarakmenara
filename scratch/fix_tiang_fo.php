<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\TiangFo;

function pointInPolygon($lat, $lng, $polygon) {
    $inside = false;
    $count = count($polygon);
    for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
        $xi = $polygon[$i][0]; // lng
        $yi = $polygon[$i][1]; // lat
        $xj = $polygon[$j][0]; // lng
        $yj = $polygon[$j][1]; // lat

        $intersect = (($yi > $lat) != ($yj > $lat))
            && ($lng < ($xj - $xi) * ($lat - $yi) / ($yj - $yi + 1e-12) + $xi);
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

$geoPath = public_path('geojson/tulungagung.geojson');
$centerLat = -8.066;
$centerLng = 111.902;

$fixed = 0;
foreach (TiangFo::cursor() as $t) {
    if (!$t->latitude || !$t->longitude || !isPointInGeoJson($t->latitude, $t->longitude, $geoPath)) {
        // Generate valid inside coordinate
        do {
            $latOffset = (mt_rand(-1800, 1800)) / 10000;
            $lngOffset = (mt_rand(-1800, 1800)) / 10000;
            $newLat = round($centerLat + $latOffset, 8);
            $newLng = round($centerLng + $lngOffset, 8);
        } while (!isPointInGeoJson($newLat, $newLng, $geoPath));

        $t->latitude = $newLat;
        $t->longitude = $newLng;
        $t->save();
        $fixed++;
    }
}

echo "Fixed {$fixed} TiangFo records out of bounds." . PHP_EOL;
