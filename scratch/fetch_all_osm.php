<?php

$kecamatans = [
    'tulungagung'    => ['Kecamatan Tulungagung, Tulungagung', 'Tulungagung, Tulungagung, Jawa Timur'],
    'boyolangu'     => ['Kecamatan Boyolangu, Tulungagung', 'Boyolangu, Tulungagung'],
    'kedungwaru'    => ['Kecamatan Kedungwaru, Tulungagung', 'Kedungwaru, Tulungagung'],
    'ngantru'       => ['Kecamatan Ngantru, Tulungagung', 'Ngantru, Tulungagung'],
    'kauman'        => ['Kecamatan Kauman, Tulungagung', 'Kauman, Tulungagung'],
    'karangrejo'    => ['Kecamatan Karangrejo, Tulungagung', 'Karangrejo, Tulungagung'],
    'sendang'       => ['Kecamatan Sendang, Tulungagung', 'Sendang, Tulungagung'],
    'gondang'       => ['Kecamatan Gondang, Tulungagung', 'Gondang, Tulungagung'],
    'pagerwojo'     => ['Kecamatan Pagerwojo, Tulungagung', 'Pagerwojo, Tulungagung'],
    'sumbergempol'  => ['Kecamatan Sumbergempol, Tulungagung', 'Sumbergempol, Tulungagung'],
    'ngunut'        => ['Kecamatan Ngunut, Tulungagung', 'Ngunut, Tulungagung'],
    'rejotangan'    => ['Kecamatan Rejotangan, Tulungagung', 'Rejotangan, Tulungagung'],
    'kalidawir'     => ['Kecamatan Kalidawir, Tulungagung', 'Kalidawir, Tulungagung'],
    'pucanglaban'   => ['Kecamatan Pucanglaban, Tulungagung', 'Pucanglaban, Tulungagung'],
    'tanggunggunung'=> ['Kecamatan Tanggunggunung, Tulungagung', 'Tanggunggunung, Tulungagung'],
    'campurdarat'   => ['Kecamatan Campurdarat, Tulungagung', 'Campurdarat, Tulungagung'],
    'besuki'        => ['Kecamatan Besuki, Tulungagung', 'Besuki, Tulungagung'],
    'bandung'       => ['Kecamatan Bandung, Tulungagung', 'Bandung, Tulungagung'],
    'pakel'         => ['Kecamatan Pakel, Tulungagung', 'Pakel, Tulungagung']
];

$features = [];

foreach ($kecamatans as $id => $queries) {
    $found = false;
    foreach ($queries as $q) {
        $url = 'https://nominatim.openstreetmap.org/search?q=' . urlencode($q) . '&format=json&polygon_geojson=1&limit=10';
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) App/1.0');
        curl_setopt($ch, CURLOPT_TIMEOUT, 12);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        usleep(1000000);
        $res = curl_exec($ch);
        
        if ($res) {
            $items = json_decode($res, true);
            if (is_array($items)) {
                foreach ($items as $item) {
                    if (isset($item['geojson']['type'])) {
                        $gt = $item['geojson']['type'];
                        if ($gt === 'Polygon' || $gt === 'MultiPolygon') {
                            $dispName = ucfirst($id);
                            if ($id === 'tulungagung') $dispName = 'Tulungagung (Kota)';
                            
                            $features[] = [
                                'type' => 'Feature',
                                'properties' => [
                                    'id' => $id,
                                    'name' => $dispName,
                                    'kecamatan' => $dispName
                                ],
                                'geometry' => $item['geojson']
                            ];
                            echo "SUCCESS: $id ($gt)\n";
                            $found = true;
                            break 2;
                        }
                    }
                }
            }
        }
    }
    if (!$found) {
        echo "FAILED: $id\n";
    }
}

echo "TOTAL POLYS: " . count($features) . "\n";

if (count($features) > 0) {
    $fc = ['type' => 'FeatureCollection', 'features' => $features];
    file_put_contents(
        __DIR__ . '/../public/geojson/kecamatan_tulungagung.geojson',
        json_encode($fc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
    echo "SAVED TO public/geojson/kecamatan_tulungagung.geojson\n";
}
