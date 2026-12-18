<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;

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

$outCount = 0;
foreach (Place::all() as $p) {
    if (!isPointInGeoJson($p->latitude, $p->longitude, $geoPath)) {
        $outCount++;
    }
}

echo "Total Places: " . Place::count() . PHP_EOL;
echo "Places outside GeoJSON polygon: " . $outCount . PHP_EOL;
