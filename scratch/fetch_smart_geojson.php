<?php

$kecamatans = [
    'tulungagung'    => 'Tulungagung',
    'boyolangu'     => 'Boyolangu',
    'kedungwaru'    => 'Kedungwaru',
    'ngantru'       => 'Ngantru',
    'kauman'        => 'Kauman',
    'karangrejo'    => 'Karangrejo',
    'sendang'       => 'Sendang',
    'gondang'       => 'Gondang',
    'pagerwojo'     => 'Pagerwojo',
    'sumbergempol'  => 'Sumbergempol',
    'ngunut'        => 'Ngunut',
    'rejotangan'    => 'Rejotangan',
    'kalidawir'     => 'Kalidawir',
    'pucanglaban'   => 'Pucanglaban',
    'tanggunggunung'=> 'Tanggunggunung',
    'campurdarat'   => 'Campurdarat',
    'besuki'        => 'Besuki',
    'bandung'       => 'Bandung',
    'pakel'         => 'Pakel'
];

$features = [];

foreach ($kecamatans as $id => $name) {
    // Try multiple search formats to get boundary polygon
    $queries = [
        "Kecamatan $name, Tulungagung",
        "$name, Tulungagung",
        "Kecamatan $name"
    ];
    
    $foundGeom = null;
    
    foreach ($queries as $q) {
        $url = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($q) . '&format=json&polygon_geojson=1';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) JarakMenaraGeo/1.0');
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        usleep(1100000);
        $res = curl_exec($ch);
        
        if ($res) {
            $items = json_decode($res, true);
            if (is_array($items)) {
                foreach ($items as $item) {
                    if (isset($item['geojson']['type'])) {
                        $gt = $item['geojson']['type'];
                        if ($gt === 'Polygon' || $gt === 'MultiPolygon') {
                            // Verify it's in East Java / Tulungagung area
                            $disp = $item['display_name'] ?? '';
                            if (stripos($disp, 'Tulungagung') !== false || stripos($disp, 'Jawa Timur') !== false) {
                                $foundGeom = $item['geojson'];
                                break 2;
                            }
                        }
                    }
                }
            }
        }
    }
    
    if ($foundGeom) {
        $dispName = ucfirst($id);
        if ($id === 'tulungagung') $dispName = 'Tulungagung (Kota)';
        $features[] = [
            'type' => 'Feature',
            'properties' => [
                'id' => $id,
                'name' => $dispName,
                'kecamatan' => $dispName
            ],
            'geometry' => $foundGeom
        ];
        echo "SUCCESS: $id ({$foundGeom['type']})\n";
    } else {
        echo "FAILED: $id\n";
    }
}

echo "TOTAL POLYGONS: " . count($features) . "\n";

if (count($features) > 0) {
    $fc = ['type' => 'FeatureCollection', 'features' => $features];
    file_put_contents(
        __DIR__ . '/../public/geojson/kecamatan_tulungagung.geojson',
        json_encode($fc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
    echo "SAVED TO public/geojson/kecamatan_tulungagung.geojson\n";
}
