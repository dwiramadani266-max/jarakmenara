<?php

$kecamatans = [
    'tulungagung'    => 'Kecamatan Tulungagung, Kabupaten Tulungagung',
    'boyolangu'     => 'Kecamatan Boyolangu, Kabupaten Tulungagung',
    'kedungwaru'    => 'Kecamatan Kedungwaru, Kabupaten Tulungagung',
    'ngantru'       => 'Kecamatan Ngantru, Kabupaten Tulungagung',
    'kauman'        => 'Kecamatan Kauman, Kabupaten Tulungagung',
    'karangrejo'    => 'Kecamatan Karangrejo, Kabupaten Tulungagung',
    'sendang'       => 'Kecamatan Sendang, Kabupaten Tulungagung',
    'gondang'       => 'Kecamatan Gondang, Kabupaten Tulungagung',
    'pagerwojo'     => 'Kecamatan Pagerwojo, Kabupaten Tulungagung',
    'sumbergempol'  => 'Kecamatan Sumbergempol, Kabupaten Tulungagung',
    'ngunut'        => 'Kecamatan Ngunut, Kabupaten Tulungagung',
    'rejotangan'    => 'Kecamatan Rejotangan, Kabupaten Tulungagung',
    'kalidawir'     => 'Kecamatan Kalidawir, Kabupaten Tulungagung',
    'pucanglaban'   => 'Kecamatan Pucanglaban, Kabupaten Tulungagung',
    'tanggunggunung'=> 'Kecamatan Tanggunggunung, Kabupaten Tulungagung',
    'campurdarat'   => 'Kecamatan Campurdarat, Kabupaten Tulungagung',
    'besuki'        => 'Kecamatan Besuki, Kabupaten Tulungagung',
    'bandung'       => 'Kecamatan Bandung, Kabupaten Tulungagung',
    'pakel'         => 'Kecamatan Pakel, Kabupaten Tulungagung'
];

$features = [];

foreach ($kecamatans as $id => $q) {
    // Overpass query for boundary=administrative, admin_level=7
    $overpassQuery = sprintf(
        '[out:json][timeout:25];
        relation["admin_level"="7"]["boundary"="administrative"]["name"~"%s",i];
        out geom;',
        ucfirst($id)
    );

    $url = 'https://overpass-api.de/api/interpreter?data=' . urlencode($overpassQuery);
    
    $opts = [
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: JarakMenaraApp/1.0 (contact@example.com)\r\nAccept: application/json\r\n"
        ]
    ];
    
    $ctx = stream_context_create($opts);
    usleep(800000); // 0.8s
    
    $jsonStr = @file_get_contents($url, false, $ctx);
    
    if ($jsonStr) {
        $data = json_decode($jsonStr, true);
        if (isset($data['elements'][0]['members'])) {
            echo "OVERPASS FOUND: $id\n";
            // convert overpass relation members to polygon
        }
    }

    // Fallback to Nominatim
    $nomUrl = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($q) . '&format=geojson&polygon_geojson=1&limit=1';
    $nomStr = @file_get_contents($nomUrl, false, $ctx);
    if ($nomStr) {
        $nomData = json_decode($nomStr, true);
        if (!empty($nomData['features'][0]['geometry'])) {
            $geom = $nomData['features'][0]['geometry'];
            if ($geom['type'] === 'Polygon' || $geom['type'] === 'MultiPolygon') {
                $name = ucfirst($id);
                if ($id === 'tulungagung') $name = 'Tulungagung (Kota)';
                $features[] = [
                    'type' => 'Feature',
                    'properties' => [
                        'id' => $id,
                        'name' => $name,
                        'kecamatan' => $name
                    ],
                    'geometry' => $geom
                ];
                echo "NOMINATIM POLYGON: $id ({$geom['type']})\n";
                continue;
            }
        }
    }
    echo "FAILED FOR: $id\n";
}

echo "Total polygon features fetched: " . count($features) . "\n";

if (count($features) > 0) {
    $fc = [
        'type' => 'FeatureCollection',
        'features' => $features
    ];
    file_put_contents(
        __DIR__ . '/../public/geojson/kecamatan_tulungagung.geojson',
        json_encode($fc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
    echo "Saved to public/geojson/kecamatan_tulungagung.geojson\n";
}
