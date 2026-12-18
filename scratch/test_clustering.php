<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Place;

function haversineDistance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371000;
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat / 2) * sin($dLat / 2) +
        cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
        sin($dLon / 2) * sin($dLon / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    return $earthRadius * $c;
}

$places = Place::all();
$providerGroups = [];

foreach ($places as $p) {
    if (!$p->latitude || !$p->longitude || ($p->latitude == 0 && $p->longitude == 0)) continue;
    $prov = $p->provider ?: 'Tanpa Nama';
    $providerGroups[$prov][] = $p;
}

foreach ([4000, 6000, 8000, 10000] as $radiusMeters) {
    $totalLabels = 0;
    foreach ($providerGroups as $prov => $items) {
        $clusters = [];
        foreach ($items as $item) {
            $added = false;
            foreach ($clusters as &$cluster) {
                $rep = $cluster[0];
                $dist = haversineDistance($item->latitude, $item->longitude, $rep->latitude, $rep->longitude);
                if ($dist <= $radiusMeters) {
                    $cluster[] = $item;
                    $added = true;
                    break;
                }
            }
            if (!$added) {
                $clusters[] = [$item];
            }
        }
        $totalLabels += count($clusters);
    }
    echo "Radius {$radiusMeters}m (" . ($radiusMeters/1000) . "km) ➔ Total Labels: {$totalLabels} (dari 254 menara)" . PHP_EOL;
}
