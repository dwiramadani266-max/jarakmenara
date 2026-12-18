<?php

$path = __DIR__ . '/../public/geojson/tulungagung.geojson';
$data = json_decode(file_get_contents($path), true);

function pointInRingPhp($pt, $ring) {
    $x = $pt[0]; $y = $pt[1];
    $inside = false;
    $count = count($ring);
    for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
        $xi = $ring[$i][0]; $yi = $ring[$i][1];
        $xj = $ring[$j][0]; $yj = $ring[$j][1];
        $intersect = (($yi > $y) !== ($yj > $y)) && ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);
        if ($intersect) $inside = !$inside;
    }
    return $inside;
}

function isPointInTulungagungPhp($lat, $lng, $data) {
    $point = [(float)$lng, (float)$lat];
    $features = $data['features'] ?? [$data];
    foreach ($features as $feature) {
        $geom = $feature['geometry'] ?? [];
        $type = $geom['type'] ?? '';
        $coords = $geom['coordinates'] ?? [];
        if ($type === 'Polygon') {
            if (pointInRingPhp($point, $coords[0])) return true;
        } elseif ($type === 'MultiPolygon') {
            foreach ($coords as $poly) {
                if (pointInRingPhp($point, $poly[0])) return true;
            }
        }
    }
    return false;
}

// Test points
$testPoints = [
    ["Tulungagung Center", -8.0656, 111.9025],
    ["Kedungwaru", -8.0411, 111.9168],
    ["Ngunut", -8.1102, 112.0125],
    ["Surabaya", -7.2575, 112.7521],
    ["Jakarta", -6.2088, 106.8456],
    ["Kediri (outside)", -7.8167, 112.0167],
    ["Blitar (outside)", -8.0983, 112.1681],
];

foreach ($testPoints as $tp) {
    $in = isPointInTulungagungPhp($tp[1], $tp[2], $data);
    echo sprintf("%-20s (Lat: %f, Lng: %f) => %s\n", $tp[0], $tp[1], $tp[2], $in ? "INSIDE (VALID)" : "OUTSIDE (INVALID)");
}
