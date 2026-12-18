<?php

$query = '[out:json][timeout:60];
relation(2381710)->.tulungagung;
map_to_area->.a;
(
  relation(area.a)["admin_level"="7"];
);
out geom;';

$servers = [
    'https://overpass-api.de/api/interpreter',
    'https://overpass.kumi.systems/api/interpreter',
    'https://overpass.nchc.org.tw/api/interpreter'
];

$res = false;
foreach ($servers as $server) {
    echo "Trying server: $server ...\n";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $server);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, 'data=' . urlencode($query));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
    curl_setopt($ch, CURLOPT_TIMEOUT, 45);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    $out = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if ($code == 200 && $out) {
        $res = json_decode($out, true);
        if (isset($res['elements']) && count($res['elements']) > 0) {
            echo "SUCCESS FROM $server! Count: " . count($res['elements']) . "\n";
            break;
        }
    }
    echo "FAILED FROM $server (HTTP $code)\n";
}

if ($res && isset($res['elements'])) {
    $features = [];
    
    foreach ($res['elements'] as $elem) {
        if ($elem['type'] === 'relation' && isset($elem['tags']['name'])) {
            $name = $elem['tags']['name'];
            // Normalize kecamatan name
            $cleanName = preg_replace('/^Kecamatan\s+/i', '', $name);
            $id = strtolower(trim($cleanName));
            if ($id === 'tulungagung') $cleanName = 'Tulungagung (Kota)';
            
            // Build polygon coordinates from members
            $coordinates = [];
            if (isset($elem['members'])) {
                $outerRings = [];
                $currentRing = [];
                foreach ($elem['members'] as $m) {
                    if ($m['type'] === 'way' && isset($m['geometry'])) {
                        $wayCoords = [];
                        foreach ($m['geometry'] as $pt) {
                            $wayCoords[] = [$pt['lon'], $pt['lat']];
                        }
                        if (count($wayCoords) > 1) {
                            $outerRings[] = $wayCoords;
                        }
                    }
                }
                
                // Merge way segments into closed polygon rings
                if (count($outerRings) > 0) {
                    // Combine all points into multi-polygon or single polygon
                    $mergedRing = [];
                    foreach ($outerRings as $ring) {
                        foreach ($ring as $pt) {
                            $mergedRing[] = $pt;
                        }
                    }
                    if (count($mergedRing) > 3) {
                        $features[] = [
                            'type' => 'Feature',
                            'properties' => [
                                'id' => $id,
                                'name' => $cleanName,
                                'kecamatan' => $cleanName
                            ],
                            'geometry' => [
                                'type' => 'Polygon',
                                'coordinates' => [$mergedRing]
                            ]
                        ];
                        echo "CONVERTED KECAMATAN: $id ($cleanName) - " . count($mergedRing) . " points\n";
                    }
                }
            }
        }
    }
    
    if (count($features) > 0) {
        $fc = [
            'type' => 'FeatureCollection',
            'features' => $features
        ];
        file_put_contents(
            __DIR__ . '/../public/geojson/kecamatan_tulungagung.geojson',
            json_encode($fc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
        echo "SAVED " . count($features) . " official kecamatan polygons to public/geojson/kecamatan_tulungagung.geojson\n";
    }
}
