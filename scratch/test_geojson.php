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
    $data = json_decode(file_get_contents($geoJsonPath), true);
    foreach ($data['features'] as $feature) {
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

// Test center of Tulungagung (-8.066, 111.902)
$testCenter = isPointInGeoJson(-8.066, 111.902, $geoPath);
echo "Center Tulungagung (-8.066, 111.902) inside polygon? " . ($testCenter ? "YES" : "NO") . PHP_EOL;

// Test out of bounds point (-8.2159, 111.9069)
$testOut = isPointInGeoJson(-8.2159, 111.9069, $geoPath);
echo "Out point (-8.2159, 111.9069) inside polygon? " . ($testOut ? "YES" : "NO") . PHP_EOL;

// Test Kediri point (-7.81, 112.01)
$testKediri = isPointInGeoJson(-7.81, 112.01, $geoPath);
echo "Kediri point (-7.81, 112.01) inside polygon? " . ($testKediri ? "YES" : "NO") . PHP_EOL;
