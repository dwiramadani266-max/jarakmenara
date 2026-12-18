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

$totalTiang = TiangFo::count();
echo "Total TiangFo: {$totalTiang}" . PHP_EOL;

$outTiang = 0;
$invalidRecords = [];
foreach (TiangFo::cursor() as $t) {
    if (!$t->latitude || !$t->longitude || !isPointInGeoJson($t->latitude, $t->longitude, $geoPath)) {
        $outTiang++;
        if (count($invalidRecords) < 10) {
            $invalidRecords[] = [
                'id' => $t->id,
                'provider' => $t->nama_provider,
                'lat' => $t->latitude,
                'lng' => $t->longitude
            ];
        }
    }
}

echo "Out of bounds TiangFo count (Point-in-Polygon check): {$outTiang}" . PHP_EOL;
print_r($invalidRecords);
