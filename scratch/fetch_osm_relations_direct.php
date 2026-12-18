<?php

$kecamatans = [
    'tulungagung'    => 'Kecamatan Tulungagung',
    'boyolangu'     => 'Kecamatan Boyolangu',
    'kedungwaru'    => 'Kecamatan Kedungwaru',
    'ngantru'       => 'Kecamatan Ngantru',
    'kauman'        => 'Kecamatan Kauman',
    'karangrejo'    => 'Kecamatan Karangrejo',
    'sendang'       => 'Kecamatan Sendang',
    'gondang'       => 'Kecamatan Gondang',
    'pagerwojo'     => 'Kecamatan Pagerwojo',
    'sumbergempol'  => 'Kecamatan Sumbergempol',
    'ngunut'        => 'Kecamatan Ngunut',
    'rejotangan'    => 'Kecamatan Rejotangan',
    'kalidawir'     => 'Kecamatan Kalidawir',
    'pucanglaban'   => 'Kecamatan Pucanglaban',
    'tanggunggunung'=> 'Kecamatan Tanggunggunung',
    'campurdarat'   => 'Kecamatan Campurdarat',
    'besuki'        => 'Kecamatan Besuki',
    'bandung'       => 'Kecamatan Bandung',
    'pakel'         => 'Kecamatan Pakel'
];

$features = [];

foreach ($kecamatans as $id => $name) {
    // Search directly for OSM relation with osm_type=R
    $url = 'https://nominatim.openstreetmap.org/search?q=' . urlencode("$name, Tulungagung") . '&osm_type=R&polygon_geojson=1&format=json&limit=3';
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) JarakMenara/1.0');
    curl_setopt($ch, CURLOPT_TIMEOUT, 12);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    
    usleep(1100000);
    $res = curl_exec($ch);
    
    if ($res) {
        $items = json_decode($res, true);
        if (is_array($items)) {
            foreach ($items as $item) {
                if (isset($item['geojson']) && ($item['geojson']['type'] === 'Polygon' || $item['geojson']['type'] === 'MultiPolygon')) {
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
                    echo "DIRECT OSM RELATION SUCCESS: $id ({$item['geojson']['type']})\n";
                    continue 2;
                }
            }
        }
    }
    echo "DIRECT OSM RELATION FAILED: $id\n";
}

echo "TOTAL DIRECT OSM RELATIONS: " . count($features) . "\n";

if (count($features) > 0) {
    $fc = ['type' => 'FeatureCollection', 'features' => $features];
    file_put_contents(
        __DIR__ . '/../public/geojson/kecamatan_tulungagung.geojson',
        json_encode($fc, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
    echo "SAVED TO public/geojson/kecamatan_tulungagung.geojson\n";
}
